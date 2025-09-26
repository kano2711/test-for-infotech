<?php

namespace app\behaviors;

use yii\base\Behavior;
use yii\db\ActiveRecord;
use yii\db\Exception;
use app\models\Author;
use app\models\BookAuthor;

class AuthorBehavior extends Behavior
{
    public $authorNamesAttribute = 'authorNames';

    public function events()
    {
        return [
            ActiveRecord::EVENT_AFTER_INSERT => 'saveAuthors',
            ActiveRecord::EVENT_AFTER_UPDATE => 'saveAuthors',
        ];
    }

    public function saveAuthors($event)
    {
        $owner = $this->owner;
        $authorNames = $owner->{$this->authorNamesAttribute};
        
        if (empty($authorNames)) {
            return;
        }

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            // Удаляем старые связи
            BookAuthor::deleteAll(['book_id' => $owner->id]);
            
            // Обрабатываем новые авторы
            if (is_string($authorNames)) {
                $authorNames = array_map('trim', explode(',', $authorNames));
            }
            
            foreach ($authorNames as $authorName) {

                $author = Author::findOne([
                    'family_name' => trim($authorName['family_name'] ?? ''),
                    'first_name' => trim($authorName['first_name'] ?? ''),
                    'patronymic' => trim($authorName['patronymic'] ?? ''),
                ]);

                if (!$author) {
                    // Создаем нового автора
                    $author = new Author([
                        'family_name' => trim($authorName['family_name'] ?? ''),
                        'first_name' => trim($authorName['first_name'] ?? ''),
                        'patronymic' => trim($authorName['patronymic'] ?? ''),
                    ]);
                    
                    if (!$author->save()) {
                        throw new Exception('Не удалось сохранить автора: ' . implode(', ', $author->getFirstErrors()));
                    }
                }
                
                // Создаем связь
                $bookAuthor = new BookAuthor([
                    'book_id' => $owner->id,
                    'author_id' => $author->id
                ]);

                if (!$bookAuthor->save()) {
                    throw new Exception('Не удалось создать связь книги с автором');
                }
            }
            
            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }

        $this->sendNotification($owner->id);

    }

    public function sendNotification($id)
    {
        $book = Book::findOne($id);
        $authors = $book->authors;
        
        foreach ($authors as $author) {
            $followers = $author->followers();
            foreach ($followers as $follower) {
                $notification = \Yii::$app->smsService->send(
                    $follower->phone,
                    "Появилась новая книга '{$book->title}' от автора {$author->getFullName()}."
                );
            }
        }
    }
}
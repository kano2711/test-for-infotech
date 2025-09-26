<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "author".
 *
 * @property int            $id
 * @property string         $family_name
 * @property string         $first_name
 * @property string|null    $patronymic
 *
 * @property Book[] $books
 * @property Guest[] $followers
 */
class Author extends ActiveRecord
{
    public function getFullName()
    {
        return trim($this->family_name . ' ' . $this->first_name . ' ' . ($this->patronymic ?? ''));
    }
    public static function tableName()
    {
        return '{{%author}}';
    }

    public function rules()
    {
        return [
            [['family_name', 'first_name'], 'required'],
            [['family_name', 'first_name', 'patronymic'], 'string', 'max' => 255],
        ];
    }

    public function getBooks()
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])
            ->viaTable('{{%book_and_author}}', ['author_id' => 'id']);
    }

    /**
     * Получает количество книг автора за конкретный год
     */
    public function getBooksCountByYear($year)
    {
        return $this->getBooks()
            ->where(['published_year' => $year])
            ->count();
    }
    
    /**
     * Получает книги автора за конкретный год
     */
    public function getBooksByYear($year)
    {
        return $this->getBooks()
            ->where(['published_year' => $year])
            ->all();
    }

    /**
     * Получает подписчиков автора (гостей)
     */
    public function getFollowers()
    {
        return $this->hasMany(Guest::class, ['id' => 'guest_id'])
            ->viaTable('{{%subscribe}}', ['author_id' => 'id']);
    }
}
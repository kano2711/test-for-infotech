<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "book".
 *
 * @property int            $id
 * @property string         $title
 * @property int            $published_year
 * @property string|null    $description
 * @property string         $isbn
 * @property string|null    $image
 *
 * @property Author[] $authors
 */
class Book extends ActiveRecord
{
    public $authorNames; // Для хранения имен авторов при создании/редактировании

    public static function tableName()
    {
        return '{{%book}}';
    }

    public function rules()
    {
        return [
            [['title', 'published_year', 'isbn'], 'required'],
            [['published_year'], 'integer'],
            [['description'], 'string'],
            [['isbn'], 'string', 'max' => 13],
            [['title'], 'string', 'max' => 255],
            [['image'], 'string', 'max' => 255],
        ];
    }

    public function behaviors()
    {
        return [
            [
                'class' => \app\behaviors\AuthorBehavior::class,
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'published_year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'image' => 'Фото',
        ];
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_and_author}}', ['book_id' => 'id']);
    }

    public function getAuthorsNames()
    {
        $authors = $this->authors;
        return implode(', ', array_map(function($author) {
            return $author->getFullName();
        }, $authors));
    }

    public function getImageUrl()
    {
        return $this->image ? \yii\helpers\Url::to($this->image, true) : null;
    }

    public static function findByYear($year)
    {
        return self::find()->where(['published_year' => $year])->all();
    }

    public function getSubscriptions()
    {
        return $this->hasMany(Subscription::class, ['book_id' => 'id']);
    }

    public function getUsers()
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])
            ->viaTable('book_and_user', ['book_id' => 'id']);
    }

}
<?php

namespace app\models;

use yii\db\ActiveRecord;

class BookUser extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%book_and_user}}';
    }

    public function rules()
    {
        return [
            [['book_id', 'user_id'], 'required'],
            [['book_id', 'user_id'], 'integer'],
        ];
    }
}
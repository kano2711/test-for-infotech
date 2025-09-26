<?php

namespace app\models;

use yii\db\ActiveRecord;

class Subscribe extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%subsctibe}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guest_id', 'author_id'], 'required'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guest_id' => 'Гость',
            'author_id' => 'Автор',
        ];
    }
}
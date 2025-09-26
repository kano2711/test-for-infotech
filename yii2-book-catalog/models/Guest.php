<?php

namespace app\models;

use yii\db\ActiveRecord;

class Guest extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%guest}}';
    }

    public function rules()
    {
        return [
            [['phone'], 'required'],
            ['phone', 'match', 'pattern' => '/^\+7\d{10}$/'],
            [['phone', 'guest_cookie'], 'string', 'max' => 64],
            [['guest_cookie'], 'unique'],
        ];
    }

    public function getAuthorSubscriptions()
    {
        return $this->hasMany(Subscribe::class, ['guest_id' => 'id']);
    }
}
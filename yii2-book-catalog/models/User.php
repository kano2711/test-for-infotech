<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return '{{%user}}';
    }

    public function rules()
    {
        return [
            [['username', 'email', 'password_hash'], 'required'],
            [['email'], 'email'],
            [['username'], 'string', 'max' => 255],
            [['password_hash'], 'string', 'max' => 255],
        ];
    }

    /**
     * Поиск пользователя по username
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * Поиск пользователя по ID
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * Поиск пользователя по токену (не используется, можно реализовать при необходимости)
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * Получить ID пользователя
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Получить ключ авторизации
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * Проверить ключ авторизации
     */
    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }
    /**
     * Генерирует ключ авторизации
     */
    public function generateAuthKey()
    {
        $this->auth_key = \Yii::$app->security->generateRandomString();
    }

    /**
     * Проверяет пароль
     */
    public function validatePassword($password)
    {
        return \Yii::$app->security->validatePassword($password, $this->password_hash);
    }
    /**
     * Устанавливает хеш пароля
     */
    public function setPassword($password)
    {
        $this->password_hash = \Yii::$app->security->generatePasswordHash($password);
    }

    public function getBooks()
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])
            ->viaTable('book_and_user', ['user_id' => 'id']);
    }

}
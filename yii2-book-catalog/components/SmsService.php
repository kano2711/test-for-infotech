<?php

namespace app\components;

use Yii;
use yii\base\Component;

class SmsService extends Component
{
    public $apiKey;
    
    public function init()
    {
        parent::init();
        
        if (!$this->apiKey) {
            $this->apiKey = Yii::$app->params['smspilot.apiKey'] ?? null;
        }
        
        // Подключаем библиотеку
        require_once Yii::getAlias('@app/components/smspilot.php');
    }
    
    /**
     * Отправка SMS
     */
    public function send($phone, $message, $sender = null)
    {
        // Устанавливаем API ключ
        sms(null, $this->apiKey);
        
        // Отправляем SMS
        return sms($phone, $message, $sender);
    }
    
    /**
     * Отправка нескольких SMS
     */
    public function sendMultiple($phones, $message, $sender = null)
    {
        if (is_array($phones)) {
            $phones = implode(',', $phones);
        }
        
        return $this->send($phones, $message, $sender);
    }
    
    /**
     * Проверка баланса
     */
    public function getBalance()
    {
        sms(null, $this->apiKey);
        return smsbalance();
    }
}
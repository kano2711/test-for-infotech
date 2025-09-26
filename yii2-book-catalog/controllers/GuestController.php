<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class GuestController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'delete-book'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['delete-book'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'delete-book' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * AJAX: Авторизация гостя по телефону
     */
    public function actionGuestLogin()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
    
        $guest = json_decode(Yii::$app->request->getRawBody(), true);
        $model = new \app\models\Guest();
        
        if ($model->load($guest) && $model->validate()) {
            $existingGuest = \app\models\Guest::findOne(['phone' => $model->phone]);
            if ($existingGuest) {
                $model = $existingGuest;
            } else {
                if (!$model->save()) {
                    return ['success' => false, 'errors' => $model->errors];
                }
            }

            $uniqueGuestId = hash('sha256', $model->phone . time());
            $model->guest_cookie = $uniqueGuestId;
            $model->save(false, ['guest_cookie']);

            Yii::$app->response->cookies->add(new \yii\web\Cookie([
                'name' => 'guest_id',
                'value' => $uniqueGuestId,
                'expire' => time() + 3600 * 24 * 30,
                'httpOnly' => false,  
                'path' => '/',
                'secure' => false,
                'sameSite' => 'Lax'
            ]));

            return ['success' => true, 'guest_id' => $uniqueGuestId];
        }

        return ['success' => false, 'errors' => $model->errors];
    }

    /**
     * AJAX: Подписка гостя на автора
     */
    public function actionSubscribeAuthor()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $request = Yii::$app->request;
        
        // Проверка авторизации через куки
        $guestCookie = $request->cookies->getValue('guest_id');
        if (!$guestCookie) {
            return ['success' => false, 'require_auth' => true];
        }

        $guest = \app\models\Guest::findOne(['guest_cookie' => $guestCookie]);
        if (!$guest) {
            return ['success' => false, 'error' => 'Гость не найден'];
        }

        $authorId = json_decode($request->getRawBody(), true)['author_id'];

        // Проверка существующей подписки
        $exists = \app\models\Subscribe::find()
            ->where(['guest_id' => $guest->id, 'author_id' => $authorId])
            ->exists();

            
        if (!$exists) {
            $subscribe = new \app\models\Subscribe();
            $subscribe->guest_id = $guest->id;
            $subscribe->author_id = $authorId;
            // return [$guest->id, $authorId, $exists];
            
            if (!$subscribe->save()) {
                return ['success' => false, 'error' => $subscribe->errors];
                // return ['success' => false, 'error' => 'Ошибка сохранения подписки'];
            }
        }

        return ['success' => true];
    }
}

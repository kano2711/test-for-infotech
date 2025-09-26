<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class BookController extends Controller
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
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $query = \app\models\Book::find()->orderBy(['id' => SORT_DESC]);
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Список всех книг
     */
    public function actionBooks()
    {
        $books = \app\models\Book::find()->all();
        return $this->render('books', [
            'books' => $books,
        ]);
    }

    /**
     * Список своих книг (требует авторизации)
     */
    public function actionMyBooks()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }

        return $this->render('my-books', [
            'books' => Yii::$app->user->identity->books
        ]);
    }

    /**
     * Редактирование описания своей книги
     */
    public function actionEditBook($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }
        
        $book = \app\models\Book::findOne($id);

        if (!$book) {
            throw new \yii\web\NotFoundHttpException('Книга не найдена.');
        }

        $authorData = Yii::$app->request->isPost 
            ? Yii::$app->request->post('authors', []) 
            : array_map(function($a) { return $a->full_name; }, $book->authors);

        if ($book->load(Yii::$app->request->post())) {
            $book->authorNames = $authorData;
            
            if ($book->save()) {
                Yii::$app->session->setFlash('success', 'Книга успешно обновлена.');
                return $this->redirect(['my-books']);
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при сохранении книги.');
            }
        }

        return $this->render('edit-book', [
            'book' => $book,
            'authors' => $authorData,
        ]);
    }

    /**
     * Добавление новой книги
     */
    public function actionAddBook()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }

        $model = new \app\models\Book();
        $authorData = Yii::$app->request->isPost 
            ? Yii::$app->request->post('authors', [['family_name' => '', 'first_name' => '', 'patronymic' => '']]) 
            : [['family_name' => '', 'first_name' => '', 'patronymic' => '']];

        if ($model->load(Yii::$app->request->post())) {
            $model->authorNames = $authorData; // Используем поведение для авторов
            
            if ($model->save()) {
                // Связываем книгу с текущим пользователем
                $bookUser = new \app\models\BookUser([
                    'book_id' => $model->id,
                    'user_id' => Yii::$app->user->id,
                ]);
                $bookUser->save();
                
                Yii::$app->session->setFlash('success', 'Книга успешно добавлена.');
                return $this->redirect(['my-books']);
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при сохранении книги.');
            }
        }

        return $this->render('add-book', [
            'model' => $model,
            'authors' => $authorData,
        ]);
    }


    /**
     * Удаление книги (только для владельца)
     */
    public function actionDeleteBook($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }
        $book = \app\models\Book::findOne($id);
            
        if (!$book) {
            throw new \yii\web\NotFoundHttpException('Книга не найдена.');
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Удаляем связи с авторами
            \app\models\BookAuthor::deleteAll(['book_id' => $book->id]);
            // Удаляем связь с пользователем
            \app\models\BookUser::deleteAll(['book_id' => $book->id, 'user_id' => Yii::$app->user->id]);
            // Удаляем саму книгу
            $book->delete();
            $transaction->commit();
            return $this->asJson(['success' => true]);
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Ошибка при удалении книги: ' . $e->getMessage());
            return $this->asJson(['success' => false, 'error' => $e->getMessage()]);
        }
        
    }

    /**
     * Отчет TOP-10 авторов по количеству книг за год
     */
    public function actionTopAuthorsReport()
    {
        $selectedYear = Yii::$app->request->get('year', date('Y'));
        $download = Yii::$app->request->get('download');
        
        // Получаем доступные годы из базы данных
        $availableYears = \app\models\Book::find()
            ->select('published_year')
            ->distinct()
            ->orderBy(['published_year' => SORT_DESC])
            ->column();

        // Запрос для получения TOP-10 авторов за выбранный год
        $topAuthors = \app\models\Author::find()
            ->select([
                'author.*',
                'book_count' => 'COUNT(book.id)'
            ])
            ->innerJoinWith('books')
            ->where(['book.published_year' => $selectedYear])
            ->groupBy('author.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10)
            ->all();

        // Если запрошено скачивание PDF
        if ($download === 'pdf') {
            return $this->generatePdfReport($topAuthors, $selectedYear);
        }

        return $this->render('top-authors-report', [
            'topAuthors' => $topAuthors,
            'selectedYear' => $selectedYear,
            'availableYears' => $availableYears,
        ]);
    }

    /**
     * Генерация PDF отчета
     */
    private function generatePdfReport($authors, $year)
    {
        $content = $this->renderPartial('_pdf-report', [
            'authors' => $authors,
            'year' => $year,
        ]);

        // Настройка PDF
        $pdf = new \kartik\mpdf\Pdf([
            'mode' => \kartik\mpdf\Pdf::MODE_UTF8,
            'format' => \kartik\mpdf\Pdf::FORMAT_A4,
            'orientation' => \kartik\mpdf\Pdf::ORIENT_PORTRAIT,
            'destination' => \kartik\mpdf\Pdf::DEST_DOWNLOAD,
            'content' => $content,
            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
            'cssInline' => '
                body { font-family: DejaVu Sans, sans-serif; }
                .header { text-align: center; margin-bottom: 20px; }
                .table { width: 100%; border-collapse: collapse; }
                .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .table th { background-color: #f5f5f5; }
                .number { text-align: center; width: 50px; }
            ',
            'options' => ['title' => 'TOP-10 авторов за ' . $year],
            'methods' => [
                'SetHeader' => ['TOP-10 авторов по количеству книг за ' . $year],
                'SetFooter' => ['{PAGENO}'],
            ]
        ]);

        return $pdf->render();
    }

}

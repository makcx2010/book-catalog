<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Author;
use app\models\Book;
use app\models\Subscription;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class BookController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $isbn = trim((string) $this->request->get('isbn', ''));
        $query = Book::find()->with('authors')->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC]);

        if ($isbn !== '') {
            $query->andWhere(['isbn' => $isbn]);
        }

        return $this->render('index', [
            'dataProvider' => new ActiveDataProvider([
                'query' => $query,
                'pagination' => ['pageSize' => 12],
            ]),
            'isbn' => $isbn,
        ]);
    }

    public function actionView(string $isbn): string
    {
        return $this->render('view', [
            'model' => $this->findModel($isbn),
        ]);
    }

    public function actionCreate(): Response|string
    {
        $model = new Book();

        if ($model->load($this->request->post()) && $model->saveWithAuthors()) {
            $this->sendNewBookSms($model);

            return $this->redirect(['view', 'isbn' => $model->isbn]);
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => $this->authorItems(),
        ]);
    }

    public function actionUpdate(string $isbn): Response|string
    {
        $model = $this->findModel($isbn);

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->saveWithAuthors()) {
                return $this->redirect(['view', 'isbn' => $model->isbn]);
            }
        } else {
            $model->loadAuthorIds();
        }

        return $this->render('update', [
            'model' => $model,
            'authors' => $this->authorItems(),
        ]);
    }

    public function actionDelete(string $isbn): Response
    {
        $this->findModel($isbn)->delete();

        return $this->redirect(['index']);
    }

    private function findModel(string $isbn): Book
    {
        $model = Book::find()->with('authors')->where(['isbn' => trim($isbn)])->one();

        if ($model === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        return $model;
    }

    private function authorItems(): array
    {
        return Author::find()->select(['full_name', 'id'])->orderBy(['full_name' => SORT_ASC])->indexBy('id')->column();
    }

    private function sendNewBookSms(Book $book): void
    {
        $phones = Subscription::find()
            ->select('phone')
            ->where(['author_id' => $book->authorIds])
            ->distinct()
            ->column();

        Yii::$app->get('smsPilot')->sendMany($phones, 'Новая книга: ' . $book->title);
    }
}

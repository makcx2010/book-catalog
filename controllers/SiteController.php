<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Author;
use app\models\Book;
use app\models\LoginForm;
use app\models\RegistrationForm;
use Yii;
use yii\db\Expression;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'login', 'signup', 'report', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actionReport(): string
    {
        $year = $this->reportYear();

        return $this->render('report', [
            'rows' => $this->topAuthors($year),
            'year' => $year,
        ]);
    }

    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    public function actionSignup(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new RegistrationForm();

        if ($model->load($this->request->post()) && ($user = $model->register())) {
            Yii::$app->user->login($user);

            return $this->goHome();
        }

        return $this->render('signup', ['model' => $model]);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    private function reportYear(): ?int
    {
        $year = trim((string) $this->request->get('year', ''));

        return ctype_digit($year) ? (int) $year : null;
    }

    private function topAuthors(?int $year): array
    {
        $query = (new Query())
            ->select([
                'id' => 'a.id',
                'full_name' => 'a.full_name',
                'books_count' => new Expression('COUNT(b.id)'),
            ])
            ->from(['a' => Author::tableName()])
            ->innerJoin(['ba' => '{{%book_author}}'], 'ba.author_id = a.id')
            ->innerJoin(['b' => Book::tableName()], 'b.id = ba.book_id')
            ->groupBy(['a.id', 'a.full_name'])
            ->orderBy(['books_count' => SORT_DESC, 'a.full_name' => SORT_ASC])
            ->limit(10);

        if ($year !== null) {
            $query->andWhere(['b.year' => $year]);
        }

        return $query->all();
    }
}

<?php

declare(strict_types=1);

use app\assets\AppAsset;
use yii\helpers\Html;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title) ?></title>
</head>
<body>
<?php $this->beginBody() ?>

<header class="topbar">
    <div class="wrap nav">
        <?= Html::a(Yii::$app->params['appName'], ['/site/index'], ['class' => 'brand']) ?>
        <div class="nav-links">
            <?= Html::a('Главная', ['/site/index']) ?>
            <?= Html::a('Книги', ['/book/index']) ?>
            <?= Html::a('Авторы', ['/author/index']) ?>
            <?= Html::a('Отчет', ['/site/report']) ?>
            <?php if (Yii::$app->user->isGuest): ?>
                <?= Html::a('Войти', ['/site/login']) ?>
                <?= Html::a('Регистрация', ['/site/signup']) ?>
            <?php else: ?>
                <?= Html::beginForm(['/site/logout'], 'post') ?>
                    <?= Html::submitButton('Выйти', ['class' => 'link-button']) ?>
                <?= Html::endForm() ?>
            <?php endif ?>
        </div>
    </div>
</header>

<main class="wrap page">
    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
        <div class="flash flash-<?= Html::encode($type) ?>"><?= Html::encode($message) ?></div>
    <?php endforeach ?>

    <section class="panel">
        <?= $content ?>
    </section>
</main>

<footer class="wrap footer">Yii2 · PHP 8.3 · MariaDB</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>

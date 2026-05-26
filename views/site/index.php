<?php

use yii\helpers\Html;

$this->title = 'Каталог книг';
?>
<div class="hero">
    <div>
        <p class="eyebrow">Тестовое задание</p>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Каркас приложения готов. Следующими итерациями появятся авторы, книги, подписки и отчет.</p>
    </div>
    <?= Html::a('Войти как пользователь', ['/site/login'], ['class' => 'button']) ?>
</div>

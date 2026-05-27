<?php

use yii\helpers\Html;

$this->title = 'Каталог книг';
?>
<div class="hero">
    <div>
        <p class="eyebrow">Тестовое задание</p>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Справочник авторов и книг с публичным просмотром и управлением для авторизованных пользователей.</p>
    </div>
    <div class="actions">
        <?= Html::a('Книги', ['/book/index'], ['class' => 'button']) ?>
        <?= Html::a('Авторы', ['/author/index'], ['class' => 'button button-light']) ?>
    </div>
</div>

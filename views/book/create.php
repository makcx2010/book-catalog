<?php

use yii\helpers\Html;

$this->title = 'Новая книга';
?>
<div class="form-page">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model, 'authors' => $authors]) ?>
</div>

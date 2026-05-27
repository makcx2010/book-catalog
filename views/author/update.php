<?php

use yii\helpers\Html;

$this->title = 'Редактировать автора';
?>
<div class="form-page">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>

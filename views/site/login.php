<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Вход';
?>
<div class="form-page">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="muted">Тестовый пользователь: demo / demo123</p>

    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
        <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
        <?= $form->field($model, 'password')->passwordInput() ?>
        <?= $form->field($model, 'rememberMe')->checkbox() ?>
        <?= Html::submitButton('Войти', ['class' => 'button']) ?>
    <?php ActiveForm::end(); ?>

    <p class="muted"><?= Html::a('Создать аккаунт', ['/site/signup']) ?></p>
</div>

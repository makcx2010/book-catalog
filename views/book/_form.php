<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>
<?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'autofocus' => true]) ?>
    <?= $form->field($model, 'year')->input('number') ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'cover')->textInput(['maxlength' => true]) ?>
    <?= Html::submitButton('Сохранить', ['class' => 'button']) ?>
<?php ActiveForm::end(); ?>

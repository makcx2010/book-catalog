<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>
<?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'full_name')->textInput(['maxlength' => true, 'autofocus' => true]) ?>
    <?= Html::submitButton('Сохранить', ['class' => 'button']) ?>
<?php ActiveForm::end(); ?>

<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>
<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'autofocus' => true]) ?>
    <?= $form->field($model, 'year')->input('number') ?>
    <?= $form->field($model, 'authorIds')->dropDownList($authors, ['multiple' => true, 'size' => min(8, max(3, count($authors)))]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'coverFile')->fileInput(['accept' => 'image/*']) ?>
    <?php if ($cover = $model->getCoverUrl()): ?>
        <img class="cover-preview" src="<?= Html::encode($cover) ?>" alt="<?= Html::encode($model->title) ?>">
    <?php endif ?>
    <?= Html::submitButton('Сохранить', ['class' => 'button']) ?>
<?php ActiveForm::end(); ?>

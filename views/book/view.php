<?php

use yii\helpers\Html;

$this->title = $model->title;
$canManage = !Yii::$app->user->isGuest;
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Книга</p>
        <h1><?= Html::encode($model->title) ?></h1>
    </div>
    <?php if ($canManage): ?>
        <div class="actions">
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'button button-light']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'button button-danger',
                'data' => [
                    'confirm' => 'Удалить книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    <?php endif ?>
</div>

<?php if ($model->cover): ?>
    <img class="book-cover" src="<?= Html::encode($model->cover) ?>" alt="<?= Html::encode($model->title) ?>">
<?php endif ?>

<dl class="details">
    <dt><?= Html::encode($model->getAttributeLabel('title')) ?></dt>
    <dd><?= Html::encode($model->title) ?></dd>
    <dt><?= Html::encode($model->getAttributeLabel('year')) ?></dt>
    <dd><?= Html::encode($model->year) ?></dd>
    <dt><?= Html::encode($model->getAttributeLabel('isbn')) ?></dt>
    <dd><?= $model->isbn ? Html::encode($model->isbn) : '—' ?></dd>
    <dt><?= Html::encode($model->getAttributeLabel('description')) ?></dt>
    <dd><?= $model->description ? nl2br(Html::encode($model->description)) : '—' ?></dd>
    <dt><?= Html::encode($model->getAttributeLabel('created_at')) ?></dt>
    <dd><?= Yii::$app->formatter->asDatetime($model->created_at) ?></dd>
    <dt><?= Html::encode($model->getAttributeLabel('updated_at')) ?></dt>
    <dd><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></dd>
</dl>

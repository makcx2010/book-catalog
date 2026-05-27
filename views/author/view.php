<?php

use yii\helpers\Html;

$this->title = $model->full_name;
$canManage = !Yii::$app->user->isGuest;
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Автор</p>
        <h1><?= Html::encode($model->full_name) ?></h1>
    </div>
    <?php if ($canManage): ?>
        <div class="actions">
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'button button-light']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'button button-danger',
                'data' => [
                    'confirm' => 'Удалить автора?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    <?php endif ?>
</div>

<dl class="details">
    <dt><?= Html::encode($model->getAttributeLabel('full_name')) ?></dt>
    <dd><?= Html::encode($model->full_name) ?></dd>
    <dt><?= Html::encode($model->getAttributeLabel('created_at')) ?></dt>
    <dd><?= Yii::$app->formatter->asDatetime($model->created_at) ?></dd>
    <dt><?= Html::encode($model->getAttributeLabel('updated_at')) ?></dt>
    <dd><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></dd>
</dl>

<?php if ($model->books): ?>
    <div class="related-list">
        <h2>Книги</h2>
        <?php foreach ($model->books as $book): ?>
            <?= Html::a(Html::encode($book->title), ['/book/view', 'isbn' => $book->isbn], ['class' => 'text-link']) ?>
        <?php endforeach ?>
    </div>
<?php endif ?>

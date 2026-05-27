<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Авторы';
$canManage = !Yii::$app->user->isGuest;
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Каталог</p>
        <h1><?= Html::encode($this->title) ?></h1>
    </div>
    <?php if ($canManage): ?>
        <?= Html::a('Добавить автора', ['create'], ['class' => 'button']) ?>
    <?php endif ?>
</div>

<?php if ($dataProvider->count === 0): ?>
    <p class="muted">Авторы пока не добавлены.</p>
<?php else: ?>
    <div class="item-list">
        <?php foreach ($dataProvider->models as $author): ?>
            <article class="item-row">
                <div>
                    <h2><?= Html::a(Html::encode($author->full_name), ['view', 'id' => $author->id]) ?></h2>
                    <p class="muted">Добавлен <?= Yii::$app->formatter->asDate($author->created_at) ?></p>
                </div>
                <?= Html::a('Открыть', ['view', 'id' => $author->id], ['class' => 'text-link']) ?>
            </article>
        <?php endforeach ?>
    </div>
    <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
<?php endif ?>

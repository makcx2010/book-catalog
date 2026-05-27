<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Книги';
$canManage = !Yii::$app->user->isGuest;
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Каталог</p>
        <h1><?= Html::encode($this->title) ?></h1>
    </div>
    <?php if ($canManage): ?>
        <?= Html::a('Добавить книгу', ['create'], ['class' => 'button']) ?>
    <?php endif ?>
</div>

<?php if ($dataProvider->count === 0): ?>
    <p class="muted">Книги пока не добавлены.</p>
<?php else: ?>
    <div class="item-list">
        <?php foreach ($dataProvider->models as $book): ?>
            <article class="item-row">
                <div>
                    <h2><?= Html::a(Html::encode($book->title), ['view', 'id' => $book->id]) ?></h2>
                    <p class="muted">
                        <?= Html::encode($book->year) ?>
                        <?php if ($book->isbn): ?>
                            · ISBN <?= Html::encode($book->isbn) ?>
                        <?php endif ?>
                    </p>
                </div>
                <?= Html::a('Открыть', ['view', 'id' => $book->id], ['class' => 'text-link']) ?>
            </article>
        <?php endforeach ?>
    </div>
    <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
<?php endif ?>

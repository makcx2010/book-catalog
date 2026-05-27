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
    <p class="muted"><?= $isbn === '' ? 'Книги пока не добавлены.' : 'Книга с таким ISBN не найдена.' ?></p>
<?php else: ?>
    <div class="item-list">
        <?php foreach ($dataProvider->models as $book): ?>
            <article class="item-row">
                <?php if ($cover = $book->getCoverUrl()): ?>
                    <img class="book-thumb" src="<?= Html::encode($cover) ?>" alt="<?= Html::encode($book->title) ?>">
                <?php endif ?>
                <div>
                    <h2><?= Html::a(Html::encode($book->title), ['view', 'isbn' => $book->isbn]) ?></h2>
                    <p class="muted">
                        <?= Html::encode($book->year) ?>
                        · ISBN <?= Html::encode($book->isbn) ?>
                    </p>
                    <?php if ($book->authors): ?>
                        <p class="muted">
                            <?php foreach ($book->authors as $i => $author): ?>
                                <?= $i > 0 ? ', ' : '' ?><?= Html::a(Html::encode($author->full_name), ['/author/view', 'id' => $author->id]) ?>
                            <?php endforeach ?>
                        </p>
                    <?php endif ?>
                </div>
                <?= Html::a('Открыть', ['view', 'isbn' => $book->isbn], ['class' => 'text-link']) ?>
            </article>
        <?php endforeach ?>
    </div>
    <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
<?php endif ?>

<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'ТОП-10 авторов';
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Отчет</p>
        <h1><?= Html::encode($this->title) ?></h1>
    </div>
</div>

<form class="report-filter" method="get" action="<?= Url::to(['report']) ?>">
    <label for="report-year">Год</label>
    <input id="report-year" type="number" name="year" min="0" max="<?= (int) date('Y') + 1 ?>" value="<?= Html::encode($year ?? '') ?>">
    <?= Html::submitButton('Показать', ['class' => 'button']) ?>
    <?php if ($year !== null): ?>
        <?= Html::a('Сбросить', ['report'], ['class' => 'text-link']) ?>
    <?php endif ?>
</form>

<?php if ($rows === []): ?>
    <p class="muted">Нет данных для отчета.</p>
<?php else: ?>
    <table class="report-table">
        <thead>
            <tr>
                <th>Место</th>
                <th>Автор</th>
                <th class="numeric">Книг</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= Html::a(Html::encode($row['full_name']), ['/author/view', 'id' => $row['id']]) ?></td>
                    <td class="numeric"><?= (int) $row['books_count'] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif ?>

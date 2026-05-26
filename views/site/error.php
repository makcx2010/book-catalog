<?php

use yii\helpers\Html;
use yii\web\HttpException;

$this->title = $name;
$statusCode = $exception instanceof HttpException ? $exception->statusCode : 500;
?>
<div class="empty-state">
    <p class="eyebrow"><?= Html::encode((string) $statusCode) ?></p>
    <h1><?= Html::encode($message) ?></h1>
    <?= Html::a('На главную', ['/site/index'], ['class' => 'button']) ?>
</div>

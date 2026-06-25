<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
$this->registerCsrfMetaTags();
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?> — Админ</title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<?php
NavBar::begin([
    'brandLabel' => 'Админ-панель',
    'brandUrl' => ['/admin/dashboard/index'],
    'options' => ['class' => 'navbar-dark bg-dark mb-3'],
]);
echo Nav::widget([
    'options' => ['class' => 'navbar-nav'],
    'items' => [
        ['label' => 'Дашборд', 'url' => ['/admin/dashboard/index']],
        ['label' => 'Пользователи', 'url' => ['/admin/user/index']],
        ['label' => 'Пространства', 'url' => ['/admin/workspace/index']],
        ['label' => 'Брони', 'url' => ['/admin/booking/index']],
        ['label' => 'Тарифы', 'url' => ['/admin/tariff/index']],
        ['label' => 'На сайт', 'url' => ['/site/index']],
    ],
]);
NavBar::end();
?>
<main class="container pb-4"><?= $content ?></main>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>

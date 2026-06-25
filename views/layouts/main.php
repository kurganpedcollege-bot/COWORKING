<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Alert;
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
    <?php $this->registerMetaTag(['name' => 'description', 'content' => 'Бронирование коворкинга']); ?>
    <title><?= Html::encode($this->title) ?> — <?= Html::encode(Yii::$app->name) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?php
NavBar::begin([
    'brandLabel' => Yii::$app->name,
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar-expand-lg navbar-dark bg-primary site-navbar'],
]);
$menuItems = [
    ['label' => 'Главная', 'url' => ['/site/index']],
    ['label' => 'Пространства', 'url' => ['/workspace/index']],
    ['label' => 'Карта', 'url' => ['/workspace/map']],
];
if (!Yii::$app->user->isGuest) {
    $menuItems[] = ['label' => 'Мои брони', 'url' => ['/booking/index']];
    $menuItems[] = ['label' => 'История', 'url' => ['/booking/history']];
    $menuItems[] = ['label' => 'Профиль', 'url' => ['/profile/index']];
    if (Yii::$app->user->identity->isAdmin()) {
        $menuItems[] = ['label' => 'Админ', 'url' => ['/admin/dashboard/index']];
    }
}
echo Nav::widget([
    'options' => ['class' => 'navbar-nav me-auto'],
    'items' => $menuItems,
]);
if (Yii::$app->user->isGuest) {
    echo Html::a('Вход', ['/auth/login'], ['class' => 'btn btn-outline-light btn-sm me-2']);
    echo Html::a('Регистрация', ['/auth/register'], ['class' => 'btn btn-light btn-sm']);
} else {
    echo Html::beginForm(['/auth/logout'], 'post', ['class' => 'd-flex'])
        . Html::submitButton('Выход (' . Html::encode(Yii::$app->user->identity->username) . ')', ['class' => 'btn btn-outline-light btn-sm'])
        . Html::endForm();
}
NavBar::end();
?>

<main class="container py-4">
    <?php foreach (['success', 'error', 'info', 'warning'] as $type): ?>
        <?php if (Yii::$app->session->hasFlash($type)): ?>
            <?= Alert::widget([
                'options' => ['class' => 'alert alert-' . ($type === 'error' ? 'danger' : $type) . ' alert-dismissible'],
                'body' => Yii::$app->session->getFlash($type),
            ]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?= $content ?>
</main>

<footer class="footer border-top">
    <div class="container text-center">
        &copy; <?= date('Y') ?> <?= Html::encode(Yii::$app->name) ?>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>

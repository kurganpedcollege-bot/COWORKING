$root = 'C:\Users\user\coworking-booking\views'

function Write-View($path, $content) {
    $content = $content -replace '<motion', '<div' -replace '</motion>', '</div>'
    $dir = Split-Path $path -Parent
    if (!(Test-Path $dir)) { New-Item -ItemType Directory -Force -Path $dir | Out-Null }
    [System.IO.File]::WriteAllText($path, $content, [System.Text.UTF8Encoding]::new($false))
}

Write-View "$root\site\index.php" @'
<?php
use yii\bootstrap5\Html;
$this->title = 'Главная';
?>
<div class="hero-section text-center">
<h1 class="display-5 fw-bold">Коворкинг — удобное бронирование</h1>
<p class="lead mb-4">Опен-спейсы, переговорные и офисы в одном месте</p>
<?= Html::a('Смотреть пространства', ['/workspace/index'], ['class' => 'btn btn-light btn-lg me-2']) ?>
<?php if (Yii::$app->user->isGuest): ?>
<?= Html::a('Войти', ['/auth/login'], ['class' => 'btn btn-outline-light btn-lg']) ?>
<?php else: ?>
<?= Html::a('Новое бронирование', ['/booking/create'], ['class' => 'btn btn-outline-light btn-lg']) ?>
<?php endif; ?>
</motion>
<div class="row g-4">
<div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><h5>Пространств</h5><p class="display-6"><?= (int)$workspaceCount ?></p></div></div></div>
<div class="col-md-4"><motion class="card shadow-sm"><div class="card-body"><h5>Активных броней</h5><p class="display-6"><?= (int)$bookingCount ?></p></div></motion></div>
<div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><h5>Карта</h5><?= Html::a('Открыть', ['/workspace/map'], ['class'=>'btn btn-primary']) ?></div></div></div>
</div>
'@

Write-View "$root\auth\login.php" @'
<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
$this->title = 'Вход';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body">
<h1 class="h3 mb-3">Вход</h1>
<?php $form = ActiveForm::begin(); ?>
<?= $form->field($model, 'username') ?>
<?= $form->field($model, 'password')->passwordInput() ?>
<?= $form->field($model, 'rememberMe')->checkbox() ?>
<?= Html::submitButton('Войти', ['class'=>'btn btn-primary w-100 mb-2']) ?>
<?= Html::a('Регистрация', ['/auth/register'], ['class'=>'btn btn-outline-secondary w-100']) ?>
<?php ActiveForm::end(); ?>
</div></div></div></div>
'@

Write-View "$root\auth\register.php" @'
<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
$this->title = 'Регистрация';
?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
<h1 class="h3 mb-3">Регистрация</h1>
<?php $form = ActiveForm::begin(); ?>
<?= $form->field($model, 'username') ?>
<?= $form->field($model, 'email') ?>
<?= $form->field($model, 'password')->passwordInput() ?>
<?= $form->field($model, 'password_repeat')->passwordInput() ?>
<?= Html::submitButton('Зарегистрироваться', ['class'=>'btn btn-primary w-100']) ?>
<?php ActiveForm::end(); ?>
</div></div></motion></motion>
'@

Write-Output 'views batch 1 ok'

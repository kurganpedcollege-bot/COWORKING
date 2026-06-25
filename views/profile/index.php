<?php

/** @var app\models\User $model */
/** @var int $bookingCount */

use yii\bootstrap5\Html;

$this->title = 'Личный кабинет';
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <p><strong>Логин:</strong> <?= Html::encode($model->username) ?></p>
        <p><strong>Email:</strong> <?= Html::encode($model->email) ?></p>
        <p><strong>Роль:</strong> <?= Html::encode($model->getRoleLabel()) ?></p>
        <p><strong>Бронирований:</strong> <?= (int) $bookingCount ?></p>
        <?= Html::a('Редактировать', ['update'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

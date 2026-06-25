<?php

/** @var app\models\Booking $model */

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

$this->title = 'Бронирование №' . $model->id;
?>
<h1 class="h4 mb-3"><?= Html::encode($this->title) ?></h1>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        [
            'label' => 'Пространство',
            'value' => $model->workspace->name ?? $model->workspace_id,
        ],
        ['attribute' => 'start_at', 'format' => 'datetime'],
        ['attribute' => 'end_at', 'format' => 'datetime'],
        [
            'attribute' => 'status',
            'value' => $model->getStatusLabel(),
        ],
        ['attribute' => 'total_price', 'format' => 'currency'],
        'notes:ntext',
        ['attribute' => 'created_at', 'format' => 'datetime'],
    ],
]) ?>

<div class="mt-2">
    <?= Html::a('Назад', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    <?php if ($model->canCancel()) : ?>
        <?= Html::a('Отменить', ['cancel', 'id' => $model->id], [
            'class' => 'btn btn-outline-danger',
            'data' => ['method' => 'post', 'confirm' => 'Отменить бронирование?'],
        ]) ?>
    <?php endif; ?>
</div>

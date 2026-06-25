<?php

/** @var app\models\search\BookingSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Booking;
use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Мои бронирования';
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        'id',
        [
            'attribute' => 'workspace_id',
            'label' => 'Пространство',
            'value' => fn (Booking $m) => $m->workspace->name ?? $m->workspace_id,
        ],
        [
            'attribute' => 'start_at',
            'format' => 'datetime',
        ],
        [
            'attribute' => 'end_at',
            'format' => 'datetime',
        ],
        [
            'attribute' => 'status',
            'filter' => Booking::statusLabels(),
            'content' => function (Booking $m) {
                return Html::tag('span', Html::encode($m->getStatusLabel()), [
                    'class' => 'badge badge-status badge-' . Html::encode($m->status),
                ]);
            },
        ],
        [
            'attribute' => 'total_price',
            'format' => 'currency',
        ],
        [
            'class' => yii\grid\ActionColumn::class,
            'template' => '{view} {cancel}',
            'buttons' => [
                'cancel' => function ($url, Booking $model) {
                    if (!$model->canCancel()) {
                        return '';
                    }
                    return Html::a('Отменить', ['cancel', 'id' => $model->id], [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'data' => ['method' => 'post', 'confirm' => 'Отменить бронирование?'],
                    ]);
                },
            ],
        ],
    ],
]) ?>

<p><?= Html::a('Новое бронирование', ['create'], ['class' => 'btn btn-primary']) ?></p>

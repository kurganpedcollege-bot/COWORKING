<?php

/** @var app\models\search\BookingSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Booking;
use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Бронирования';
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<p><?= Html::a('Создать', ['create'], ['class' => 'btn btn-primary']) ?></p>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        'id',
        'user_id',
        'workspace_id',
        ['attribute' => 'start_at', 'format' => 'datetime'],
        ['attribute' => 'end_at', 'format' => 'datetime'],
        [
            'attribute' => 'status',
            'filter' => Booking::statusLabels(),
            'content' => fn (Booking $m) => Html::tag('span', Html::encode($m->getStatusLabel()), [
                'class' => 'badge badge-status badge-' . Html::encode($m->status),
            ]),
        ],
        ['attribute' => 'total_price', 'format' => 'currency'],
        [
            'class' => yii\grid\ActionColumn::class,
        ],
    ],
]) ?>

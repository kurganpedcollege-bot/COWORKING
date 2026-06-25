<?php

/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Tariff;
use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Тарифы';
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<p><?= Html::a('Создать', ['create'], ['class' => 'btn btn-primary']) ?></p>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        'name',
        [
            'attribute' => 'workspace_type',
            'value' => fn (Tariff $m) => $m->getWorkspaceTypeLabel(),
        ],
        ['attribute' => 'price_per_hour', 'format' => 'currency'],
        ['attribute' => 'price_per_day', 'format' => 'currency'],
        [
            'class' => yii\grid\ActionColumn::class,
        ],
    ],
]) ?>

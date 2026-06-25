<?php

/** @var app\models\search\WorkspaceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Workspace;
use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Пространства';
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<p><?= Html::a('Создать', ['create'], ['class' => 'btn btn-primary']) ?></p>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        'id',
        'name',
        [
            'attribute' => 'type',
            'filter' => Workspace::typeLabels(),
            'value' => fn (Workspace $m) => $m->getTypeLabel(),
        ],
        'capacity',
        'floor',
        [
            'attribute' => 'is_active',
            'filter' => [1 => 'Да', 0 => 'Нет'],
            'value' => fn (Workspace $m) => $m->is_active ? 'Да' : 'Нет',
        ],
        [
            'class' => yii\grid\ActionColumn::class,
        ],
    ],
]) ?>

<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var app\models\Workspace $model */

$this->title = $model->name;
?>
<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        'name',
        [
            'attribute' => 'type',
            'value' => $model->getTypeLabel(),
        ],
        'description:ntext',
        'capacity',
        'floor',
        'latitude',
        'longitude',
        'has_power_outlet:boolean',
        'has_window:boolean',
        'map_row',
        'map_col',
        'is_active:boolean',
    ],
]) ?>
<p class="mt-2">
    <?= Html::a('Назад', ['index'], ['class' => 'btn btn-secondary']) ?>
    <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
</p>

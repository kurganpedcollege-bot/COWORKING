<?php

/** @var app\models\Workspace $model */
/** @var mixed $key */
/** @var int $index */
/** @var yii\widgets\ListView $widget */

use yii\bootstrap5\Html;

?>
<div class="card card-workspace h-100 shadow-sm">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title"><?= Html::encode($model->name) ?></h5>
        <p class="text-muted small mb-2"><?= Html::encode($model->getTypeLabel()) ?></p>
        <p class="card-text small flex-grow-1"><?= Html::encode(\yii\helpers\StringHelper::truncate((string) $model->description, 120)) ?></p>
        <p class="small mb-2">Вместимость: <strong><?= (int) $model->capacity ?></strong></p>
        <div class="mt-auto">
            <?= Html::a('Подробнее', ['view', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
</div>

<?php

/** @var app\models\search\WorkspaceSearch $model */

use app\models\Workspace;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

?>
<div class="card mb-3">
    <div class="card-body">
        <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['index']]); ?>
        <div class="row g-2">
            <?= $form->field($model, 'name', ['options' => ['class' => 'col-md-4']]) ?>
            <?= $form->field($model, 'type', ['options' => ['class' => 'col-md-3']])
                ->dropDownList(['' => 'Все типы'] + Workspace::typeLabels()) ?>
            <?= $form->field($model, 'capacity_min', ['options' => ['class' => 'col-md-2']])->input('number', ['min' => 1]) ?>
            <?= $form->field($model, 'available_date', ['options' => ['class' => 'col-md-2']])->input('date') ?>
            <div class="col-md-3 d-flex align-items-end pb-3">
                <?= Html::submitButton('Фильтр', ['class' => 'btn btn-primary me-2']) ?>
                <?= Html::a('Сброс', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php

use app\models\Workspace;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Workspace $model */

$form = ActiveForm::begin();
echo $form->field($model, 'name');
echo $form->field($model, 'type')->dropDownList(Workspace::typeLabels());
echo $form->field($model, 'description')->textarea(['rows' => 3]);
echo $form->field($model, 'capacity');
echo $form->field($model, 'floor');
echo $form->field($model, 'latitude');
echo $form->field($model, 'longitude');
echo $form->field($model, 'has_power_outlet')->checkbox();
echo $form->field($model, 'has_window')->checkbox();
echo $form->field($model, 'map_row');
echo $form->field($model, 'map_col');
echo $form->field($model, 'is_active')->checkbox();
echo Html::submitButton('Сохранить', ['class' => 'btn btn-primary']);
ActiveForm::end();

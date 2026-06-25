<?php

use app\models\Booking;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Booking $model */

$toLocal = static function (?string $dt): string {
    if ($dt === null || $dt === '') {
        return '';
    }
    $ts = strtotime($dt);

    return $ts ? date('Y-m-d\TH:i', $ts) : '';
};

$form = ActiveForm::begin();
echo $form->field($model, 'user_id');
echo $form->field($model, 'workspace_id');
echo $form->field($model, 'start_at')->input('datetime-local', ['value' => $toLocal($model->start_at)]);
echo $form->field($model, 'end_at')->input('datetime-local', ['value' => $toLocal($model->end_at)]);
echo $form->field($model, 'status')->dropDownList(Booking::statusLabels());
echo $form->field($model, 'total_price');
echo $form->field($model, 'notes')->textarea(['rows' => 2]);
echo Html::submitButton('Сохранить', ['class' => 'btn btn-primary']);
ActiveForm::end();

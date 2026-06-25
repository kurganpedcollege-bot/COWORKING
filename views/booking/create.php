<?php

/** @var app\models\BookingForm $model */
/** @var app\models\Workspace[] $workspaces */

use app\models\Workspace;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

$this->title = 'Новое бронирование';
$list = ArrayHelper::map($workspaces, 'id', function (Workspace $w) {
    return $w->name . ' (' . $w->getTypeLabel() . ')';
});
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <?php $form = ActiveForm::begin(); ?>
                <?= $form->field($model, 'workspace_id')->dropDownList($list, ['prompt' => 'Выберите место']) ?>
                <?= $form->field($model, 'date')->input('date') ?>
                <?= $form->field($model, 'start_time')->input('time', ['step' => 3600]) ?>
                <?= $form->field($model, 'end_time')->input('time', ['step' => 3600]) ?>
                <?= $form->field($model, 'notes')->textarea(['rows' => 3]) ?>
                <?= Html::submitButton('Создать', ['class' => 'btn btn-primary']) ?>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

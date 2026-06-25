<?php
use app\models\Workspace;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
$form = ActiveForm::begin();
echo $form->field($model,'workspace_type')->dropDownList(Workspace::typeLabels());
echo $form->field($model,'name');
echo $form->field($model,'price_per_hour');
echo $form->field($model,'price_per_day');
echo $form->field($model,'description')->textarea(['rows'=>2]);
echo Html::submitButton('Сохранить',['class'=>'btn btn-primary']);
ActiveForm::end();

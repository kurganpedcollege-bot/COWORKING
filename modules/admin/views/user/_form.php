<?php

use app\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\User $model */

$form = ActiveForm::begin();
echo $form->field($model, 'username');
echo $form->field($model, 'email');
echo $form->field($model, 'role')->dropDownList([
    User::ROLE_USER => 'Пользователь',
    User::ROLE_ADMIN => 'Администратор',
]);
echo Html::label('Пароль', 'password', ['class' => 'form-label']);
echo Html::passwordInput('password', '', ['class' => 'form-control mb-3', 'id' => 'password']);
echo Html::submitButton('Сохранить', ['class' => 'btn btn-primary']);
ActiveForm::end();

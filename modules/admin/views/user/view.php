<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var app\models\User $model */

$this->title = $model->username;
?>
<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        'username',
        'email',
        [
            'attribute' => 'role',
            'value' => $model->getRoleLabel(),
        ],
        'created_at:datetime',
        'updated_at:datetime',
    ],
]) ?>
<p class="mt-2">
    <?= Html::a('Назад', ['index'], ['class' => 'btn btn-secondary']) ?>
    <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
</p>

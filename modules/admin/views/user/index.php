<?php

/** @var app\models\search\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\User;
use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Пользователи';
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<p><?= Html::a('Создать', ['create'], ['class' => 'btn btn-primary']) ?></p>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        'id',
        'username',
        'email',
        [
            'attribute' => 'role',
            'filter' => User::roleLabels(),
            'value' => fn (User $m) => $m->getRoleLabel(),
        ],
        [
            'attribute' => 'created_at',
            'format' => 'datetime',
        ],
        [
            'class' => yii\grid\ActionColumn::class,
        ],
    ],
]) ?>

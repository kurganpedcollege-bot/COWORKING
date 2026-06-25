<?php

/** @var app\models\search\WorkspaceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\Html;
use yii\widgets\ListView;

$this->title = 'Пространства';
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<?= $this->render('_search', ['model' => $searchModel]) ?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'layout' => "<div class=\"row g-3\">{items}</div>\n{pager}",
    'itemOptions' => ['class' => 'col-md-4'],
    'emptyText' => 'Ничего не найдено.',
    'pager' => [
        'class' => yii\bootstrap5\LinkPager::class,
        'listOptions' => ['class' => 'pagination justify-content-center mt-3'],
    ],
]) ?>

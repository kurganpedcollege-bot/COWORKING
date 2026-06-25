<?php
use yii\widgets\DetailView;
use yii\bootstrap5\Html;
$this->title=$model->name;
echo DetailView::widget(['model'=>$model,'attributes'=>['id','workspace_type','name','price_per_hour','price_per_day']]);
echo Html::a('Back',['index'],['class'=>'btn btn-secondary']);

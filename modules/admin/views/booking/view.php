<?php
use yii\widgets\DetailView;
use yii\bootstrap5\Html;
$this->title='Booking #'.$model->id;
echo DetailView::widget(['model'=>$model,'attributes'=>['id','user_id','workspace_id','start_at','end_at','status','total_price']]);
echo Html::a('Back',['index'],['class'=>'btn btn-secondary']);

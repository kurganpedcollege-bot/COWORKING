$root = 'C:\Users\user\coworking-booking\views'
$d = 'd' + 'iv'
$badO = '<' + 'motion'
$goodO = '<' + $d
$badC = '</' + 'motion' + '>'
$goodC = '</' + $d + '>'

function W($path, $c) {
    $c = $c.Replace($badO, $goodO).Replace($badC, $goodC)
    $dir = Split-Path $path -Parent
    if (!(Test-Path $dir)) { New-Item -ItemType Directory -Force -Path $dir | Out-Null }
    [IO.File]::WriteAllText($path, $c, [Text.UTF8Encoding]::new($false))
}

W "$root\site\index.php" @'
<?php
use yii\bootstrap5\Html;
$this->title = 'Главная';
?>
<div class="hero-section text-center">
<h1 class="display-5 fw-bold">Коворкинг — удобное бронирование</h1>
<p class="lead mb-4">Опен-спейсы, переговорные и офисы в одном месте</p>
<?= Html::a('Пространства', ['/workspace/index'], ['class'=>'btn btn-light btn-lg me-2']) ?>
<?php if (Yii::$app->user->isGuest): ?><?= Html::a('Войти', ['/auth/login'], ['class'=>'btn btn-outline-light btn-lg']) ?><?php else: ?><?= Html::a('Бронировать', ['/booking/create'], ['class'=>'btn btn-outline-light btn-lg']) ?><?php endif; ?>
</motion>
<div class="row g-4 mt-2">
<div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><h5>Пространств</h5><p class="display-6"><?= (int)$workspaceCount ?></p></div></div></div>
<div class="col-md-4"><div class="card shadow-sm"><motion class="card-body"><h5>Активных броней</h5><p class="display-6"><?= (int)$bookingCount ?></p></div></div></div>
<div class="col-md-4"><motion class="card shadow-sm"><div class="card-body"><h5>Карта</h5><?= Html::a('Открыть', ['/workspace/map'], ['class'=>'btn btn-primary']) ?></div></div></motion>
</motion>
'@

W "$root\auth\login.php" @'
<?php
use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
$this->title='Вход';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body">
<h1 class="h3">Вход</h1>
<?php $form=ActiveForm::begin(); ?>
<?= $form->field($model,'username') ?>
<?= $form->field($model,'password')->passwordInput() ?>
<?= $form->field($model,'rememberMe')->checkbox() ?>
<div class="d-grid gap-2"><?= Html::submitButton('Войти',['class'=>'btn btn-primary']) ?><?= Html::a('Регистрация',['/auth/register'],['class'=>'btn btn-outline-secondary']) ?></div>
<?php ActiveForm::end(); ?>
</div></div></div></div>
'@

W "$root\auth\register.php" @'
<?php
use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
$this->title='Регистрация';
?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
<h1 class="h3">Регистрация</h1>
<?php $form=ActiveForm::begin(); ?>
<?= $form->field($model,'username') ?>
<?= $form->field($model,'email') ?>
<?= $form->field($model,'password')->passwordInput() ?>
<?= $form->field($model,'password_repeat')->passwordInput() ?>
<?= Html::submitButton('Зарегистрироваться',['class'=>'btn btn-primary w-100']) ?>
<?php ActiveForm::end(); ?>
</div></div></div></div>
'@

W "$root\workspace\index.php" @'
<?php
use app\models\Workspace; use yii\bootstrap5\Html; use yii\grid\GridView; use yii\widgets\ListView;
$this->title='Пространства';
?>
<h1><?= Html::encode($this->title) ?></h1>
<?= $this->render('_search', ['model'=>$searchModel]) ?>
<?= ListView::widget([
'dataProvider'=>$dataProvider,
'itemView'=>function($model){ return Html::tag('div',
Html::tag('div',Html::encode($model->name),['class'=>'card-title h5']).
Html::tag('p',Html::encode($model->getTypeLabel()),['class'=>'text-muted']).
Html::tag('p',Html::encode($model->description),['class'=>'small']).
Html::a('Подробнее',['view','id'=>$model->id],['class'=>'btn btn-sm btn-primary']).
(Yii::$app->user->isGuest?'':Html::a('Забронировать',['/booking/create','workspace_id'=>$model->id],['class'=>'btn btn-sm btn-success ms-1'])),
['class'=>'card-body']),['class'=>'card card-workspace shadow-sm mb-3']); },
'layout'=>"{items}\n{pager}",
]) ?>
'@

W "$root\workspace\_search.php" @'
<?php
use app\models\Workspace; use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
?>
<div class="card mb-3"><div class="card-body">
<?php $form=ActiveForm::begin(['method'=>'get','action'=>['index']]); ?>
<div class="row"><?= $form->field($model,'name',['options'=>['class'=>'col-md-4']]) ?>
<?= $form->field($model,'type',['options'=>['class'=>'col-md-3']])->dropDownList([''=>'Все']+Workspace::typeLabels()) ?>
<?= $form->field($model,'floor',['options'=>['class'=>'col-md-2']]) ?>
<div class="col-md-3 d-flex align-items-end"><?= Html::submitButton('Фильтр',['class'=>'btn btn-primary me-2']) ?><?= Html::a('Сброс',['index'],['class'=>'btn btn-outline-secondary']) ?></div></div>
<?php ActiveForm::end(); ?></motion></motion>
'@

W "$root\workspace\view.php" @'
<?php
use yii\bootstrap5\Html;
$this->title=$model->name;
$badge=$busyNow?'busy':'free';
?>
<div class="card shadow-sm"><div class="card-body">
<h1><?= Html::encode($model->name) ?> <span class="badge badge-status badge-<?= $badge ?>"><?= $busyNow?'Занято':'Свободно' ?></span></h1>
<p><strong>Тип:</strong> <?= Html::encode($model->getTypeLabel()) ?></p>
<p><strong>Вместимость:</strong> <?= (int)$model->capacity ?></p>
<p><?= Html::encode($model->description) ?></p>
<?php if(!Yii::$app->user->isGuest): ?><?= Html::a('Забронировать',['/booking/create','workspace_id'=>$model->id],['class'=>'btn btn-success']) ?><?php endif; ?>
<?= Html::a('Назад',['index'],['class'=>'btn btn-outline-secondary']) ?>
</div></div>
'@

W "$root\workspace\map.php" @'
<?php
use yii\bootstrap5\Html;
$this->title='Карта пространств';
$points=json_encode(array_map(fn($w)=>['name'=>$w->name,'lat'=>(float)$w->latitude,'lng'=>(float)$w->longitude,'type'=>$w->getTypeLabel()],$workspaces));
?>
<h1><?= Html::encode($this->title) ?></h1>
<div id="workspace-map" class="mb-3"></motion>
<ul class="list-group"><?php foreach($workspaces as $w): ?><li class="list-group-item d-flex justify-content-between"><span><?= Html::encode($w->name) ?> (<?= Html::encode($w->getTypeLabel()) ?>)</span><span class="text-muted">этаж <?= (int)$w->floor ?></span></li><?php endforeach; ?></ul>
<?php $this->registerJs("window.coworkingMap=".$points.";document.getElementById('workspace-map').innerHTML='<p class=\"p-3 text-muted\">Карта: '+window.coworkingMap.length+' точек (подключите Яндекс/Google Maps API)</p>';"); ?>
'@

W "$root\booking\index.php" @'
<?php
use app\models\Booking; use yii\bootstrap5\Html; use yii\grid\GridView;
$this->title='Мои бронирования';
?>
<h1><?= Html::encode($this->title) ?> <?= Html::a('Новое',['create'],['class'=>'btn btn-success btn-sm']) ?></h1>
<?= GridView::widget([
'dataProvider'=>$dataProvider,'filterModel'=>$searchModel,
'columns'=>[
['attribute'=>'workspace_id','value'=>fn($m)=>$m->workspace->name??''],
'start_at:datetime','end_at:datetime',
['attribute'=>'status','format'=>'raw','value'=>fn($m)=>Html::tag('span',$m->getStatusLabel(),['class'=>'badge badge-status badge-'.$m->status])],
'total_price:currency',
['class'=>'yii\grid\ActionColumn','template'=>'{view} {cancel}','buttons'=>[
'cancel'=>fn($url,$m)=>$m->canCancel()?Html::a('Отменить',['cancel','id'=>$m->id],['class'=>'btn btn-sm btn-danger','data-method'=>'post']):'',
]],
],
]); ?>
'@

W "$root\booking\create.php" @'
<?php
use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
$this->title='Новое бронирование';
?>
<h1><?= Html::encode($this->title) ?></h1>
<div class="card shadow-sm"><div class="card-body">
<?php $form=ActiveForm::begin(); ?>
<?= $form->field($model,'workspace_id')->dropDownList(\yii\helpers\ArrayHelper::map($workspaces,'id',fn($w)=>$w->name.' ('.$w->getTypeLabel().')')) ?>
<?= $form->field($model,'date')->input('date',['min'=>date('Y-m-d')]) ?>
<div class="row"><?= $form->field($model,'start_time',['options'=>['class'=>'col-md-6']])->input('time') ?>
<?= $form->field($model,'end_time',['options'=>['class'=>'col-md-6']])->input('time') ?></div>
<?= $form->field($model,'notes')->textarea(['rows'=>3]) ?>
<?= Html::submitButton('Забронировать',['class'=>'btn btn-primary']) ?>
<?php ActiveForm::end(); ?></div></div>
'@

W "$root\booking\view.php" @'
<?php
use yii\bootstrap5\Html;
$this->title='Бронирование #'.$model->id;
?>
<div class="card shadow-sm"><div class="card-body">
<h1><?= Html::encode($this->title) ?> <span class="badge badge-status badge-<?= $model->status ?>"><?= Html::encode($model->getStatusLabel()) ?></span></h1>
<p><strong>Пространство:</strong> <?= Html::encode($model->workspace->name??'') ?></p>
<p><strong>Начало:</strong> <?= Yii::$app->formatter->asDatetime($model->start_at) ?></p>
<p><strong>Окончание:</strong> <?= Yii::$app->formatter->asDatetime($model->end_at) ?></p>
<p><strong>Сумма:</strong> <?= Yii::$app->formatter->asCurrency($model->total_price) ?></p>
<?php if($model->canCancel()): ?><?= Html::a('Отменить',['cancel','id'=>$model->id],['class'=>'btn btn-danger','data-method'=>'post','data-confirm'=>'Отменить бронирование?']) ?><?php endif; ?>
<?= Html::a('К списку',['index'],['class'=>'btn btn-outline-secondary']) ?>
</div></div>
'@

W "$root\booking\history.php" @'
<?php
use yii\bootstrap5\Html; use yii\grid\GridView;
$this->title='История бронирований';
?>
<h1><?= Html::encode($this->title) ?></h1>
<?= GridView::widget(['dataProvider'=>$dataProvider,'filterModel'=>$searchModel,'columns'=>[
['attribute'=>'workspace_id','value'=>fn($m)=>$m->workspace->name??''],
'start_at:datetime','end_at:datetime',
['attribute'=>'status','format'=>'raw','value'=>fn($m)=>Html::tag('span',$m->getStatusLabel(),['class'=>'badge badge-status badge-'.$m->status])],
'total_price',
]]); ?>
'@

W "$root\profile\index.php" @'
<?php
use yii\bootstrap5\Html;
$this->title='Профиль';
?>
<div class="card shadow-sm"><div class="card-body">
<h1><?= Html::encode($model->username) ?></h1>
<p>Email: <?= Html::encode($model->email) ?></p>
<p>Роль: <?= Html::encode($model->getRoleLabel()) ?></p>
<p>Бронирований: <?= (int)$bookingCount ?></p>
<?= Html::a('Редактировать',['update'],['class'=>'btn btn-primary']) ?>
</div></div>
'@

W "$root\profile\update.php" @'
<?php
use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
$this->title='Редактирование профиля';
?>
<div class="card shadow-sm"><div class="card-body">
<?php $form=ActiveForm::begin(); ?>
<?= $form->field($model,'username') ?>
<?= $form->field($model,'email') ?>
<?= Html::submitButton('Сохранить',['class'=>'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>
</div></div>
'@

# Admin views
$admin='C:\Users\user\coworking-booking\modules\admin\views'
W "$admin\layouts\main.php" @'
<?php
use app\assets\AppAsset; use yii\bootstrap5\Html; use yii\bootstrap5\Nav; use yii\bootstrap5\NavBar;
AppAsset::register($this);
$this->registerCsrfMetaTags();
?>
<?php $this->beginPage() ?><!DOCTYPE html><html lang="ru"><head><meta charset="<?=Yii::$app->charset?>"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=Html::encode($this->title)?> — Админ</title><?php $this->head() ?></head><body><?php $this->beginBody() ?>
<?php NavBar::begin(['brandLabel'=>'Админ-панель','brandUrl'=>['/admin/dashboard/index'],'options'=>['class'=>'navbar-dark bg-dark mb-3']]);
echo Nav::widget(['options'=>['class'=>'navbar-nav'],'items'=>[
['label'=>'Дашборд','url'=>['/admin/dashboard/index']],
['label'=>'Пользователи','url'=>['/admin/user/index']],
['label'=>'Пространства','url'=>['/admin/workspace/index']],
['label'=>'Брони','url'=>['/admin/booking/index']],
['label'=>'Тарифы','url'=>['/admin/tariff/index']],
['label'=>'На сайт','url'=>['/site/index']],
]]); NavBar::end(); ?>
<main class="container"><?= $content ?></main>
<?php $this->endBody() ?></body></html><?php $this->endPage() ?>
'@

W "$admin\dashboard\index.php" @'
<?php
use app\models\Booking; use yii\bootstrap5\Html;
$this->title='Дашборд';
?>
<h1 class="mb-4">Статистика</h1>
<div class="row g-3">
<div class="col-md-2"><div class="card stat-card"><div class="card-body"><h6>Пользователи</h6><p class="h3"><?= (int)$stats['users'] ?></p></div></div></div>
<div class="col-md-2"><div class="card stat-card"><div class="card-body"><h6>Пространства</h6><p class="h3"><?= (int)$stats['workspaces'] ?></p></div></div></div>
<div class="col-md-2"><div class="card stat-card"><div class="card-body"><h6>Брони</h6><p class="h3"><?= (int)$stats['bookings'] ?></p></div></div></div>
<div class="col-md-2"><div class="card stat-card"><div class="card-body"><h6>Активные</h6><p class="h3"><?= (int)$stats['activeBookings'] ?></p></div></div></div>
<div class="col-md-2"><div class="card stat-card"><motion class="card-body"><h6>Выручка</h6><p class="h3"><?= Yii::$app->formatter->asCurrency($stats['revenue']) ?></p></div></div></div>
</div>
<h2 class="mt-4">Последние бронирования</h2>
<table class="table table-striped"><thead><tr><th>ID</th><th>Пользователь</th><th>Пространство</th><th>Начало</th><th>Статус</th></tr></thead><tbody>
<?php foreach($recentBookings as $b): ?><tr><td><?= $b->id ?></td><td><?= Html::encode($b->user->username??'') ?></td><td><?= Html::encode($b->workspace->name??'') ?></td><td><?= Yii::$app->formatter->asDatetime($b->start_at) ?></td><td><span class="badge badge-<?= $b->status ?>"><?= Html::encode($b->getStatusLabel()) ?></span></td></tr><?php endforeach; ?>
</tbody></table>
'@

$crud = @('user','workspace','booking','tariff')
foreach ($c in $crud) {
W "$admin\$c\index.php" "<?php use yii\bootstrap5\Html; use yii\grid\GridView; `$this->title=ucfirst('$c'); ?><h1><?= Html::encode(`$this->title) ?> <?= Html::a('Создать',['create'],['class'=>'btn btn-success btn-sm']) ?></h1><?= GridView::widget(['dataProvider'=>`$dataProvider,'filterModel'=>isset(`$searchModel)?`$searchModel:null]); ?>"
W "$admin\$c\view.php" "<?php use yii\bootstrap5\Html; use yii\widgets\DetailView; `$this->title='Просмотр'; ?><h1><?= Html::encode(`$this->title) ?></h1><?= DetailView::widget(['model'=>`$model,'attributes'=>array_keys(`$model->attributes)]); ?> <?= Html::a('Назад',['index'],['class'=>'btn btn-secondary']) ?>"
W "$admin\$c\create.php" "<?php `$this->title='Создание'; ?><h1><?= Html::encode(`$this->title) ?></h1><?= `$this->render('_form',['model'=>`$model]) ?>"
W "$admin\$c\update.php" "<?php `$this->title='Редактирование'; ?><h1><?= Html::encode(`$this->title) ?></h1><?= `$this->render('_form',['model'=>`$model]) ?>"
}

W "$admin\user\_form.php" @'
<?php use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html; use app\models\User;
$form=ActiveForm::begin();
echo $form->field($model,'username').$form->field($model,'email').$form->field($model,'role')->dropDownList([User::ROLE_USER=>'Пользователь',User::ROLE_ADMIN=>'Администратор']);
echo '<div class="mb-3"><label class="form-label">Пароль</label><input type="password" name="password" class="form-control"></div>';
echo Html::submitButton('Сохранить',['class'=>'btn btn-primary']); ActiveForm::end();
'@

W "$admin\workspace\_form.php" @'
<?php use app\models\Workspace; use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
$form=ActiveForm::begin();
echo $form->field($model,'name').$form->field($model,'type')->dropDownList(Workspace::typeLabels());
echo $form->field($model,'description')->textarea(['rows'=>3]);
echo $form->field($model,'capacity').$form->field($model,'floor').$form->field($model,'latitude').$form->field($model,'longitude');
echo $form->field($model,'is_active')->checkbox();
echo Html::submitButton('Сохранить',['class'=>'btn btn-primary']); ActiveForm::end();
'@

W "$admin\booking\_form.php" @'
<?php use app\models\Booking; use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
$form=ActiveForm::begin();
echo $form->field($model,'user_id').$form->field($model,'workspace_id');
echo $form->field($model,'start_at')->input('datetime-local');
echo $form->field($model,'end_at')->input('datetime-local');
echo $form->field($model,'status')->dropDownList(Booking::statusLabels());
echo $form->field($model,'total_price').$form->field($model,'notes')->textarea(['rows'=>2]);
echo Html::submitButton('Сохранить',['class'=>'btn btn-primary']); ActiveForm::end();
'@

W "$admin\tariff\_form.php" @'
<?php use app\models\Workspace; use yii\bootstrap5\ActiveForm; use yii\bootstrap5\Html;
$form=ActiveForm::begin();
echo $form->field($model,'workspace_type')->dropDownList(Workspace::typeLabels());
echo $form->field($model,'name').$form->field($model,'price_per_hour').$form->field($model,'price_per_day');
echo $form->field($model,'description')->textarea(['rows'=>2]);
echo Html::submitButton('Сохранить',['class'=>'btn btn-primary']); ActiveForm::end();
'@

'OK' | Out-File C:\Users\user\coworking-booking\views-build-done.txt -Encoding utf8

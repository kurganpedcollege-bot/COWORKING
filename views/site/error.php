<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error card shadow-sm">
    <div class="card-body">
        <h1><?= Html::encode($this->title) ?></h1>
        <p><?= nl2br(Html::encode($message)) ?></p>
        <p><?= Html::a('На главную', ['/site/index'], ['class' => 'btn btn-primary']) ?></p>
    </div>
</div>

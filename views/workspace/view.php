<?php

/** @var app\models\Workspace $model */
/** @var bool $busyNow */
/** @var array $slots */

use yii\bootstrap5\Html;

$this->title = $model->name;
$badge = $busyNow ? 'busy' : 'free';
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="h3">
            <?= Html::encode($model->name) ?>
            <?= Html::tag('span', $busyNow ? 'Занято' : 'Свободно', [
                'class' => 'badge badge-status badge-' . $badge,
            ]) ?>
        </h1>
        <p class="mb-1"><strong>Тип:</strong> <?= Html::encode($model->getTypeLabel()) ?></p>
        <p class="mb-1"><strong>Вместимость:</strong> <?= (int) $model->capacity ?></p>
        <p class="mb-1">
            <strong>Розетка:</strong> <?= ($model->has_power_outlet ?? true) ? 'да' : 'нет' ?>
            &nbsp;|&nbsp;
            <strong>Окно:</strong> <?= ($model->has_window ?? false) ? 'да' : 'нет' ?>
        </p>
        <p><?= Html::encode($model->description) ?></p>

        <?php if (!empty($slots)) : ?>
            <h5 class="mt-3">Свободные слоты на сегодня</h5>
            <ul class="list-inline">
                <?php foreach ($slots as $slot) : ?>
                    <li class="list-inline-item">
                        <span class="badge badge-status badge-free"><?= Html::encode($slot['label']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p class="text-muted">На сегодня свободных слотов нет.</p>
        <?php endif; ?>

        <div class="mt-3">
            <?php if (!Yii::$app->user->isGuest) : ?>
                <?= Html::a('Забронировать', ['/booking/create', 'workspace_id' => $model->id], ['class' => 'btn btn-success me-2']) ?>
                <?= Html::a('Слоты на дату', ['/workspace/slots', 'id' => $model->id], ['class' => 'btn btn-outline-primary me-2']) ?>
            <?php endif; ?>
            <?= Html::a('Назад', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>
</div>

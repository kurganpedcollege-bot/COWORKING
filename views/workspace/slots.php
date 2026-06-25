<?php

/** @var app\models\Workspace $model */
/** @var array $slots */
/** @var string $date */

use yii\bootstrap5\Html;

$this->title = 'Свободные слоты';
?>
<h1 class="h4 mb-3"><?= Html::encode($this->title) ?>: <?= Html::encode($model->name) ?></h1>
<p class="text-muted">Дата: <?= Html::encode($date) ?></p>

<?php if ($slots) : ?>
    <ul class="list-inline">
        <?php foreach ($slots as $slot) : ?>
            <li class="list-inline-item mb-2">
                <span class="badge badge-status badge-free"><?= Html::encode($slot['label']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else : ?>
    <p class="text-muted">Свободных слотов нет.</p>
<?php endif; ?>

<p class="mt-3">
    <?= Html::a('К месту', ['view', 'id' => $model->id], ['class' => 'btn btn-outline-primary']) ?>
    <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
</p>

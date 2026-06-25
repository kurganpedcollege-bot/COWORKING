<?php

use app\models\Workspace;
use yii\bootstrap5\Html;

/** @var array $stats */
/** @var app\models\Booking[] $recentBookings */
/** @var array $popularWorkspaces */
/** @var array $occupancyByDay */

$this->title = 'Панель администратора';
?>
<h1 class="mb-4"><?= Html::encode($this->title) ?></h1>
<p>
    Пользователей: <strong><?= (int) $stats['users'] ?></strong> |
    Пространств: <strong><?= (int) $stats['workspaces'] ?></strong> |
    Броней: <strong><?= (int) $stats['bookings'] ?></strong> |
    Активных: <strong><?= (int) $stats['activeBookings'] ?></strong> |
    Выручка: <strong><?= Yii::$app->formatter->asCurrency($stats['revenue']) ?></strong>
</p>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="card-title">Популярные места</h5>
                <ul class="list-group list-group-flush">
                <?php foreach ($popularWorkspaces as $row): ?>
                    <?php $ws = Workspace::findOne($row['workspace_id']); ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= Html::encode($ws->name ?? ('ID ' . $row['workspace_id'])) ?></span>
                        <span class="badge bg-primary"><?= (int) $row['cnt'] ?> броней</span>
                    </li>
                <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="card-title">Занятость по дням (7 дней)</h5>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Дата</th><th>Броней</th></tr></thead>
                    <tbody>
                    <?php foreach ($occupancyByDay as $day => $count): ?>
                        <tr>
                            <td><?= Html::encode(Yii::$app->formatter->asDate($day)) ?></td>
                            <td><?= (int) $count ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Пользователь</th><th>Пространство</th><th>Начало</th><th>Статус</th></tr>
    </thead>
    <tbody>
    <?php foreach ($recentBookings as $b): ?>
        <tr>
            <td><?= (int) $b->id ?></td>
            <td><?= Html::encode($b->user->username ?? '') ?></td>
            <td><?= Html::encode($b->workspace->name ?? '') ?></td>
            <td><?= Yii::$app->formatter->asDatetime($b->start_at) ?></td>
            <td><span class="badge badge-status badge-<?= Html::encode($b->status) ?>"><?= Html::encode($b->getStatusLabel()) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

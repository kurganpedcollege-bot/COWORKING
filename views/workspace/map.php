<?php

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Схема зала';

$maxRow = 1;
$maxCol = 1;
foreach ($workspaces as $w) {
    $maxRow = max($maxRow, (int) ($w->map_row ?? 1));
    $maxCol = max($maxCol, (int) ($w->map_col ?? 1));
}
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<div class="workspace-grid mb-4">
    <?php for ($r = 1; $r <= $maxRow; $r++) : ?>
        <div class="workspace-grid-row">
            <?php for ($c = 1; $c <= $maxCol; $c++) : ?>
                <?php
                $cell = null;
                foreach ($workspaces as $w) {
                    if ((int) ($w->map_row ?? 0) === $r && (int) ($w->map_col ?? 0) === $c) {
                        $cell = $w;
                        break;
                    }
                }
                ?>
                <?php if ($cell) : ?>
                    <a href="<?= Url::to(['view', 'id' => $cell->id]) ?>" class="workspace-grid-cell occupied workspace-grid-cell--<?= Html::encode($cell->type) ?> text-decoration-none">
                        <strong><?= Html::encode($cell->name) ?></strong>
                        <small><?= Html::encode($cell->getTypeLabel()) ?></small>
                    </a>
                <?php else : ?>
                    <div class="workspace-grid-cell empty"></div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    <?php endfor; ?>
</div>

<ul class="list-group">
    <?php foreach ($workspaces as $w) : ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><?= Html::encode($w->name) ?> (<?= Html::encode($w->getTypeLabel()) ?>)</span>
            <?php if ($w->floor !== null) : ?>
                <span class="text-muted">этаж <?= (int) $w->floor ?></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>

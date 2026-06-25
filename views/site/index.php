<?php

/** @var int $workspaceCount */
/** @var int $bookingCount */
/** @var int $openSpaceCount */
/** @var int $deskCount */
/** @var int $officeCount */
/** @var app\models\Tariff[] $tariffs */
/** @var app\models\Workspace[] $featuredWorkspaces */

use yii\bootstrap5\Html;

$this->title = 'Главная';

$booking = Yii::$app->params['booking'] ?? [];
$workHours = ($booking['workDayStart'] ?? '08:00') . ' — ' . ($booking['workDayEnd'] ?? '22:00');

$features = [
    ['icon' => '☕', 'title' => 'Кофе и чай', 'text' => 'Бесплатные напитки в общей зоне весь рабочий день'],
    ['icon' => '📶', 'title' => 'Скоростной Wi‑Fi', 'text' => 'Оптоволокно 500 Мбит/с, отдельная сеть для гостей'],
    ['icon' => '🖨️', 'title' => 'Офисная техника', 'text' => 'Принтер, сканер и переговорные с проектором'],
    ['icon' => '🔌', 'title' => 'Розетки у каждого места', 'text' => 'Удобная эргономика и USB-порты на рабочих столах'],
    ['icon' => '🕐', 'title' => 'Гибкий график', 'text' => 'Бронирование по часам с ' . Html::encode($workHours)],
    ['icon' => '📍', 'title' => 'Удобное расположение', 'text' => 'В центре города, 5 минут от метро'],
];

$steps = [
    ['num' => '1', 'title' => 'Выберите пространство', 'text' => 'Отфильтруйте по типу, этажу или откройте схему зала'],
    ['num' => '2', 'title' => 'Укажите дату и время', 'text' => 'Свободные слоты отображаются в реальном времени'],
    ['num' => '3', 'title' => 'Подтвердите бронь', 'text' => 'Бронь появится в личном кабинете — можно отменить заранее'],
];
?>
<div class="hero-section">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="hero-badge">Коворкинг в центре города</span>
            <h1 class="display-5 fw-bold mb-3"><?= Html::encode(Yii::$app->name) ?></h1>
            <p class="lead mb-4">
                <?= (int) $deskCount ?> рабочих столов, <?= (int) $openSpaceCount ?> опен-спейса
                и <?= (int) $officeCount ?> офисов — бронируйте онлайн за пару минут.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('Выбрать место', ['/workspace/index'], ['class' => 'btn btn-light btn-lg']) ?>
                <?= Html::a('Схема зала', ['/workspace/map'], ['class' => 'btn btn-outline-light btn-lg']) ?>
                <?php if (Yii::$app->user->isGuest) : ?>
                    <?= Html::a('Вход', ['/auth/login'], ['class' => 'btn btn-outline-light btn-lg']) ?>
                <?php else : ?>
                    <?= Html::a('Мои брони', ['/booking/index'], ['class' => 'btn btn-outline-light btn-lg']) ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block">
            <div class="hero-stats-panel">
                <div class="hero-stat-item">
                    <span class="hero-stat-value"><?= (int) $deskCount ?></span>
                    <span class="hero-stat-label">столов</span>
                </div>
                <div class="hero-stat-item">
                    <span class="hero-stat-value"><?= (int) $openSpaceCount ?></span>
                    <span class="hero-stat-label">опен-спейса</span>
                </div>
                <div class="hero-stat-item">
                    <span class="hero-stat-value"><?= (int) $officeCount ?></span>
                    <span class="hero-stat-label">офисов</span>
                </div>
                <div class="hero-stat-item">
                    <span class="hero-stat-value"><?= (int) $bookingCount ?></span>
                    <span class="hero-stat-label">активных броней</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-5">
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-card--desk h-100 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon">🪑</div>
                <p class="stat-value mb-0"><?= (int) $deskCount ?></p>
                <p class="stat-label mb-0">Рабочих столов</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-card--open h-100 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon">🏢</div>
                <p class="stat-value mb-0"><?= (int) $openSpaceCount ?></p>
                <p class="stat-label mb-0">Опен-спейса</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-card--office h-100 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon">🚪</div>
                <p class="stat-value mb-0"><?= (int) $officeCount ?></p>
                <p class="stat-label mb-0">Офисов</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-card--booking h-100 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon">📅</div>
                <p class="stat-value mb-0"><?= (int) $bookingCount ?></p>
                <p class="stat-label mb-0">Активных броней</p>
            </div>
        </div>
    </div>
</div>

<section class="mb-5">
    <h2 class="section-title mb-4">Что мы предлагаем</h2>
    <div class="row g-3">
        <?php foreach ($features as $feature) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="card feature-card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="feature-icon" aria-hidden="true"><?= $feature['icon'] ?></span>
                        <h5 class="card-title mt-2"><?= Html::encode($feature['title']) ?></h5>
                        <p class="card-text text-muted small mb-0"><?= Html::encode($feature['text']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="mb-5">
    <h2 class="section-title mb-4">Как забронировать</h2>
    <div class="row g-3">
        <?php foreach ($steps as $step) : ?>
            <div class="col-md-4">
                <div class="card step-card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="step-number"><?= Html::encode($step['num']) ?></span>
                        <h5 class="card-title"><?= Html::encode($step['title']) ?></h5>
                        <p class="card-text text-muted small mb-0"><?= Html::encode($step['text']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($tariffs)) : ?>
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <h2 class="section-title mb-0">Тарифы</h2>
        <span class="text-muted small">Цены указаны за час / за день</span>
    </div>
    <div class="row g-3">
        <?php foreach ($tariffs as $tariff) : ?>
            <div class="col-md-6 col-lg-3">
                <div class="card tariff-card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <span class="tariff-type"><?= Html::encode($tariff->getWorkspaceTypeLabel()) ?></span>
                        <h5 class="card-title"><?= Html::encode($tariff->name) ?></h5>
                        <p class="tariff-price mb-1">
                            <?= number_format((float) $tariff->price_per_hour, 0, '.', ' ') ?> ₽<span class="text-muted">/час</span>
                        </p>
                        <?php if ($tariff->price_per_day !== null) : ?>
                            <p class="text-muted small mb-3">
                                или <?= number_format((float) $tariff->price_per_day, 0, '.', ' ') ?> ₽/день
                            </p>
                        <?php else : ?>
                            <p class="mb-3"></p>
                        <?php endif; ?>
                        <div class="mt-auto">
                            <?= Html::a('Смотреть места', ['/workspace/index', 'WorkspaceSearch' => ['type' => $tariff->workspace_type]], ['class' => 'btn btn-outline-primary btn-sm w-100']) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($featuredWorkspaces)) : ?>
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <h2 class="section-title mb-0">Популярные пространства</h2>
        <?= Html::a('Все пространства →', ['/workspace/index'], ['class' => 'text-decoration-none']) ?>
    </div>
    <div class="row g-3">
        <?php foreach ($featuredWorkspaces as $ws) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-workspace h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <span class="workspace-type-badge workspace-type-badge--<?= Html::encode($ws->type) ?>">
                            <?= Html::encode($ws->getTypeLabel()) ?>
                        </span>
                        <h5 class="card-title mt-2"><?= Html::encode($ws->name) ?></h5>
                        <p class="card-text text-muted small flex-grow-1">
                            <?= Html::encode(\yii\helpers\StringHelper::truncate((string) $ws->description, 100)) ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                            <span>Вместимость: <?= (int) $ws->capacity ?></span>
                            <?php if ($ws->floor !== null) : ?>
                                <span>Этаж <?= (int) $ws->floor ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="workspace-tags mb-2">
                            <?php if ($ws->has_power_outlet) : ?>
                                <span class="badge bg-light text-dark border">🔌 Розетка</span>
                            <?php endif; ?>
                            <?php if ($ws->has_window) : ?>
                                <span class="badge bg-light text-dark border">🪟 Окно</span>
                            <?php endif; ?>
                        </div>
                        <?= Html::a('Забронировать', ['/workspace/view', 'id' => $ws->id], ['class' => 'btn btn-primary btn-sm mt-auto']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<div class="cta-banner text-center">
    <h3 class="mb-2">Готовы начать работу?</h3>
    <p class="mb-3 opacity-75">Выберите место на схеме зала или в каталоге пространств</p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <?= Html::a('Каталог пространств', ['/workspace/index'], ['class' => 'btn btn-light']) ?>
        <?= Html::a('Схема зала', ['/workspace/map'], ['class' => 'btn btn-outline-light']) ?>
    </div>
</div>

<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

use app\modules\admin\Nav;

$controller = Yii::$app->controller;
$currentController = $controller?->id ?? '';
$currentModuleId = $controller?->module?->id ?? '';

$navLinkClass = static function (array $item) use ($currentController, $currentModuleId): string {
    $moduleId = $item['moduleId'] ?? 'admin';
    $isActive = $currentController === $item['controller'] && $currentModuleId === $moduleId;

    return 'nav-link' . ($isActive ? ' active' : '');
};

$items = Nav::items();
?>
<aside class="admin-sidenav-card" id="sidenav-main" aria-label="Навигация админ-панели">
    <div class="admin-sidenav-card__header sidenav-header">
        <button type="button" class="admin-sidenav-close" id="iconSidenav" aria-label="Закрыть меню">
            <i class="material-symbols-rounded">close</i>
        </button>
        <a class="admin-sidenav-brand" href="<?= Yii::getAlias('@web/admin') ?>">
            <span class="admin-sidenav-brand__title"><?= Html::encode(Yii::$app->name) ?></span>
        </a>
    </div>

    <div class="admin-sidenav-card__body" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link <?= $currentController === 'default' && $currentModuleId === 'admin' ? 'active' : '' ?>"
                   href="<?= Yii::getAlias('@web/admin') ?>">
                    <i class="material-symbols-rounded">dashboard</i>
                    <span class="nav-link-text">Дашборд</span>
                </a>
            </li>

            <?php $group = null; ?>
            <?php foreach ($items as $item): ?>
                <?php if ($item['group'] !== $group): ?>
                    <?php $group = $item['group']; ?>
                    <li class="nav-item">
                        <div class="nav-section"><?= Html::encode($group) ?></div>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="<?= $navLinkClass($item) ?>" href="<?= \yii\helpers\Url::to($item['url']) ?>">
                        <i class="material-symbols-rounded"><?= Html::encode($item['icon']) ?></i>
                        <span class="nav-link-text"><?= Html::encode($item['label']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="admin-sidenav-card__footer sidenav-footer">
        <?= Html::beginForm(['/admin/logout'], 'post', ['class' => 'w-100']) ?>
        <?= Html::submitButton(
            '<i class="material-symbols-rounded me-1">logout</i>Выход',
            ['class' => 'btn admin-btn-logout w-100'],
        ) ?>
        <?= Html::endForm() ?>
    </div>
</aside>
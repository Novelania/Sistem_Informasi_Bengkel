<?php
/**
 * Reusable KPI Stat Card Partial
 *
 * Parameter:
 * - $label     (string) : judul metrik (misal: "Total Pelanggan")
 * - $value     (string) : nilai utama (misal: "1.284")
 * - $icon      (string) : kelas Bootstrap Icons (misal: "bi-people-fill")
 * - $variant   (string) : 'blue' | 'navy' | 'amber' | 'emerald'
 * - $trend     (string) : teks pill perubahan (misal: "+12%")
 * - $trendType (string) : 'up' | 'down' | 'info'
 * - $meta      (string) : keterangan tambahan di samping trend
 */
$label     = $label ?? 'Metrik';
$value     = $value ?? '0';
$icon      = $icon ?? 'bi-graph-up';
$variant   = $variant ?? 'blue';
$trend     = $trend ?? '';
$trendType = $trendType ?? 'up';
$meta      = $meta ?? '';

$trendClass = match ($trendType) {
    'down' => 'bk-trend-down',
    'info' => 'bk-trend-info',
    default => 'bk-trend-up',
};
$trendIcon = match ($trendType) {
    'down' => 'bi-arrow-down-right',
    'info' => 'bi-clock-history',
    default => 'bi-arrow-up-right',
};
?>
<div class="bk-stat-card variant-<?= esc($variant) ?>">
    <div class="bk-stat-top">
        <p class="bk-stat-label"><?= esc($label) ?></p>
        <div class="bk-stat-icon" aria-hidden="true">
            <i class="bi <?= esc($icon) ?>"></i>
        </div>
    </div>
    <h2 class="bk-stat-value"><?= esc($value) ?></h2>
    <div class="bk-stat-footer">
        <?php if ($trend !== ''): ?>
            <span class="bk-trend-pill <?= esc($trendClass) ?>">
                <i class="bi <?= esc($trendIcon) ?>"></i>
                <?= esc($trend) ?>
            </span>
        <?php endif; ?>
        <?php if ($meta !== ''): ?>
            <span class="bk-stat-meta"><?= esc($meta) ?></span>
        <?php endif; ?>
    </div>
</div>

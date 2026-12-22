<?php
/**
 * Reusable Status Badge Partial
 *
 * Parameter:
 * - $status (string) : 'Antre' | 'Dikerjakan' | 'Selesai'
 */
$rawStatus = trim((string) ($status ?? 'Antre'));
$key       = strtolower($rawStatus);

[$badgeClass, $label] = match ($key) {
    'dikerjakan', 'proses', 'in_progress' => ['bk-status-dikerjakan', 'Dikerjakan'],
    'selesai', 'done', 'completed'        => ['bk-status-selesai', 'Selesai'],
    default                               => ['bk-status-antre', 'Antre'],
};
?>
<span class="bk-status-badge <?= esc($badgeClass) ?>">
    <span class="bk-status-dot" aria-hidden="true"></span>
    <span><?= esc($label) ?></span>
</span>

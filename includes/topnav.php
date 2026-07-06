<?php
$active_nav  = $active_nav ?? '';
$user_name   = $_SESSION['name'] ?? 'User';
$user_id     = (int)($_SESSION['user_id'] ?? 0);
$notif_count = 0;
if ($user_id) {
    $r = queryOne("SELECT COUNT(*) AS c FROM notifications WHERE user_id=? AND is_read=0", [$user_id]);
    $notif_count = (int)($r['c'] ?? 0);
}
$initial = strtoupper(substr($user_name,0,1) ?: 'U');
$base    = APP_URL;
$links   = [
    'dashboard' => [$base.'/dashboard.php',          'Dashboard'],
    'income'    => [$base.'/income/index.php',        'Income'],
    'expenses'  => [$base.'/expenses/list.php',       'Expenses'],
    'recurring' => [$base.'/recurring/index.php',     'Recurring'],
    'savings'   => [$base.'/savings/index.php',       'Goals'],
    'budget'    => [$base.'/budget/set.php',          'Budget'],
    'reports'   => [$base.'/reports/monthly.php',     'Reports'],
];
?>
<nav class="topnav">
    <a href="<?= $base ?>/" class="brand"><div class="mark">F</div> FinSet</a>
    <div class="links">
        <?php foreach ($links as $key => [$href, $label]): ?>
            <a href="<?= $href ?>" <?= $active_nav===$key ? 'class="active"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
    </div>
    <div class="topnav-right">
        <a href="<?= $base ?>/notifications/index.php" class="icon-pill" title="Notifications">
            <i class="fa-solid fa-bell"></i>
            <?php if ($notif_count>0): ?><span class="dot"><?= $notif_count ?></span><?php endif; ?>
        </a>
        <a href="<?= $base ?>/profile.php" class="avatar-pill"><?= e($initial) ?></a>
    </div>
</nav>

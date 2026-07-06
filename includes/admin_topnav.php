<?php
$active_nav = $active_nav ?? '';
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$initial    = strtoupper(substr($admin_name,0,1) ?: 'A');
$links = [
    'dashboard'  => ['dashboard.php',  'Dashboard'],
    'users'      => ['users.php',      'Users'],
    'categories' => ['categories.php', 'Categories'],
    'messages'   => ['messages.php',   'Messages'],
    'logs'       => ['logs.php',       'Audit Logs'],
];
?>
<nav class="topnav">
    <div class="brand">
        <div class="mark">F</div> FinSet
        <span style="font-size:11px;font-weight:700;background:var(--rust-soft);color:var(--rust);padding:2px 9px;border-radius:20px;margin-left:6px;">ADMIN</span>
    </div>
    <div class="links">
        <?php foreach ($links as $key=>[$href,$label]): ?>
            <a href="<?= $href ?>" <?= $active_nav===$key?'class="active"':'' ?>><?= $label ?></a>
        <?php endforeach; ?>
    </div>
    <div class="topnav-right">
        <span style="font-size:13px;color:var(--ink-soft);"><?= e($admin_name) ?></span>
        <div class="avatar-pill" style="background:var(--rust);"><?= e($initial) ?></div>
        <a href="logout.php" class="btn btn-line btn-sm">Logout</a>
    </div>
</nav>

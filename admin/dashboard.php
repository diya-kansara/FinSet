<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_admin();
$tu=(int)(queryOne("SELECT COUNT(*) AS c FROM users")['c']??0);
$au=(int)(queryOne("SELECT COUNT(*) AS c FROM users WHERE status='active'")['c']??0);
$tc=(int)(queryOne("SELECT COUNT(*) AS c FROM categories WHERE user_id IS NULL")['c']??0);
$pm=(int)(queryOne("SELECT COUNT(*) AS c FROM messages WHERE status='pending'")['c']??0);
$nu=(int)(queryOne("SELECT COUNT(*) AS c FROM users WHERE created_at>=DATE_SUB(NOW(),INTERVAL 30 DAY)")['c']??0);
$ti=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income")['t']??0);
$te=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses")['t']??0);
$logs=query("SELECT al.*,a.name FROM admin_logs al JOIN admins a ON al.admin_id=a.id ORDER BY al.created_at DESC LIMIT 10");
$page_title='Admin Dashboard'; $active_nav='dashboard';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/admin_topnav.php"; ?>
<div class="content">
  <div style="margin-bottom:24px;"><div class="eyebrow">Admin Overview</div><h1 style="margin:6px 0 0;font-size:28px;">Dashboard</h1></div>
  <?php include "../includes/flash.php"; ?>
  <div class="bento" style="margin-bottom:18px;">
    <div class="tile tile-dark span-3"><div class="eyebrow">Total Users</div><div class="big-number" style="color:#fff;"><?=$tu?></div><div class="delta up" style="color:#9FD8A3;"><i class="fa-solid fa-arrow-up"></i> <?=$nu?> new this month</div></div>
    <div class="tile span-3"><div class="pill-icon tint-moss"><i class="fa-solid fa-user-check"></i></div><div class="eyebrow">Active Users</div><div class="big-number"><?=$au?></div></div>
    <div class="tile span-3"><div class="pill-icon tint-gold"><i class="fa-solid fa-layer-group"></i></div><div class="eyebrow">Categories</div><div class="big-number"><?=$tc?></div></div>
    <div class="tile span-3" style="<?=$pm>0?'border-color:var(--rust);':''?>"><div class="pill-icon tint-rust"><i class="fa-solid fa-envelope"></i></div><div class="eyebrow">Pending Messages</div><div class="big-number"><?=$pm?></div><?php if($pm>0): ?><a href="messages.php" class="btn btn-rust btn-sm" style="margin-top:8px;">Reply Now</a><?php endif; ?></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;">
    <div class="tile">
      <div class="eyebrow" style="margin-bottom:14px;">Platform Financials</div>
      <div class="row-item"><span style="color:var(--ink-soft);">Total Income Tracked</span><span style="font-weight:700;color:var(--moss);">₹<?=number_format($ti,2)?></span></div>
      <div class="row-item"><span style="color:var(--ink-soft);">Total Expenses Tracked</span><span style="font-weight:700;color:var(--red);">₹<?=number_format($te,2)?></span></div>
    </div>
    <div class="tile">
      <div class="eyebrow" style="margin-bottom:14px;">Quick Actions</div>
      <div style="display:flex;flex-direction:column;gap:10px;">
        <a href="users.php" class="btn btn-line" style="justify-content:flex-start;"><i class="fa-solid fa-users"></i> Manage Users</a>
        <a href="messages.php" class="btn btn-line" style="justify-content:flex-start;"><i class="fa-solid fa-envelope"></i> Reply Messages</a>
        <a href="categories.php" class="btn btn-line" style="justify-content:flex-start;"><i class="fa-solid fa-layer-group"></i> Manage Categories</a>
      </div>
    </div>
  </div>
  <div class="tile">
    <h3 style="margin:0 0 14px;font-size:17px;">Recent Audit Log</h3>
    <?php if($logs): ?>
    <table class="table">
      <thead><tr><th>Admin</th><th>Action</th><th>Time</th></tr></thead>
      <tbody><?php foreach($logs as $l): ?><tr><td><strong><?=e($l['name'])?></strong></td><td><?=e($l['action'])?></td><td style="color:var(--ink-soft);white-space:nowrap;"><?=date('d M Y, H:i',strtotime($l['created_at']))?></td></tr><?php endforeach; ?></tbody>
    </table>
    <?php else: ?><div class="empty-state"><i class="fa-solid fa-file-lines"></i><p>No activity yet.</p></div><?php endif; ?>
  </div>
</div></body></html>

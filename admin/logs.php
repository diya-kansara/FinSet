<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_admin();
$logs = query("SELECT al.*, a.name FROM admin_logs al JOIN admins a ON al.admin_id=a.id ORDER BY al.created_at DESC");
$page_title = 'Audit Logs'; $active_nav = 'logs';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/admin_topnav.php"; ?>
<div class="content">
  <div style="margin-bottom:22px;"><div class="eyebrow">Admin</div><h1 style="margin:6px 0 0;font-size:28px;">Audit Logs</h1></div>
  <div class="tile">
    <?php if ($logs): ?>
    <div style="overflow-x:auto;">
    <table class="table">
      <thead><tr><th>#</th><th>Admin</th><th>Action</th><th>Time</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
          <td style="color:var(--ink-soft);"><?= $log['id'] ?></td>
          <td><strong><?= e($log['name']) ?></strong></td>
          <td><?= e($log['action']) ?></td>
          <td style="color:var(--ink-soft);white-space:nowrap;"><?= date('d M Y, H:i', strtotime($log['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-file-lines"></i><h4>No logs yet</h4></div>
    <?php endif; ?>
  </div>
</div></body></html>

<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_reply'])) {
    csrf_verify();
    $mid = (int)$_POST['message_id']; $reply = trim($_POST['reply'] ?? '');
    if ($reply) {
        execute("UPDATE messages SET admin_reply=?, status='replied', replied_at=NOW() WHERE id=?", [$reply, $mid]);
        $msg = queryOne("SELECT user_id FROM messages WHERE id=?", [$mid]);
        if ($msg) insertGetId("INSERT INTO notifications (user_id, message, type) VALUES (?, 'Admin replied to your support message.', 'admin')", [$msg['user_id']]);
        log_admin_action($_SESSION['admin_id'], "Replied to message #$mid");
        flash_set('success', 'Reply sent.');
    }
    header("Location:messages.php"); exit();
}

$filter = $_GET['filter'] ?? 'all';
$where  = $filter === 'pending' ? "AND m.status='pending'" : ($filter === 'replied' ? "AND m.status='replied'" : '');
$messages = query("SELECT m.*, u.name, u.email FROM messages m JOIN users u ON m.user_id=u.id WHERE 1=1 $where ORDER BY m.created_at DESC");
$pending  = (int)(queryOne("SELECT COUNT(*) AS c FROM messages WHERE status='pending'")['c'] ?? 0);

$page_title = 'Messages'; $active_nav = 'messages';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/admin_topnav.php"; ?>
<div class="content">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
    <div><div class="eyebrow">Admin</div><h1 style="margin:6px 0 0;font-size:28px;">User Messages <?php if($pending>0): ?><span class="badge badge-rust" style="font-size:13px;vertical-align:middle;"><?= $pending ?> pending</span><?php endif; ?></h1></div>
    <div style="display:flex;gap:8px;">
      <a href="?filter=all"     class="btn btn-sm <?= $filter==='all'     ? 'btn-ink' : 'btn-line' ?>">All</a>
      <a href="?filter=pending" class="btn btn-sm <?= $filter==='pending' ? 'btn-ink' : 'btn-line' ?>">Pending</a>
      <a href="?filter=replied" class="btn btn-sm <?= $filter==='replied' ? 'btn-ink' : 'btn-line' ?>">Replied</a>
    </div>
  </div>
  <?php include "../includes/flash.php"; ?>

  <?php if ($messages): foreach ($messages as $msg): ?>
  <div class="tile" style="margin-bottom:14px;">
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
      <div><strong><?= e($msg['name']) ?></strong> <span style="color:var(--ink-soft);font-size:13px;"><?= e($msg['email']) ?></span></div>
      <div style="display:flex;align-items:center;gap:10px;">
        <span class="badge <?= $msg['status']==='replied' ? 'badge-moss' : 'badge-gold' ?>"><?= ucfirst($msg['status']) ?></span>
        <span style="font-size:12px;color:var(--ink-soft);"><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></span>
      </div>
    </div>
    <div style="font-weight:600;margin-bottom:6px;"><?= e($msg['subject']) ?></div>
    <p style="color:var(--ink-soft);font-size:14px;margin:0 0 12px;"><?= e($msg['message']) ?></p>
    <?php if (!empty($msg['admin_reply'])): ?>
    <div style="background:var(--moss-soft);border-left:3px solid var(--moss);border-radius:0 10px 10px 0;padding:12px;margin-bottom:12px;">
      <div style="font-size:11px;font-weight:700;color:var(--moss);text-transform:uppercase;margin-bottom:4px;">Your Previous Reply</div>
      <p style="margin:0;font-size:13px;"><?= e($msg['admin_reply']) ?></p>
    </div>
    <?php endif; ?>
    <form method="POST" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
      <?= csrf_field() ?>
      <input type="hidden" name="message_id" value="<?= $msg['id'] ?>">
      <textarea name="reply" rows="2" placeholder="<?= $msg['status']==='replied' ? 'Send follow-up…' : 'Write reply…' ?>" style="flex:1;min-width:200px;resize:vertical;" required></textarea>
      <button type="submit" name="send_reply" class="btn btn-rust btn-sm"><i class="fa-solid fa-paper-plane"></i> Send</button>
    </form>
  </div>
  <?php endforeach; else: ?>
  <div class="tile"><div class="empty-state"><i class="fa-solid fa-envelope-open-text"></i><h4>No messages</h4></div></div>
  <?php endif; ?>
</div></body></html>

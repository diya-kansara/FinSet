<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$rows=query("SELECT * FROM messages WHERE user_id=? ORDER BY created_at DESC",[$uid]);
$page_title='My Messages'; $active_nav='messages';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content" style="max-width:720px;">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px;">
    <div><div class="eyebrow">Support</div><h1 style="margin:6px 0 0;font-size:28px;">My Messages</h1></div>
    <a href="contact.php" class="btn btn-ink"><i class="fa-solid fa-plus"></i> New Message</a>
  </div>
  <?php include "../includes/flash.php"; ?>
  <?php if($rows): foreach($rows as $m): ?>
  <div class="tile" style="margin-bottom:14px;">
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
      <h3 style="margin:0;font-size:16px;"><?=e($m['subject'])?></h3>
      <span class="badge <?=$m['status']==='replied'?'badge-moss':'badge-gold'?>"><?=$m['status']==='replied'?'<i class="fa-solid fa-check"></i> Replied':'<i class="fa-solid fa-clock"></i> Pending'?></span>
    </div>
    <p style="color:var(--ink-soft);font-size:14px;margin:0 0 8px;"><?=e($m['message'])?></p>
    <div style="font-size:12px;color:var(--ink-soft);"><?=date('d M Y, H:i',strtotime($m['created_at']))?></div>
    <?php if(!empty($m['admin_reply'])): ?>
    <div style="margin-top:14px;background:var(--cream);border-left:3px solid var(--rust);border-radius:0 12px 12px 0;padding:14px;">
      <div style="font-size:12px;font-weight:700;color:var(--rust);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px;"><i class="fa-solid fa-user-shield"></i> Admin Reply · <?=date('d M Y',strtotime($m['replied_at']))?></div>
      <p style="margin:0;font-size:14px;"><?=e($m['admin_reply'])?></p>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach; else: ?>
  <div class="tile"><div class="empty-state"><i class="fa-solid fa-envelope-open-text"></i><h4>No messages yet</h4><p>Contact admin with any questions.</p><a href="contact.php" class="btn btn-rust">Contact Admin</a></div></div>
  <?php endif; ?>
</div></body></html>

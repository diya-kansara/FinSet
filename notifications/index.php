<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
if(isset($_GET['read_all'])){execute("UPDATE notifications SET is_read=1 WHERE user_id=?",[$uid]);flash_set('success','All marked read.');header("Location:index.php");exit();}
if(isset($_GET['read'])){execute("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?",[(int)$_GET['read'],$uid]);header("Location:index.php");exit();}
$rows=query("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC",[$uid]);
$unread=count(array_filter($rows,fn($n)=>!$n['is_read']));
$page_title='Notifications'; $active_nav='';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content" style="max-width:720px;">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
    <div><div class="eyebrow">Inbox</div><h1 style="margin:6px 0 0;font-size:28px;">Notifications <?php if($unread>0): ?><span class="badge badge-rust" style="font-size:13px;vertical-align:middle;"><?=$unread?> new</span><?php endif; ?></h1></div>
    <?php if($unread>0): ?><a href="?read_all=1" class="btn btn-line btn-sm"><i class="fa-solid fa-check-double"></i> Mark all read</a><?php endif; ?>
  </div>
  <?php include "../includes/flash.php"; ?>
  <div class="tile">
    <?php if($rows): foreach($rows as $n):
      $icons=['budget'=>'fa-wallet','goal'=>'fa-bullseye','admin'=>'fa-user-shield'];
      $icon=$icons[$n['type']??'']??'fa-bell'; $unr=!$n['is_read'];
    ?>
    <div style="display:flex;align-items:center;justify-content:space-between;padding:15px 0;border-bottom:1px solid var(--line);<?=$unr?'':'opacity:.6;'?>">
      <div style="display:flex;align-items:center;gap:14px;">
        <div class="row-icon <?=$unr?'tint-rust':'tint-gold'?>"><i class="fa-solid <?=$icon?>"></i></div>
        <div>
          <div style="font-weight:<?=$unr?'600':'500'?>;font-size:14px;"><?=e($n['message'])?></div>
          <div style="font-size:12px;color:var(--ink-soft);margin-top:3px;"><?=date('d M Y, H:i',strtotime($n['created_at']))?></div>
        </div>
      </div>
      <?php if($unr): ?><a href="?read=<?=$n['id']?>" class="btn btn-line btn-sm" style="white-space:nowrap;"><i class="fa-solid fa-check"></i> Mark read</a>
      <?php else: ?><span class="badge badge-neutral"><i class="fa-solid fa-check"></i> Read</span><?php endif; ?>
    </div>
    <?php endforeach; else: ?>
    <div class="empty-state"><i class="fa-regular fa-bell-slash"></i><h4>All caught up</h4><p>No notifications yet.</p></div>
    <?php endif; ?>
  </div>
</div></body></html>

<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_admin();
if(isset($_GET['toggle'])){$id=(int)$_GET['toggle'];$r=queryOne("SELECT status FROM users WHERE id=?",[$id]);if($r){$ns=$r['status']==='active'?'blocked':'active';execute("UPDATE users SET status=? WHERE id=?",[$ns,$id]);log_admin_action($_SESSION['admin_id'],"Set user #$id to $ns");flash_set('success',"User $ns.");}header("Location:users.php");exit();}
if(isset($_GET['delete'])){$id=(int)$_GET['delete'];execute("DELETE FROM users WHERE id=?",[$id]);log_admin_action($_SESSION['admin_id'],"Deleted user #$id");flash_set('success','User deleted.');header("Location:users.php");exit();}
$search=trim($_GET['search']??'');
$users=query("SELECT id,name,email,mobile,status,created_at FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC",["%$search%","%$search%"]);
$page_title='Users'; $active_nav='users';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/admin_topnav.php"; ?>
<div class="content">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
    <div><div class="eyebrow">Admin</div><h1 style="margin:6px 0 0;font-size:28px;">Users</h1></div>
    <span class="badge badge-neutral"><?=count($users)?> total</span>
  </div>
  <?php include "../includes/flash.php"; ?>
  <div class="tile" style="margin-bottom:14px;">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
      <input type="text" name="search" placeholder="Search by name or email…" value="<?=e($search)?>" style="max-width:340px;">
      <button type="submit" class="btn btn-rust btn-sm">Search</button>
      <?php if($search): ?><a href="users.php" class="btn btn-line btn-sm">Clear</a><?php endif; ?>
    </form>
  </div>
  <div class="tile"><div style="overflow-x:auto;">
    <table class="table">
      <thead><tr><th>Name</th><th>Email</th><th>Mobile</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if($users): foreach($users as $u): ?>
        <tr>
          <td><strong><?=e($u['name'])?></strong></td>
          <td style="color:var(--ink-soft);"><?=e($u['email'])?></td>
          <td style="color:var(--ink-soft);"><?=e($u['mobile']??'—')?></td>
          <td><span class="badge <?=$u['status']==='active'?'badge-moss':'badge-red'?>"><?=ucfirst($u['status'])?></span></td>
          <td style="color:var(--ink-soft);"><?=date('d M Y',strtotime($u['created_at']))?></td>
          <td style="white-space:nowrap;"><a href="?toggle=<?=$u['id']?>" class="btn btn-line btn-sm"><?=$u['status']==='active'?'Block':'Unblock'?></a> <a href="?delete=<?=$u['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user and all their data?')">Delete</a></td>
        </tr>
        <?php endforeach; else: ?><tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-users"></i><p>No users found.</p></div></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div></div>
</div></body></html>

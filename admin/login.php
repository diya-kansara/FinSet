<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
if(!empty($_SESSION['admin_id'])){header("Location:dashboard.php");exit();}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    $admin=queryOne("SELECT * FROM admins WHERE email=? LIMIT 1",[$email]);
    if($admin&&password_verify($password,$admin['password'])){
        session_regenerate_id(true);
        $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['name'];
        log_admin_action($admin['id'],"Admin logged in");
        header("Location:dashboard.php"); exit();
    } else $error="Invalid email or password.";
}
$css=asset('assets/css/style.css');
$font="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap";
$fa="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css";
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — FinSet</title>
<link rel="stylesheet" href="<?=$font?>"><link rel="stylesheet" href="<?=$fa?>"><link rel="stylesheet" href="<?=$css?>">
</head><body>
<div class="auth-wrap"><div class="auth-box" style="max-width:480px;">
  <div class="auth-right" style="border-radius:28px;">
    <div style="text-align:center;margin-bottom:24px;">
      <div style="width:48px;height:48px;border-radius:14px;background:var(--rust);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:22px;font-weight:600;margin:0 auto 12px;">F</div>
      <h3 style="font-family:'Fraunces',serif;font-size:22px;margin:0;">Admin Login</h3>
      <p style="font-size:13px;color:var(--ink-soft);margin:6px 0 0;">FinSet Administration Panel</p>
    </div>
    <?php if($error): ?><div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?=e($error)?></div><?php endif; ?>
    <form method="POST">
      <?=csrf_field()?>
      <div class="field"><label>Email Address</label><input type="email" name="email" placeholder="admin@example.com" required></div>
      <div class="field"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
      <button type="submit" class="btn btn-rust" style="width:100%;justify-content:center;margin-top:6px;padding:13px;"><i class="fa-solid fa-right-to-bracket"></i> Sign In to Admin</button>
    </form>
    <p style="text-align:center;font-size:12.5px;color:var(--ink-soft);margin-top:16px;">Admin access only. <a href="../login.php" style="color:var(--rust);font-weight:600;">Back to user login →</a></p>
  </div>
</div></div>
</body></html>

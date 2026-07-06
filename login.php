<?php
require_once "config/database.php";
require_once "includes/auth.php";
if (!empty($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $email    = trim($_POST['email']??'');
    $password = $_POST['password']??'';
    $user     = queryOne("SELECT * FROM users WHERE email=? LIMIT 1",[$email]);
    if ($user && $user['status']==='blocked') { $error = "Your account has been blocked. Contact support."; }
    elseif ($user && password_verify($password,$user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']=$user['id']; $_SESSION['name']=$user['name'];
        header("Location: dashboard.php"); exit();
    } else { $error="Invalid email or password."; }
}
$css  = "assets/css/style.css";
$font = "https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap";
$fa   = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css";
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — FinSet</title>
<link rel="stylesheet" href="<?=$font?>"><link rel="stylesheet" href="<?=$fa?>"><link rel="stylesheet" href="<?=$css?>">
</head><body>
<div class="auth-wrap"><div class="auth-box">
  <div class="auth-left">
    <div>
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:50px;"><div class="mark" style="width:32px;height:32px;border-radius:9px;background:var(--rust);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:15px;">F</div><span style="font-weight:700;font-size:18px;color:#fff;">FinSet</span></div>
      <h1 style="font-family:'Fraunces',serif;font-size:36px;font-weight:600;color:#fff;line-height:1.2;margin-bottom:14px;">Money,<br>made <span style="color:#E8A87C;">legible.</span></h1>
      <p style="color:#A8A29A;font-size:15px;line-height:1.6;">A calmer way to track income, spending, and savings — without the spreadsheet anxiety.</p>
    </div>
    <p style="font-size:12px;color:#6B6660;">© <?=date('Y')?> FinSet</p>
  </div>
  <div class="auth-right">
    <h3 style="font-family:'Fraunces',serif;font-size:24px;margin:0 0 24px;">Welcome back</h3>
    <?php if($error): ?><div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?=e($error)?></div><?php endif; ?>
    <form method="POST">
      <?=csrf_field()?>
      <div class="field"><label>Email</label><input type="email" name="email" placeholder="you@example.com" required></div>
      <div class="field"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
      <button type="submit" class="btn btn-rust" style="width:100%;justify-content:center;margin-top:6px;padding:13px;">Sign in</button>
    </form>
    <p style="text-align:center;font-size:13.5px;color:var(--ink-soft);margin-top:20px;">New here? <a href="register.php" style="color:var(--rust);font-weight:700;">Create an account</a></p>
  </div>
</div></div>
</body></html>

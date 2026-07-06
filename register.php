<?php
require_once "config/database.php";
require_once "includes/auth.php";
if (!empty($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
$errors=[]; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $name=$_POST['name']??''; $birthdate=$_POST['birthdate']??''; $email=trim($_POST['email']??'');
    $mobile=trim($_POST['mobile']??''); $password=$_POST['password']??'';
    if (!$name) $errors[]="Name is required.";
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]="Valid email required.";
    if (!preg_match('/^[0-9]{10}$/',$mobile)) $errors[]="Mobile must be exactly 10 digits.";
    if (strlen($password)<8) $errors[]="Password must be at least 8 characters.";
    if ($birthdate) { $age=(new DateTime())->diff(new DateTime($birthdate))->y; if($age<18) $errors[]="You must be at least 18 years old."; }
    else $errors[]="Birthdate is required.";
    if (!$errors && queryOne("SELECT id FROM users WHERE email=?",[$email])) $errors[]="Email already registered.";
    if (!$errors) {
        insertGetId("INSERT INTO users (name,birthdate,email,mobile,password) VALUES (?,?,?,?,?)",[$name,$birthdate,$email,$mobile,password_hash($password,PASSWORD_DEFAULT)]);
        $success="Account created! You can now log in.";
    }
}
$css="assets/css/style.css";
$font="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap";
$fa="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css";
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register — FinSet</title>
<link rel="stylesheet" href="<?=$font?>"><link rel="stylesheet" href="<?=$fa?>"><link rel="stylesheet" href="<?=$css?>">
</head><body>
<div class="auth-wrap"><div class="auth-box">
  <div class="auth-left">
    <div>
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:50px;"><div class="mark" style="width:32px;height:32px;border-radius:9px;background:var(--rust);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:15px;">F</div><span style="font-weight:700;font-size:18px;color:#fff;">FinSet</span></div>
      <h1 style="font-family:'Fraunces',serif;font-size:36px;font-weight:600;color:#fff;line-height:1.2;margin-bottom:14px;">Take control<br>of your <span style="color:#E8A87C;">money.</span></h1>
      <p style="color:#A8A29A;font-size:15px;line-height:1.6;">Smart tracking for income, expenses, budgets and goals — all in one clean dashboard.</p>
    </div>
    <p style="font-size:12px;color:#6B6660;">© <?=date('Y')?> FinSet</p>
  </div>
  <div class="auth-right">
    <h3 style="font-family:'Fraunces',serif;font-size:24px;margin:0 0 20px;">Create Account</h3>
    <?php foreach($errors as $err): ?><div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?=e($err)?></div><?php endforeach; ?>
    <?php if($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?=e($success)?> <a href="login.php" style="color:var(--moss);font-weight:700;">Login →</a></div><?php endif; ?>
    <form method="POST">
      <?=csrf_field()?>
      <div class="field"><label>Full Name</label><input type="text" name="name" value="<?=e($_POST['name']??'')?>" required></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="field"><label>Birthdate</label><input type="date" name="birthdate" value="<?=e($_POST['birthdate']??'')?>"></div>
        <div class="field"><label>Mobile (10 digits)</label><input type="text" name="mobile" maxlength="10" value="<?=e($_POST['mobile']??'')?>"></div>
      </div>
      <div class="field"><label>Email</label><input type="email" name="email" value="<?=e($_POST['email']??'')?>" required></div>
      <div class="field"><label>Password</label><input type="password" name="password" placeholder="At least 8 characters" required></div>
      <button type="submit" class="btn btn-rust" style="width:100%;justify-content:center;margin-top:6px;padding:13px;">Create Account</button>
    </form>
    <p style="text-align:center;font-size:13.5px;color:var(--ink-soft);margin-top:20px;">Have an account? <a href="login.php" style="color:var(--rust);font-weight:700;">Sign in</a></p>
  </div>
</div></div>
</body></html>

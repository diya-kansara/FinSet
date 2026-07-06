<?php
require_once "config/database.php";
require_once "includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$user=queryOne("SELECT * FROM users WHERE id=?",[$uid]);

if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    if(isset($_POST['update_profile'])){
        $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
        if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)) flash_set('danger','Valid name and email required.');
        elseif(queryOne("SELECT id FROM users WHERE email=? AND id!=?",[$email,$uid])) flash_set('danger','Email already in use.');
        else{execute("UPDATE users SET name=?,email=? WHERE id=?",[$name,$email,$uid]);$_SESSION['name']=$name;flash_set('success','Profile updated.');}
    }
    if(isset($_POST['change_password'])){
        $cur=$_POST['current_password']??''; $new=$_POST['new_password']??''; $con=$_POST['confirm_password']??'';
        if(!password_verify($cur,$user['password'])) flash_set('danger','Current password is wrong.');
        elseif(strlen($new)<8) flash_set('danger','New password must be at least 8 characters.');
        elseif($new!==$con) flash_set('danger','Passwords do not match.');
        else{execute("UPDATE users SET password=? WHERE id=?",[password_hash($new,PASSWORD_DEFAULT),$uid]);flash_set('success','Password changed.');}
    }
    header("Location:profile.php"); exit();
}
$user=queryOne("SELECT * FROM users WHERE id=?",[$uid]);
$init=strtoupper(substr($user['name'],0,1)?:'U');
$exp_c=(int)(queryOne("SELECT COUNT(*) AS c FROM expenses WHERE user_id=?",[$uid])['c']??0);
$inc_t=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income WHERE user_id=?",[$uid])['t']??0);
$days=max(1,(int)round((time()-strtotime($user['created_at']))/86400));

$page_title='Profile'; $active_nav='profile';
include "includes/head.php"; ?>
</head><body>
<?php include "includes/topnav.php"; ?>
<div class="content" style="max-width:720px;">
  <div style="margin-bottom:22px;"><div class="eyebrow">Account</div><h1 style="margin:6px 0 0;font-size:28px;">Profile</h1></div>
  <?php include "includes/flash.php"; ?>

  <div class="tile tile-dark" style="margin-bottom:18px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
    <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,var(--rust),#e8a87c);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:28px;font-weight:600;flex-shrink:0;"><?=e($init)?></div>
    <div><h2 style="margin:0 0 4px;color:#fff;font-size:20px;"><?=e($user['name'])?></h2><div style="color:#A8A29A;font-size:14px;"><?=e($user['email'])?></div></div>
    <div style="margin-left:auto;display:flex;gap:24px;flex-wrap:wrap;">
      <div style="text-align:center;"><div style="font-family:'Fraunces',serif;font-size:22px;color:#fff;"><?=$exp_c?></div><div style="font-size:12px;color:#A8A29A;">Expenses</div></div>
      <div style="text-align:center;"><div style="font-family:'Fraunces',serif;font-size:22px;color:#9FD8A3;">₹<?=number_format($inc_t/1000,1)?>k</div><div style="font-size:12px;color:#A8A29A;">Income</div></div>
      <div style="text-align:center;"><div style="font-family:'Fraunces',serif;font-size:22px;color:#fff;"><?=$days?></div><div style="font-size:12px;color:#A8A29A;">Days Active</div></div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;flex-wrap:wrap;">
    <div class="tile">
      <h3 style="margin:0 0 18px;font-size:17px;">Update Profile</h3>
      <form method="POST">
        <?=csrf_field()?>
        <div class="field"><label>Full Name</label><input type="text" name="name" value="<?=e($user['name'])?>" required></div>
        <div class="field"><label>Email Address</label><input type="email" name="email" value="<?=e($user['email'])?>" required></div>
        <button type="submit" name="update_profile" class="btn btn-rust">Save Changes</button>
      </form>
    </div>
    <div class="tile">
      <h3 style="margin:0 0 18px;font-size:17px;">Change Password</h3>
      <form method="POST">
        <?=csrf_field()?>
        <div class="field"><label>Current Password</label><input type="password" name="current_password" required></div>
        <div class="field"><label>New Password</label><input type="password" name="new_password" placeholder="Min 8 chars" required></div>
        <div class="field"><label>Confirm Password</label><input type="password" name="confirm_password" required></div>
        <button type="submit" name="change_password" class="btn btn-ink">Change Password</button>
      </form>
    </div>
  </div>
</div></body></html>

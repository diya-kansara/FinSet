<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    $sub=trim($_POST['subject']??''); $msg=trim($_POST['message']??'');
    if($sub&&$msg){insertGetId("INSERT INTO messages (user_id,subject,message) VALUES (?,?,?)",[$uid,$sub,$msg]);flash_set('success','Message sent! We\'ll notify you when admin replies.');header("Location:contact.php");exit();}
    else flash_set('danger','Please fill all fields.');
}
$page_title='Contact Admin'; $active_nav='contact';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content" style="max-width:580px;">
  <div style="margin-bottom:22px;"><div class="eyebrow">Support</div><h1 style="margin:6px 0 0;font-size:28px;">Contact Admin</h1></div>
  <?php include "../includes/flash.php"; ?>
  <div class="tile">
    <p style="color:var(--ink-soft);margin:0 0 18px;">Got a question or an issue? Send us a message.</p>
    <form method="POST">
      <?=csrf_field()?>
      <div class="field"><label>Subject</label><input type="text" name="subject" placeholder="e.g. Issue with recurring transactions" required></div>
      <div class="field"><label>Message</label><textarea name="message" rows="5" placeholder="Describe your issue…" required></textarea></div>
      <div style="display:flex;gap:10px;margin-top:4px;">
        <button type="submit" class="btn btn-rust"><i class="fa-solid fa-paper-plane"></i> Send</button>
        <a href="messages.php" class="btn btn-line">My Messages</a>
      </div>
    </form>
  </div>
</div></body></html>

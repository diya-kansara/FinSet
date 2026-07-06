<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$cats=query("SELECT * FROM categories WHERE user_id IS NULL OR user_id=? ORDER BY category_name",[$uid]);
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    $cid=(int)$_POST['category_id']; $amt=(float)$_POST['amount']; $date=$_POST['date']??''; $desc=trim($_POST['description']??'');
    if($amt>0&&$date){
        insertGetId("INSERT INTO expenses (user_id,category_id,amount,expense_date,description) VALUES (?,?,?,?,?)",[$uid,$cid,$amt,$date,$desc]);
        flash_set('success','Expense added.');
        $redir=$_POST['redirect']??''; header("Location:".($redir?$redir:'list.php')); exit();
    } else { flash_set('danger','Amount and date are required.'); }
}
$page_title='Add Expense'; $active_nav='expenses';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content" style="max-width:580px;">
  <a href="list.php" class="btn btn-line btn-sm" style="margin-bottom:20px;"><i class="fa-solid fa-arrow-left"></i> Back</a>
  <?php include "../includes/flash.php"; ?>
  <div class="tile">
    <h2 style="margin:0 0 22px;font-size:22px;">Add Expense</h2>
    <form method="POST">
      <?=csrf_field()?>
      <div class="field"><label>Category</label>
        <select name="category_id" required><option value="">Select category</option>
          <?php foreach($cats as $c): ?><option value="<?=$c['id']?>"><?=e($c['category_name'])?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Amount (₹)</label><input type="number" name="amount" step="0.01" min="0.01" required placeholder="0.00"></div>
      <div class="field"><label>Date</label><input type="date" name="date" value="<?=date('Y-m-d')?>" required></div>
      <div class="field"><label>Description</label><input type="text" name="description" placeholder="Optional note"></div>
      <div style="display:flex;gap:10px;margin-top:6px;">
        <button type="submit" class="btn btn-rust">Save Expense</button>
        <a href="list.php" class="btn btn-line">Cancel</a>
      </div>
    </form>
  </div>
</div></body></html>

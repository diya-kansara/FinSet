<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$id=(int)($_GET['id']??0);
$exp=queryOne("SELECT * FROM expenses WHERE id=? AND user_id=?",[$id,$uid]);
if(!$exp){flash_set('danger','Not found.');header("Location:list.php");exit();}
$cats=query("SELECT * FROM categories WHERE user_id IS NULL OR user_id=? ORDER BY category_name",[$uid]);
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    $cid=(int)$_POST['category_id']; $amt=(float)$_POST['amount']; $date=$_POST['date']??''; $desc=trim($_POST['description']??'');
    execute("UPDATE expenses SET category_id=?,amount=?,expense_date=?,description=? WHERE id=? AND user_id=?",[$cid,$amt,$date,$desc,$id,$uid]);
    flash_set('success','Expense updated.');header("Location:list.php");exit();
}
$page_title='Edit Expense'; $active_nav='expenses';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content" style="max-width:580px;">
  <a href="list.php" class="btn btn-line btn-sm" style="margin-bottom:20px;"><i class="fa-solid fa-arrow-left"></i> Back</a>
  <?php include "../includes/flash.php"; ?>
  <div class="tile">
    <h2 style="margin:0 0 22px;font-size:22px;">Edit Expense</h2>
    <form method="POST">
      <?=csrf_field()?>
      <div class="field"><label>Category</label>
        <select name="category_id" required>
          <?php foreach($cats as $c): ?><option value="<?=$c['id']?>" <?=$c['id']==$exp['category_id']?'selected':''?>><?=e($c['category_name'])?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Amount (₹)</label><input type="number" name="amount" step="0.01" value="<?=$exp['amount']?>" required></div>
      <div class="field"><label>Date</label><input type="date" name="date" value="<?=$exp['expense_date']?>" required></div>
      <div class="field"><label>Description</label><input type="text" name="description" value="<?=e($exp['description'])?>"></div>
      <div style="display:flex;gap:10px;margin-top:6px;"><button type="submit" class="btn btn-rust">Update</button><a href="list.php" class="btn btn-line">Cancel</a></div>
    </form>
  </div>
</div></body></html>

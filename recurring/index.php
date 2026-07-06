<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];

// Auto-process due recurring
$due=query("SELECT * FROM recurring_transactions WHERE user_id=? AND status='active' AND next_run<=CURDATE()",[$uid]);
foreach($due as $r){
    $next=$r['next_run']; $today=date('Y-m-d');
    while($next<=$today){
        if($r['type']==='income') insertGetId("INSERT INTO income (user_id,amount,income_date,source) VALUES (?,?,?,?)",[$uid,$r['amount'],$next,$r['description']]);
        else insertGetId("INSERT INTO expenses (user_id,category_id,amount,expense_date,description) VALUES (?,?,?,?,?)",[$uid,$r['category_id'],$r['amount'],$next,$r['description']]);
        if(!empty($r['goal_id'])) execute("UPDATE savings_goals SET saved_amount=saved_amount+? WHERE id=?",[$r['amount'],$r['goal_id']]);
        $next=match($r['frequency']){'weekly'=>date('Y-m-d',strtotime('+1 week',strtotime($next))),'yearly'=>date('Y-m-d',strtotime('+1 year',strtotime($next))),default=>date('Y-m-d',strtotime('+1 month',strtotime($next)))};
    }
    execute("UPDATE recurring_transactions SET next_run=? WHERE id=?",[$next,$r['id']]);
}

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['add_rec'])){
    csrf_verify();
    $type=$_POST['type']; $amt=(float)$_POST['amount']; $cid=$_POST['category_id']??null;
    $desc=trim($_POST['description']); $freq=$_POST['frequency']; $nr=$_POST['next_run']; $gid=$_POST['goal_id']??null;
    insertGetId("INSERT INTO recurring_transactions (user_id,type,amount,category_id,description,frequency,next_run,goal_id) VALUES (?,?,?,?,?,?,?,?)",[$uid,$type,$amt,$cid?:null,$desc,$freq,$nr,$gid?:null]);
    flash_set('success','Recurring transaction added.'); header("Location:index.php"); exit();
}
if(isset($_GET['toggle'])){
    $row=queryOne("SELECT status FROM recurring_transactions WHERE id=? AND user_id=?",[(int)$_GET['toggle'],$uid]);
    if($row) execute("UPDATE recurring_transactions SET status=? WHERE id=? AND user_id=?",[$row['status']==='active'?'paused':'active',(int)$_GET['toggle'],$uid]);
    header("Location:index.php"); exit();
}
if(isset($_GET['delete'])){
    execute("DELETE FROM recurring_transactions WHERE id=? AND user_id=?",[(int)$_GET['delete'],$uid]);
    flash_set('success','Removed.'); header("Location:index.php"); exit();
}

$rows=query("SELECT r.*,c.category_name FROM recurring_transactions r LEFT JOIN categories c ON r.category_id=c.id WHERE r.user_id=? ORDER BY r.next_run ASC",[$uid]);
$cats=query("SELECT * FROM categories WHERE user_id IS NULL OR user_id=? ORDER BY category_name",[$uid]);
$goals=query("SELECT id,goal_name FROM savings_goals WHERE user_id=? AND status='active'",[$uid]);

$page_title='Recurring'; $active_nav='recurring';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
    <div><div class="eyebrow">Automation</div><h1 style="margin:6px 0 0;font-size:28px;">Recurring Transactions</h1></div>
    <button class="btn btn-ink" onclick="document.getElementById('addModal').classList.add('open')"><i class="fa-solid fa-plus"></i> Add Recurring</button>
  </div>
  <?php include "../includes/flash.php"; ?>

  <?php if($rows): ?>
  <div class="tile"><div style="overflow-x:auto;">
    <table class="table">
      <thead><tr><th>Type</th><th>Description</th><th>Amount</th><th>Frequency</th><th>Next Run</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($rows as $r):
          $days=max(0,(int)round((strtotime($r['next_run'])-time())/86400));
          $ii=$r['type']==='income';
        ?>
        <tr>
          <td><span class="badge <?=$ii?'badge-moss':'badge-rust'?>"><?=$ii?'Income':'Expense'?></span></td>
          <td><strong><?=e($r['description'])?></strong><?=$r['category_name']?'<br><small style="color:var(--ink-soft)">'.e($r['category_name']).'</small>':''?></td>
          <td style="font-weight:700;color:<?=$ii?'var(--moss)':'var(--red)'?>;"><?=$ii?'+':'−'?>₹<?=number_format($r['amount'],2)?></td>
          <td><?=ucfirst($r['frequency'])?></td>
          <td><?=date('d M Y',strtotime($r['next_run']))?><br><small style="color:var(--ink-soft);"><?=$days===0?'<span style="color:var(--rust)">Today</span>':"in {$days}d"?></small></td>
          <td><span class="badge <?=$r['status']==='active'?'badge-moss':'badge-neutral'?>"><?=ucfirst($r['status'])?></span></td>
          <td style="white-space:nowrap;">
            <a href="?toggle=<?=$r['id']?>" class="btn btn-line btn-sm"><?=$r['status']==='active'?'Pause':'Resume'?></a>
            <a href="?delete=<?=$r['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this recurring rule?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
  <?php else: ?>
  <div class="tile"><div class="empty-state"><i class="fa-solid fa-repeat"></i><h4>No recurring transactions</h4><p>Automate salary, rent, subscriptions and more.</p><button class="btn btn-rust" onclick="document.getElementById('addModal').classList.add('open')">Add First</button></div></div>
  <?php endif; ?>
</div>

<div class="modal-backdrop" id="addModal">
  <div class="modal-box" style="max-width:500px;">
    <h3 style="margin:0 0 18px;">New Recurring Transaction</h3>
    <form method="POST">
      <?=csrf_field()?>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="field"><label>Type</label><select name="type"><option value="income">Income</option><option value="expense">Expense</option></select></div>
        <div class="field"><label>Amount (₹)</label><input type="number" name="amount" step="0.01" min="0.01" required></div>
      </div>
      <div class="field"><label>Description</label><input type="text" name="description" required></div>
      <div class="field"><label>Category (for expenses)</label>
        <select name="category_id"><option value="">None</option><?php foreach($cats as $c): ?><option value="<?=$c['id']?>"><?=e($c['category_name'])?></option><?php endforeach; ?></select>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="field"><label>Frequency</label><select name="frequency"><option value="monthly">Monthly</option><option value="weekly">Weekly</option><option value="yearly">Yearly</option></select></div>
        <div class="field"><label>First Run Date</label><input type="date" name="next_run" required></div>
      </div>
      <div class="field"><label>Link to Goal (optional)</label>
        <select name="goal_id"><option value="">None</option><?php foreach($goals as $g): ?><option value="<?=$g['id']?>"><?=e($g['goal_name'])?></option><?php endforeach; ?></select>
      </div>
      <div style="display:flex;gap:10px;margin-top:4px;">
        <button type="submit" name="add_rec" class="btn btn-rust">Save</button>
        <button type="button" class="btn btn-line" onclick="document.getElementById('addModal').classList.remove('open')">Cancel</button>
      </div>
    </form>
  </div>
</div>
<script>document.getElementById('addModal').addEventListener('click',function(e){if(e.target===this)this.classList.remove('open');});</script>
</body></html>

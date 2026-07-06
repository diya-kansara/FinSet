<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$m=(int)date('m'); $y=(int)date('Y');

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['add_income'])){
    csrf_verify();
    $src=trim($_POST['source']??''); $amt=(float)$_POST['amount']; $date=$_POST['date']??'';
    if($src&&$amt>0&&$date){insertGetId("INSERT INTO income (user_id,source,amount,income_date) VALUES (?,?,?,?)",[$uid,$src,$amt,$date]); flash_set('success','Income added.');}
    else flash_set('danger','All fields are required.');
    header("Location:index.php"); exit();
}
if(isset($_GET['delete'])){
    csrf_verify();
    execute("DELETE FROM income WHERE id=? AND user_id=?",[(int)$_GET['delete'],$uid]);
    flash_set('success','Deleted.'); header("Location:index.php"); exit();
}

$fm=(int)($_GET['month']??$m); $fy=(int)($_GET['year']??$y);
$rows=query("SELECT * FROM income WHERE user_id=? AND MONTH(income_date)=? AND YEAR(income_date)=? ORDER BY income_date DESC",[$uid,$fm,$fy]);
$total=array_sum(array_column($rows,'amount'));

$cl=$cv=[];
for($i=5;$i>=0;$i--){
    $cm=(int)date('m',strtotime("-{$i} months")); $cy2=(int)date('Y',strtotime("-{$i} months"));
    $cl[]=date('M',mktime(0,0,0,$cm,1,$cy2));
    $cv[]=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income WHERE user_id=? AND MONTH(income_date)=? AND YEAR(income_date)=?",[$uid,$cm,$cy2])['t']??0);
}

$page_title='Income'; $active_nav='income';
include "../includes/head.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content">
  <div style="margin-bottom:22px;"><div class="eyebrow">Earnings</div><h1 style="margin:6px 0 0;font-size:28px;">Income</h1></div>
  <?php include "../includes/flash.php"; ?>
  <div class="bento" style="margin-bottom:18px;">
    <div class="tile span-4">
      <h3 style="margin:0 0 16px;font-size:17px;">Add Income</h3>
      <form method="POST">
        <?=csrf_field()?>
        <div class="field"><label>Source</label><input type="text" name="source" placeholder="Salary, Freelance, Bonus…" required></div>
        <div class="field"><label>Amount (₹)</label><input type="number" name="amount" step="0.01" min="0.01" required></div>
        <div class="field"><label>Date</label><input type="date" name="date" value="<?=date('Y-m-d')?>" required></div>
        <button type="submit" name="add_income" class="btn btn-rust">Add Income</button>
      </form>
    </div>
    <div class="tile span-8">
      <h3 style="margin:0 0 14px;font-size:17px;">Income — Last 6 Months</h3>
      <canvas id="incChart" height="200"></canvas>
    </div>
  </div>
  <div class="tile">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
      <span style="font-size:16px;font-weight:700;">₹<?=number_format($total,2)?> total</span>
      <form method="GET" style="display:inline-flex;gap:8px;">
        <select name="month" onchange="this.form.submit()" style="padding:7px 10px;font-size:13px;border:1px solid var(--line);border-radius:10px;">
          <?php for($mi=1;$mi<=12;$mi++): ?><option value="<?=$mi?>" <?=$mi==$fm?'selected':''?>><?=date('F',mktime(0,0,0,$mi,1))?></option><?php endfor; ?>
        </select>
        <select name="year" onchange="this.form.submit()" style="padding:7px 10px;font-size:13px;border:1px solid var(--line);border-radius:10px;">
          <?php for($yi=date('Y');$yi>=2020;$yi--): ?><option value="<?=$yi?>" <?=$yi==$fy?'selected':''?>><?=$yi?></option><?php endfor; ?>
        </select>
      </form>
    </div>
    <?php if($rows): ?>
    <table class="table">
      <thead><tr><th>Source</th><th>Amount</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach($rows as $r): ?>
        <tr>
          <td><div style="display:flex;align-items:center;gap:10px;"><div class="row-icon tint-moss"><i class="fa-solid fa-sack-dollar"></i></div><strong><?=e($r['source'])?></strong></div></td>
          <td style="font-weight:700;color:var(--moss);">+₹<?=number_format($r['amount'],2)?></td>
          <td style="color:var(--ink-soft);"><?=date('d M Y',strtotime($r['income_date']))?></td>
          <td><a href="?delete=<?=$r['id']?>&csrf_token=<?=csrf_token()?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this income entry?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-money-bill-trend-up"></i><h4>No income for this period</h4><p>Add your first income entry above.</p></div>
    <?php endif; ?>
  </div>
</div>
<script>
new Chart(document.getElementById('incChart'),{
  type:'bar',
  data:{labels:<?=json_encode($cl)?>,datasets:[{label:'Income',data:<?=json_encode($cv)?>,backgroundColor:'#516B54',borderRadius:6,borderSkipped:false}]},
  options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'#EAE3D9'}},x:{grid:{display:false}}}}
});
</script>
</body></html>

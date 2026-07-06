<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$m=(int)date('m'); $y=(int)date('Y');

if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    $amt=(float)($_POST['budget']??0);
    if($amt>0){
        $ex=queryOne("SELECT id FROM budgets WHERE user_id=? AND month=? AND year=?",[$uid,$m,$y]);
        if($ex) execute("UPDATE budgets SET amount=? WHERE user_id=? AND month=? AND year=?",[$amt,$uid,$m,$y]);
        else insertGetId("INSERT INTO budgets (user_id,amount,month,year) VALUES (?,?,?,?)",[$uid,$amt,$m,$y]);
        flash_set('success','Budget saved.');
    }
    header("Location:set.php"); exit();
}

$brow=queryOne("SELECT amount FROM budgets WHERE user_id=? AND month=? AND year=?",[$uid,$m,$y]);
$bamt=(float)($brow['amount']??0);
$exp=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=?",[$uid,$m,$y])['t']??0);
$rem=$bamt-$exp; $pct=$bamt>0?min(100,round($exp/$bamt*100)):0;
$days_left=max(1,(int)date('t')-(int)date('j'));
$daily=$bamt>0&&$rem>0?$rem/$days_left:0;
$days_passed=max(1,(int)date('j'));
$avg_daily=$exp>0?$exp/$days_passed:0;
$forecast=round($avg_daily*(int)date('t'));
$cats=query("SELECT c.category_name,SUM(e.amount) AS total FROM expenses e JOIN categories c ON e.category_id=c.id WHERE e.user_id=? AND MONTH(e.expense_date)=? AND YEAR(e.expense_date)=? GROUP BY c.category_name ORDER BY total DESC",[$uid,$m,$y]);

$page_title='Budget'; $active_nav='budget';
include "../includes/head.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content">
  <div style="margin-bottom:22px;"><div class="eyebrow"><?=date('F Y')?></div><h1 style="margin:6px 0 0;font-size:28px;">Budget</h1></div>
  <?php include "../includes/flash.php"; ?>

  <div class="bento" style="margin-bottom:18px;">
    <div class="tile span-4">
      <h3 style="margin:0 0 16px;font-size:17px;">Set Monthly Budget</h3>
      <form method="POST">
        <?=csrf_field()?>
        <div class="field"><label>Budget Amount (₹)</label><input type="number" name="budget" step="100" value="<?=$bamt?:''?>" placeholder="e.g. 20000" required></div>
        <button type="submit" class="btn btn-rust">Save Budget</button>
      </form>

      <?php if($bamt>0): ?>
      <div style="margin-top:22px;">
        <div class="eyebrow" style="margin-bottom:8px;">This Month</div>
        <div class="progress-track"><div class="progress-fill" style="width:<?=$pct?>%;background:<?=$pct>90?'var(--rust)':($pct>70?'var(--gold)':'var(--moss)')?>"></div></div>
        <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--ink-soft);margin-top:8px;">
          <span><?=$pct?>% used &nbsp;·&nbsp; ₹<?=number_format($exp,2)?></span>
          <span>₹<?=number_format(max(0,$rem),2)?> left</span>
        </div>
        <?php if($daily>0): ?>
        <div style="margin-top:14px;background:var(--moss-soft);border-radius:12px;padding:14px;">
          <div style="font-size:11px;font-weight:700;color:var(--moss);text-transform:uppercase;letter-spacing:.05em;">Daily Limit</div>
          <div style="font-family:'Fraunces',serif;font-size:26px;font-weight:600;color:var(--moss);">₹<?=number_format($daily,2)?></div>
          <div style="font-size:12px;color:var(--moss);"><?=$days_left?> days remaining</div>
        </div>
        <?php endif; ?>
        <div style="margin-top:12px;background:<?=$forecast>$bamt?'var(--red-soft)':'var(--gold-soft)'?>;border-radius:12px;padding:14px;">
          <div style="font-size:11px;font-weight:700;color:var(--gold);text-transform:uppercase;letter-spacing:.05em;">Month-end Forecast</div>
          <div style="font-family:'Fraunces',serif;font-size:22px;font-weight:600;">₹<?=number_format($forecast,2)?></div>
          <div style="font-size:12px;color:var(--ink-soft);">Daily avg: ₹<?=number_format($avg_daily,2)?></div>
          <?php if($forecast>$bamt): ?><div style="font-size:12px;color:var(--red);font-weight:600;margin-top:4px;">⚠ On track to exceed by ₹<?=number_format($forecast-$bamt,2)?></div><?php endif; ?>
        </div>
        <?php if($pct>=90): ?><div class="alert alert-danger" style="margin-top:12px;padding:10px;font-size:13px;"><i class="fa-solid fa-triangle-exclamation"></i> Budget almost exhausted!</div><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="tile span-4">
      <h3 style="margin:0 0 14px;font-size:17px;">Spending by Category</h3>
      <canvas id="catChart" height="230"></canvas>
    </div>

    <div class="tile span-4">
      <h3 style="margin:0 0 14px;font-size:17px;">Category Breakdown</h3>
      <?php if($cats): foreach($cats as $c):
        $cp=$bamt>0?min(100,round($c['total']/$bamt*100)):0;
      ?>
      <div style="margin-bottom:14px;">
        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px;">
          <span style="font-weight:600;"><?=e($c['category_name'])?></span>
          <span style="color:var(--ink-soft);">₹<?=number_format($c['total'],2)?></span>
        </div>
        <div class="progress-track"><div class="progress-fill" style="width:<?=$cp?>%;background:var(--rust);"></div></div>
      </div>
      <?php endforeach; else: ?>
      <div class="empty-state" style="padding:20px 0;"><i class="fa-solid fa-chart-pie"></i><p style="font-size:13px;">No expenses this month.</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
new Chart(document.getElementById('catChart'),{
  type:'doughnut',
  data:{
    labels:<?=json_encode(array_column($cats,'category_name')?:['No data'])?>,
    datasets:[{data:<?=json_encode(array_column($cats,'total')?:[1])?>,backgroundColor:['#C5572E','#B68A35','#516B54','#B43F3F','#6B8C6E','#D8D2C5'],borderWidth:0}]
  },
  options:{responsive:true,cutout:'65%',plugins:{legend:{position:'bottom',labels:{font:{family:'Inter'},boxWidth:10}}}}
});
</script>
</body></html>

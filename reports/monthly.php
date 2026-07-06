<?php
ob_start();
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$view=$_GET['view']??'monthly'; $month=(int)($_GET['month']??date('m')); $year=(int)($_GET['year']??date('Y'));

if($view==='monthly'){
    $ti=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income  WHERE user_id=? AND MONTH(income_date)=?  AND YEAR(income_date)=?",[$uid,$month,$year])['t']??0);
    $te=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=?",[$uid,$month,$year])['t']??0);
    $cats=query("SELECT c.category_name,SUM(e.amount) AS total FROM expenses e JOIN categories c ON e.category_id=c.id WHERE e.user_id=? AND MONTH(e.expense_date)=? AND YEAR(e.expense_date)=? GROUP BY c.category_name ORDER BY total DESC",[$uid,$month,$year]);
    $trend=query("SELECT DAY(expense_date) AS d,SUM(amount) AS total FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=? GROUP BY d ORDER BY d",[$uid,$month,$year]);
    $tl=array_map(fn($r)=>"Day ".$r['d'],$trend); $tv=array_column($trend,'total');
} else {
    $ti=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income  WHERE user_id=? AND YEAR(income_date)=?",[$uid,$year])['t']??0);
    $te=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND YEAR(expense_date)=?",[$uid,$year])['t']??0);
    $cats=query("SELECT c.category_name,SUM(e.amount) AS total FROM expenses e JOIN categories c ON e.category_id=c.id WHERE e.user_id=? AND YEAR(e.expense_date)=? GROUP BY c.category_name ORDER BY total DESC",[$uid,$year]);
    $trend=query("SELECT MONTH(expense_date) AS m,SUM(amount) AS total FROM expenses WHERE user_id=? AND YEAR(expense_date)=? GROUP BY m ORDER BY m",[$uid,$year]);
    $tl=array_map(fn($r)=>date('M',mktime(0,0,0,$r['m'],1)),$trend); $tv=array_column($trend,'total');
}
$savings=max(0,$ti-$te); $sr=$ti>0?round($savings/$ti*100):0;
$top=$cats[0]??null; $days=$view==='monthly'?cal_days_in_month(CAL_GREGORIAN,$month,$year):365;
$avg=$te>0?$te/$days:0;
$hs=$ti>0?min(100,max(0,round(0.5*$sr+0.5*(100-min(100,$te/$ti*100))))):0;

if(isset($_POST['export_pdf'])&&file_exists(__DIR__.'/../fpdf/fpdf.php')){
    require_once __DIR__.'/../fpdf/fpdf.php';
    $pdf=new FPDF(); $pdf->AddPage();
    $pdf->SetFont('Arial','B',18); $pdf->Cell(0,10,'FinSet Financial Report',0,1,'C'); $pdf->Ln(4);
    $pdf->SetFont('Arial','',12);
    $period=$view==='monthly'?date('F Y',mktime(0,0,0,$month,1,$year)):$year;
    foreach(["Period: $period","Total Income: Rs ".number_format($ti,2),"Total Expense: Rs ".number_format($te,2),"Net Savings: Rs ".number_format($savings,2),"Savings Rate: {$sr}%","Avg Daily Spend: Rs ".number_format($avg,2),"Top Category: ".($top?$top['category_name'].' (Rs '.number_format($top['total'],2).')':'N/A'),"Health Score: {$hs}/100"] as $line)
        $pdf->Cell(0,8,$line,0,1);
    $pdf->Output('D',"FinSet_Report.pdf"); exit();
}

$page_title='Reports'; $active_nav='reports';
include "../includes/head.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content">
  <div style="margin-bottom:22px;"><div class="eyebrow">Analytics</div><h1 style="margin:6px 0 0;font-size:28px;">Reports</h1></div>

  <div class="tile" style="margin-bottom:18px;">
    <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
      <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
        <div class="field" style="margin-bottom:0;"><label>View</label><select name="view"><option value="monthly" <?=$view==='monthly'?'selected':''?>>Monthly</option><option value="yearly" <?=$view==='yearly'?'selected':''?>>Yearly</option></select></div>
        <div class="field" style="margin-bottom:0;"><label>Month</label><select name="month"><?php for($mi=1;$mi<=12;$mi++): ?><option value="<?=$mi?>" <?=$mi==$month?'selected':''?>><?=date('F',mktime(0,0,0,$mi,1))?></option><?php endfor; ?></select></div>
        <div class="field" style="margin-bottom:0;"><label>Year</label><select name="year"><?php for($yi=date('Y');$yi>=2020;$yi--): ?><option value="<?=$yi?>" <?=$yi==$year?'selected':''?>><?=$yi?></option><?php endfor; ?></select></div>
        <button type="submit" class="btn btn-rust">Generate</button>
      </form>
      <form method="POST" style="margin-left:auto;">
        <input type="hidden" name="view" value="<?=e($view)?>"><input type="hidden" name="month" value="<?=$month?>"><input type="hidden" name="year" value="<?=$year?>">
        <button name="export_pdf" class="btn btn-line"><i class="fa-solid fa-file-pdf"></i> Export PDF</button>
      </form>
    </div>
  </div>

  <div class="bento" style="margin-bottom:18px;">
    <div class="tile tile-dark span-3"><div class="eyebrow">Income</div><div class="big-number" style="color:#9FD8A3;">₹<?=number_format($ti,2)?></div></div>
    <div class="tile span-3" style="border-color:var(--rust);"><div class="eyebrow">Expenses</div><div class="big-number" style="color:var(--rust);">₹<?=number_format($te,2)?></div></div>
    <div class="tile span-3"><div class="eyebrow">Net Savings</div><div class="big-number" style="color:var(--moss);">₹<?=number_format($savings,2)?></div><div class="delta up"><?=$sr?>% savings rate</div></div>
    <div class="tile span-3"><div class="eyebrow">Health Score</div><div class="big-number"><?=$hs?><span style="font-size:16px;">/100</span></div><div class="delta <?=$hs>=60?'up':'down'?>"><?=$hs>=80?'Excellent':($hs>=60?'Good':($hs>=40?'Fair':'Needs Work'))?></div></div>
  </div>

  <div class="bento" style="margin-bottom:18px;">
    <div class="tile span-6"><h3 style="margin:0 0 14px;font-size:17px;">Expense Trend</h3><canvas id="trendChart" height="220"></canvas></div>
    <div class="tile span-3"><h3 style="margin:0 0 14px;font-size:17px;">By Category</h3><canvas id="catChart" height="220"></canvas></div>
    <div class="tile span-3"><h3 style="margin:0 0 14px;font-size:17px;">Income vs Expense</h3><canvas id="barChart" height="220"></canvas></div>
  </div>

  <div class="tile">
    <h3 style="margin:0 0 14px;font-size:17px;">Summary</h3>
    <table class="table">
      <thead><tr><th>Metric</th><th>Value</th></tr></thead>
      <tbody>
        <tr><td>Total Income</td><td style="font-weight:700;color:var(--moss);">₹<?=number_format($ti,2)?></td></tr>
        <tr><td>Total Expenses</td><td style="font-weight:700;color:var(--red);">₹<?=number_format($te,2)?></td></tr>
        <tr><td>Net Savings</td><td style="font-weight:700;">₹<?=number_format($savings,2)?></td></tr>
        <tr><td>Savings Rate</td><td><?=$sr?>%</td></tr>
        <tr><td>Average Daily Spending</td><td>₹<?=number_format($avg,2)?></td></tr>
        <?php if($top): ?><tr><td>Top Spending Category</td><td><?=e($top['category_name'])?> — ₹<?=number_format($top['total'],2)?></td></tr><?php endif; ?>
        <tr><td>Financial Health Score</td><td><strong><?=$hs?>/100</strong></td></tr>
      </tbody>
    </table>
  </div>
</div>
<script>
new Chart(document.getElementById('trendChart'),{type:'line',data:{labels:<?=json_encode($tl?:['No data'])?>,datasets:[{label:'Expenses',data:<?=json_encode($tv?:[0])?>,borderColor:'#C5572E',backgroundColor:'rgba(197,87,46,.1)',fill:true,tension:.4}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'#EAE3D9'}},x:{grid:{display:false}}}}});
new Chart(document.getElementById('catChart'),{type:'doughnut',data:{labels:<?=json_encode(array_column($cats,'category_name')?:['No data'])?>,datasets:[{data:<?=json_encode(array_column($cats,'total')?:[1])?>,backgroundColor:['#C5572E','#B68A35','#516B54','#B43F3F','#6B8C6E','#D8D2C5'],borderWidth:0}]},options:{responsive:true,cutout:'60%',plugins:{legend:{position:'bottom',labels:{font:{family:'Inter'},boxWidth:10}}}}});
new Chart(document.getElementById('barChart'),{type:'bar',data:{labels:['Income','Expense'],datasets:[{data:[<?=$ti?>,<?=$te?>],backgroundColor:['#516B54','#C5572E'],borderRadius:8,borderSkipped:false}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'#EAE3D9'}},x:{grid:{display:false}}}}});
</script>
</body></html>

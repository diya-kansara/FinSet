<?php
require_once "config/database.php";
require_once "includes/auth.php";
require_once "includes/insights.php";
require_user();

$uid = (int)$_SESSION['user_id'];
$m=(int)date('m'); $y=(int)date('Y');
$pm=$m===1?12:$m-1; $py=$m===1?$y-1:$y;

$ci=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income  WHERE user_id=? AND MONTH(income_date)=?  AND YEAR(income_date)=?",[$uid,$m,$y])['t']??0);
$ce=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=?",[$uid,$m,$y])['t']??0);
$pi=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income  WHERE user_id=? AND MONTH(income_date)=?  AND YEAR(income_date)=?",[$uid,$pm,$py])['t']??0);
$pe=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=?",[$uid,$pm,$py])['t']??0);
$balance=$ci-$ce;
$savings_rate=$ci>0?max(0,round($balance/$ci*100)):0;
$id=$pi>0?round(($ci-$pi)/$pi*100):0;
$ed=$pe>0?round(($ce-$pe)/$pe*100):0;

// Budget
$brow=queryOne("SELECT amount FROM budgets WHERE user_id=? AND month=? AND year=?",[$uid,$m,$y]);
$bamt=(float)($brow['amount']??0);
$bpct=$bamt>0?min(100,round($ce/$bamt*100)):0;

// Chart data — last 6 months
$cl=$cv_i=$cv_e=[];
for($i=5;$i>=0;$i--){
    $cm=(int)date('m',strtotime("-{$i} months")); $cy=(int)date('Y',strtotime("-{$i} months"));
    $cl[]=date('M',mktime(0,0,0,$cm,1,$cy));
    $cv_i[]=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income  WHERE user_id=? AND MONTH(income_date)=?  AND YEAR(income_date)=?",[$uid,$cm,$cy])['t']??0);
    $cv_e[]=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=?",[$uid,$cm,$cy])['t']??0);
}

// Category chart
$cats=query("SELECT c.category_name,SUM(e.amount) AS total FROM expenses e JOIN categories c ON e.category_id=c.id WHERE e.user_id=? AND MONTH(e.expense_date)=? AND YEAR(e.expense_date)=? GROUP BY c.category_name ORDER BY total DESC LIMIT 6",[$uid,$m,$y]);
$cat_l=array_column($cats,'category_name')?:['No data'];
$cat_v=array_column($cats,'total')?:[0];

// Recent transactions
$re=query("SELECT 'expense' AS k,COALESCE(description,'') AS d,amount,expense_date AS dt,category_name FROM expenses e LEFT JOIN categories c ON e.category_id=c.id WHERE e.user_id=? ORDER BY expense_date DESC LIMIT 5",[$uid]);
$ri=query("SELECT 'income' AS k,source AS d,amount,income_date AS dt,NULL AS category_name FROM income WHERE user_id=? ORDER BY income_date DESC LIMIT 4",[$uid]);
$recent=array_merge($re,$ri);
usort($recent,fn($a,$b)=>strtotime($b['dt'])-strtotime($a['dt']));
$recent=array_slice($recent,0,7);

// Goals
$goals=query("SELECT * FROM savings_goals WHERE user_id=? ORDER BY status ASC,created_at DESC LIMIT 4",[$uid]);

// Insights & health
$insights=generate_insights($uid);
$health=financial_health_score($uid);

// Upcoming recurring
$upcoming=query("SELECT r.*,c.category_name FROM recurring_transactions r LEFT JOIN categories c ON r.category_id=c.id WHERE r.user_id=? AND r.status='active' ORDER BY r.next_run ASC LIMIT 4",[$uid]);

// Daily budget limit
$days_left=max(1,(int)date('t')-(int)date('j'));
$daily_limit=$bamt>0&&$ce<$bamt?($bamt-$ce)/$days_left:0;

$page_title='Dashboard'; $active_nav='dashboard';
include "includes/head.php";
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include "includes/topnav.php"; ?>

<div class="content">

  <!-- Header -->
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:26px;flex-wrap:wrap;gap:12px;">
    <div>
      <div class="eyebrow"><?=date('F Y')?></div>
      <h1 style="margin:6px 0 0;font-size:28px;">Good <?=(int)date('H')<12?'morning':((int)date('H')<17?'afternoon':'evening')?>, <?=e(explode(' ',$_SESSION['name']??'there')[0])?> 👋</h1>
    </div>
    <button class="btn btn-ink" onclick="document.getElementById('qaModal').classList.add('open')">
      <i class="fa-solid fa-plus"></i> Quick Add
    </button>
  </div>

  <?php include "includes/flash.php"; ?>

  <!-- Stat row -->
  <div class="bento" style="margin-bottom:18px;">
    <div class="tile tile-dark span-4">
      <div class="eyebrow">Net Balance</div>
      <div class="big-number" style="color:#fff;">₹<?=number_format($balance,2)?></div>
      <div class="delta" style="color:<?=$balance>=0?'#9FD8A3':'#f4a0a0'?>;margin-top:8px;">
        <i class="fa-solid fa-arrow-<?=$balance>=0?'up':'down'?>"></i> <?=$savings_rate?>% savings rate
      </div>
    </div>
    <div class="tile span-4">
      <div class="pill-icon tint-moss"><i class="fa-solid fa-money-bill-trend-up"></i></div>
      <div class="eyebrow">Monthly Income</div>
      <div class="big-number">₹<?=number_format($ci,2)?></div>
      <div class="delta <?=$id>=0?'up':'down'?>" style="margin-top:6px;"><i class="fa-solid fa-arrow-<?=$id>=0?'up':'down'?>"></i> <?=abs($id)?>% vs last month</div>
    </div>
    <div class="tile span-4">
      <div class="pill-icon tint-rust"><i class="fa-solid fa-receipt"></i></div>
      <div class="eyebrow">Monthly Expenses</div>
      <div class="big-number">₹<?=number_format($ce,2)?></div>
      <div class="delta <?=$ed<=0?'up':'down'?>" style="margin-top:6px;"><i class="fa-solid fa-arrow-<?=$ed<=0?'down':'up'?>"></i> <?=abs($ed)?>% vs last month</div>
    </div>
  </div>

  <!-- Charts row -->
  <div class="bento" style="margin-bottom:18px;">
    <div class="tile span-7">
      <h3 style="margin:0 0 14px;font-size:17px;">Cash Flow — Last 6 Months</h3>
      <canvas id="trendChart" height="210"></canvas>
    </div>
    <div class="tile span-5">
      <h3 style="margin:0 0 14px;font-size:17px;">Where Money Went</h3>
      <canvas id="catChart" height="210"></canvas>
    </div>
  </div>

  <!-- Budget + Health + Goals -->
  <div class="bento" style="margin-bottom:18px;">
    <div class="tile span-4">
      <h3 style="margin:0 0 10px;font-size:17px;">Budget</h3>
      <?php if($bamt>0): ?>
        <div class="eyebrow" style="margin-bottom:10px;">₹<?=number_format($ce,2)?> of ₹<?=number_format($bamt,2)?> used</div>
        <div class="progress-track"><div class="progress-fill" style="width:<?=$bpct?>%;background:<?=$bpct>90?'var(--rust)':($bpct>70?'var(--gold)':'var(--moss)')?>"></div></div>
        <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--ink-soft);margin-top:8px;"><span><?=$bpct?>% used</span><span>₹<?=number_format(max(0,$bamt-$ce),2)?> left</span></div>
        <?php if($daily_limit>0): ?>
        <div style="margin-top:14px;background:var(--moss-soft);border-radius:12px;padding:12px;">
          <div style="font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--moss);font-weight:700;">Daily Limit</div>
          <div style="font-family:'Fraunces',serif;font-size:22px;font-weight:600;color:var(--moss);">₹<?=number_format($daily_limit,2)?></div>
          <div style="font-size:11.5px;color:var(--moss);"><?=$days_left?> days remaining</div>
        </div>
        <?php endif; ?>
        <?php if($bpct>=90): ?><div class="alert alert-danger" style="margin-top:12px;padding:10px;font-size:13px;"><i class="fa-solid fa-triangle-exclamation"></i> Budget almost exhausted!</div><?php endif; ?>
      <?php else: ?>
        <div class="empty-state" style="padding:16px 0;"><i class="fa-solid fa-wallet"></i><p style="font-size:13px;margin:8px 0 12px;">No budget set yet.</p><a href="<?=APP_URL?>/budget/set.php" class="btn btn-rust btn-sm">Set Budget</a></div>
      <?php endif; ?>
    </div>

    <div class="tile span-4">
      <h3 style="margin:0 0 16px;font-size:17px;">Financial Health</h3>
      <div style="display:flex;align-items:center;gap:16px;">
        <div style="position:relative;width:88px;height:88px;flex-shrink:0;">
          <canvas id="healthGauge" width="88" height="88"></canvas>
          <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;">
            <span style="font-family:'Fraunces',serif;font-size:22px;font-weight:600;line-height:1;"><?=$health['score']?></span>
            <span style="font-size:9px;color:var(--ink-soft);">/100</span>
          </div>
        </div>
        <div>
          <div class="badge badge-<?=$health['color']?>" style="margin-bottom:8px;"><?=$health['label']?></div>
          <p style="font-size:12.5px;color:var(--ink-soft);margin:0;line-height:1.5;">Based on savings rate, budget usage, goal progress & income diversity.</p>
        </div>
      </div>
    </div>

    <div class="tile span-4">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 style="margin:0;font-size:17px;">Savings Goals</h3>
        <a href="<?=APP_URL?>/savings/index.php" style="font-size:13px;color:var(--rust);font-weight:600;">View all →</a>
      </div>
      <?php if($goals): foreach($goals as $g):
        $pct=$g['target_amount']>0?min(100,round($g['saved_amount']/$g['target_amount']*100)):0;
      ?>
        <div style="margin-bottom:14px;">
          <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px;">
            <span style="font-weight:600;"><?=e($g['goal_name'])?></span><span style="color:var(--ink-soft);"><?=$pct?>%</span>
          </div>
          <div class="progress-track"><div class="progress-fill" style="width:<?=$pct?>%;background:<?=$pct>=100?'var(--moss)':'var(--gold)'?>"></div></div>
        </div>
      <?php endforeach; else: ?>
        <div class="empty-state" style="padding:12px 0;"><i class="fa-solid fa-bullseye"></i><p style="font-size:13px;margin:8px 0 10px;">No goals yet.</p><a href="<?=APP_URL?>/savings/index.php" class="btn btn-rust btn-sm">Add Goal</a></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Recent + Insights -->
  <div class="bento" style="margin-bottom:18px;">
    <div class="tile span-7">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <h3 style="margin:0;font-size:17px;">Recent Activity</h3>
        <a href="<?=APP_URL?>/expenses/list.php" style="font-size:13px;color:var(--rust);font-weight:600;">All expenses →</a>
      </div>
      <?php if($recent): ?>
        <?php $icons=['Housing'=>'fa-house','Food'=>'fa-cart-shopping','Transportation'=>'fa-car','Utilities'=>'fa-bolt','Clothing'=>'fa-shirt','Medical/Healthcare'=>'fa-heart-pulse','Insurance'=>'fa-shield','Salary'=>'fa-sack-dollar','Freelance'=>'fa-laptop','Bonus'=>'fa-star','UPI'=>'fa-mobile'];
        foreach($recent as $tx):
          $is_e=$tx['k']==='expense';
          $ic=$icons[$tx['category_name']??'']??($is_e?'fa-receipt':'fa-sack-dollar');
        ?>
        <div class="row-item">
          <div style="display:flex;align-items:center;">
            <div class="row-icon <?=$is_e?'tint-rust':'tint-moss'?>" style="margin-right:12px;"><i class="fa-solid <?=$ic?>"></i></div>
            <div>
              <div style="font-weight:600;font-size:14px;"><?=e($tx['d']?:($tx['category_name']??'Transaction'))?></div>
              <div style="font-size:12px;color:var(--ink-soft);"><?=date('d M Y',strtotime($tx['dt']))?><?=$tx['category_name']?' · '.e($tx['category_name']):''?></div>
            </div>
          </div>
          <div style="font-weight:700;color:<?=$is_e?'var(--red)':'var(--moss)'?>;white-space:nowrap;"><?=$is_e?'−':'+'?>₹<?=number_format($tx['amount'],2)?></div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-clock-rotate-left"></i><p>No transactions yet.</p></div>
      <?php endif; ?>
    </div>

    <div class="tile span-5">
      <h3 style="margin:0 0 14px;font-size:17px;display:flex;align-items:center;gap:8px;">
        <span style="width:28px;height:28px;border-radius:8px;background:var(--gold-soft);color:var(--gold);display:inline-flex;align-items:center;justify-content:center;font-size:12px;"><i class="fa-solid fa-lightbulb"></i></span>
        Smart Insights
      </h3>
      <?php if($insights): foreach($insights as $ins): ?>
        <div style="display:flex;gap:10px;padding:11px 0;border-bottom:1px solid var(--line);">
          <div style="width:28px;height:28px;border-radius:8px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:11px;background:var(--<?=$ins['color']?>-soft);color:var(--<?=$ins['color']?>);">
            <i class="fa-solid <?=$ins['icon']?>"></i>
          </div>
          <p style="margin:0;font-size:13px;line-height:1.5;"><?=$ins['text']?></p>
        </div>
      <?php endforeach; else: ?>
        <div class="empty-state" style="padding:20px 0;"><i class="fa-solid fa-lightbulb"></i><p style="font-size:13px;">Add more transactions to get insights.</p></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Upcoming recurring -->
  <?php if($upcoming): ?>
  <div class="tile" style="margin-bottom:18px;">
    <h3 style="margin:0 0 16px;font-size:17px;">Upcoming Recurring</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px;">
      <?php foreach($upcoming as $r):
        $days=max(0,(int)round((strtotime($r['next_run'])-time())/86400));
        $is_i=$r['type']==='income';
      ?>
      <div style="background:var(--cream);border:1px solid var(--line);border-radius:14px;padding:16px;display:flex;align-items:center;gap:12px;">
        <div class="row-icon <?=$is_i?'tint-moss':'tint-rust'?>"><i class="fa-solid fa-<?=$is_i?'sack-dollar':'repeat'?>"></i></div>
        <div style="flex:1;min-width:0;">
          <div style="font-weight:600;font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?=e($r['description'])?></div>
          <div style="font-size:12px;color:var(--ink-soft);"><?=date('d M',strtotime($r['next_run']))?> · <?=$days===0?'<span style="color:var(--rust);">Today</span>':"in {$days}d"?></div>
        </div>
        <div style="font-weight:700;color:<?=$is_i?'var(--moss)':'var(--red)'?>;white-space:nowrap;font-size:13px;"><?=$is_i?'+':'−'?>₹<?=number_format($r['amount'],2)?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</div>

<!-- Quick Add Modal -->
<div class="modal-backdrop" id="qaModal">
  <div class="modal-box">
    <h3 style="margin:0 0 18px;">Quick Add Transaction</h3>
    <form method="POST" id="qaForm" action="<?=APP_URL?>/expenses/add.php">
      <?=csrf_field()?>
      <input type="hidden" name="redirect" value="<?=APP_URL?>/dashboard.php">
      <div class="field">
        <label>Type</label>
        <select name="_type" id="qaType" onchange="updateQAAction(this.value)">
          <option value="expense">Expense</option>
          <option value="income">Income</option>
        </select>
      </div>
      <div class="field"><label>Amount (₹)</label><input type="number" name="amount" step="0.01" min="0.01" required placeholder="0.00"></div>
      <div class="field"><label>Date</label><input type="date" name="date" value="<?=date('Y-m-d')?>" required></div>
      <div class="field"><label>Description</label><input type="text" name="description" placeholder="What was this for?"></div>
      <div style="display:flex;gap:10px;margin-top:4px;">
        <button type="submit" class="btn btn-rust">Add</button>
        <button type="button" class="btn btn-line" onclick="document.getElementById('qaModal').classList.remove('open')">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
const B = '<?=APP_URL?>';
function updateQAAction(v){ document.getElementById('qaForm').action = v==='income' ? B+'/income/index.php' : B+'/expenses/add.php'; }
document.getElementById('qaModal').addEventListener('click',function(e){if(e.target===this)this.classList.remove('open');});

new Chart(document.getElementById('trendChart'),{
  type:'bar',
  data:{labels:<?=json_encode($cl)?>,datasets:[
    {label:'Income', data:<?=json_encode($cv_i)?>,backgroundColor:'#516B54',borderRadius:6,borderSkipped:false},
    {label:'Expense',data:<?=json_encode($cv_e)?>,backgroundColor:'#C5572E',borderRadius:6,borderSkipped:false}
  ]},
  options:{responsive:true,plugins:{legend:{position:'bottom',labels:{font:{family:'Inter'},boxWidth:12}}},scales:{y:{beginAtZero:true,grid:{color:'#EAE3D9'}},x:{grid:{display:false}}}}
});
new Chart(document.getElementById('catChart'),{
  type:'doughnut',
  data:{labels:<?=json_encode($cat_l)?>,datasets:[{data:<?=json_encode($cat_v)?>,backgroundColor:['#C5572E','#B68A35','#516B54','#B43F3F','#6B8C6E','#D8D2C5'],borderWidth:0}]},
  options:{responsive:true,cutout:'65%',plugins:{legend:{position:'bottom',labels:{font:{family:'Inter'},boxWidth:10}}}}
});
(function(){
  const c=document.getElementById('healthGauge');if(!c)return;
  const ctx=c.getContext('2d'),score=<?=$health['score']?>,colors={moss:'#516B54',gold:'#B68A35',rust:'#C5572E'};
  const color=colors['<?=$health['color']?>']||'#C5572E';
  const a=score/100*2*Math.PI;
  ctx.clearRect(0,0,88,88);
  ctx.beginPath();ctx.arc(44,44,34,0,2*Math.PI);ctx.strokeStyle='#EAE3D9';ctx.lineWidth=7;ctx.stroke();
  ctx.beginPath();ctx.arc(44,44,34,-Math.PI/2,-Math.PI/2+a);ctx.strokeStyle=color;ctx.lineWidth=7;ctx.lineCap='round';ctx.stroke();
})();
</script>
</body></html>

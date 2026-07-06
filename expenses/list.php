<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$cat=(int)($_GET['category']??0); $from=$_GET['from']??''; $to=$_GET['to']??'';
$min=$_GET['min']??''; $max=$_GET['max']??''; $kw=$_GET['keyword']??'';
$pg=max(1,(int)($_GET['page']??1)); $pp=15;
$w=["e.user_id=?"]; $p=[$uid];
if($cat){$w[]="e.category_id=?";$p[]=$cat;}
if($from){$w[]="e.expense_date>=?";$p[]=$from;}
if($to){$w[]="e.expense_date<=?";$p[]=$to;}
if($min!==''){$w[]="e.amount>=?";$p[]=(float)$min;}
if($max!==''){$w[]="e.amount<=?";$p[]=(float)$max;}
if($kw){$w[]="e.description LIKE ?";$p[]="%$kw%";}
$ws=implode(' AND ',$w);
$cr=queryOne("SELECT COUNT(*) AS c,COALESCE(SUM(e.amount),0) AS tot FROM expenses e WHERE $ws",$p);
$tc=(int)$cr['c']; $ta=(float)$cr['tot']; $tp=max(1,ceil($tc/$pp)); $off=($pg-1)*$pp;
$rows=query("SELECT e.*,c.category_name FROM expenses e LEFT JOIN categories c ON e.category_id=c.id WHERE $ws ORDER BY e.expense_date DESC LIMIT $pp OFFSET $off",$p);
$cats=query("SELECT * FROM categories WHERE user_id IS NULL OR user_id=? ORDER BY category_name",[$uid]);
if(isset($_GET['export'])){
    $all=query("SELECT e.*,c.category_name FROM expenses e LEFT JOIN categories c ON e.category_id=c.id WHERE $ws ORDER BY e.expense_date DESC",$p);
    header('Content-Type:text/csv'); header('Content-Disposition:attachment;filename="expenses_'.date('Y-m-d').'.csv"');
    $o=fopen('php://output','w'); fputcsv($o,['ID','Category','Amount','Date','Description']);
    foreach($all as $r) fputcsv($o,[$r['id'],$r['category_name'],$r['amount'],$r['expense_date'],$r['description']]);
    fclose($o); exit();
}
$page_title='Expenses'; $active_nav='expenses';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
    <div><div class="eyebrow">Spending</div><h1 style="margin:6px 0 0;font-size:28px;">Expenses</h1></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="?<?=http_build_query(array_merge($_GET,['export'=>1]))?>" class="btn btn-line btn-sm"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
      <a href="add.php" class="btn btn-ink"><i class="fa-solid fa-plus"></i> Add Expense</a>
    </div>
  </div>
  <?php include "../includes/flash.php"; ?>
  <div class="tile" style="margin-bottom:18px;">
    <form method="GET">
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;">
        <div class="field" style="margin-bottom:0;"><label>Category</label>
          <select name="category"><option value="">All</option>
            <?php foreach($cats as $c): ?><option value="<?=$c['id']?>" <?=$cat==$c['id']?'selected':''?>><?=e($c['category_name'])?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field" style="margin-bottom:0;"><label>From</label><input type="date" name="from" value="<?=e($from)?>"></div>
        <div class="field" style="margin-bottom:0;"><label>To</label><input type="date" name="to" value="<?=e($to)?>"></div>
        <div class="field" style="margin-bottom:0;"><label>Min ₹</label><input type="number" name="min" value="<?=e($min)?>" placeholder="0"></div>
        <div class="field" style="margin-bottom:0;"><label>Max ₹</label><input type="number" name="max" value="<?=e($max)?>" placeholder="Any"></div>
        <div class="field" style="margin-bottom:0;"><label>Search</label><input type="text" name="keyword" value="<?=e($kw)?>" placeholder="Description..."></div>
      </div>
      <div style="display:flex;gap:10px;margin-top:14px;"><button type="submit" class="btn btn-rust btn-sm">Filter</button><a href="list.php" class="btn btn-line btn-sm">Reset</a></div>
    </form>
  </div>
  <div class="tile">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;">
      <div><span style="font-size:16px;font-weight:700;">Total: ₹<?=number_format($ta,2)?></span><span style="font-size:13px;color:var(--ink-soft);margin-left:10px;"><?=$tc?> record<?=$tc!=1?'s':''?></span></div>
    </div>
    <?php if($rows): ?>
    <div style="overflow-x:auto;">
    <table class="table">
      <thead><tr><th>Category</th><th>Description</th><th>Amount</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php $cc=['Housing'=>'rust','Food'=>'gold','Transportation'=>'moss','Utilities'=>'rust','Clothing'=>'gold','Medical/Healthcare'=>'moss','Insurance'=>'gold'];
        foreach($rows as $r): $c2=$cc[$r['category_name']??'']??'neutral'; ?>
        <tr>
          <td><span class="badge badge-<?=$c2?>"><?=e($r['category_name']??'Uncategorized')?></span></td>
          <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?=e($r['description']?:'—')?></td>
          <td style="font-weight:700;color:var(--red);">−₹<?=number_format($r['amount'],2)?></td>
          <td style="color:var(--ink-soft);"><?=date('d M Y',strtotime($r['expense_date']))?></td>
          <td style="white-space:nowrap;"><a href="edit.php?id=<?=$r['id']?>" class="btn btn-line btn-sm">Edit</a> <a href="delete.php?id=<?=$r['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this expense?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php if($tp>1): ?>
    <div style="display:flex;justify-content:center;gap:8px;margin-top:18px;flex-wrap:wrap;">
      <?php for($i=1;$i<=$tp;$i++): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$i]))?>" style="padding:7px 13px;border-radius:9px;font-size:13px;font-weight:600;background:<?=$i==$pg?'var(--ink)':'var(--paper)'?>;color:<?=$i==$pg?'#fff':'var(--ink)'?>;border:1px solid var(--line);"><?=$i?></a><?php endfor; ?>
    </div>
    <?php endif; ?>
    <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-receipt"></i><h4>No expenses found</h4><p>Try adjusting your filters or add a new expense.</p><a href="add.php" class="btn btn-rust btn-sm">Add Expense</a></div>
    <?php endif; ?>
  </div>
</div>
</body></html>

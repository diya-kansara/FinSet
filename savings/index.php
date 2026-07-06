<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    if(isset($_POST['add_goal'])){
        $name=trim($_POST['goal_name']??''); $target=(float)($_POST['target_amount']??0); $date=$_POST['target_date']??'';
        if($name&&$target>0&&$date){insertGetId("INSERT INTO savings_goals (user_id,goal_name,target_amount,target_date) VALUES (?,?,?,?)",[$uid,$name,$target,$date]); flash_set('success','Goal created!');}
        else flash_set('danger','Please fill all fields.');
        header("Location:index.php"); exit();
    }
    if(isset($_POST['contribute'])){
        $gid=(int)$_POST['goal_id']; $amt=(float)($_POST['amount']??0);
        if($amt>0){
            execute("UPDATE savings_goals SET saved_amount=saved_amount+? WHERE id=? AND user_id=?",[$amt,$gid,$uid]);
            $g=queryOne("SELECT goal_name,target_amount,saved_amount FROM savings_goals WHERE id=? AND user_id=?",[$gid,$uid]);
            if($g&&$g['saved_amount']>=$g['target_amount']){
                execute("UPDATE savings_goals SET status='completed' WHERE id=? AND user_id=?",[$gid,$uid]);
                insertGetId("INSERT INTO notifications (user_id,message) VALUES (?,?)",[$uid,"🎉 Goal completed: ".$g['goal_name']."!"]);
                flash_set('success','🎉 Goal completed! Congratulations!');
            } else flash_set('success','Contribution added.');
        }
        header("Location:index.php"); exit();
    }
}
if(isset($_GET['delete'])){
    execute("DELETE FROM savings_goals WHERE id=? AND user_id=?",[(int)$_GET['delete'],$uid]);
    flash_set('success','Goal deleted.'); header("Location:index.php"); exit();
}

$goals=query("SELECT * FROM savings_goals WHERE user_id=? ORDER BY status ASC,created_at DESC",[$uid]);
$inc=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income WHERE user_id=? AND MONTH(income_date)=? AND YEAR(income_date)=?",[$uid,(int)date('m'),(int)date('Y')])['t']??0);

$page_title='Savings Goals'; $active_nav='savings';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/topnav.php"; ?>
<div class="content">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
    <div><div class="eyebrow">Goals</div><h1 style="margin:6px 0 0;font-size:28px;">Savings Goals</h1></div>
    <button class="btn btn-ink" onclick="document.getElementById('addGoalModal').classList.add('open')"><i class="fa-solid fa-plus"></i> New Goal</button>
  </div>
  <?php include "../includes/flash.php"; ?>

  <?php if($goals): ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px;">
    <?php foreach($goals as $g):
      $pct=$g['target_amount']>0?min(100,round($g['saved_amount']/$g['target_amount']*100)):0;
      $done=$g['status']==='completed'||$pct>=100;
      $dl=$g['target_date']?max(0,(int)round((strtotime($g['target_date'])-time())/86400)):null;
      $rem=max(0,$g['target_amount']-$g['saved_amount']);
      $sug=($dl!==null&&$dl>0)?$rem/max(1,ceil($dl/30)):0;
    ?>
    <div class="tile" style="<?=$done?'border-color:var(--moss);background:var(--moss-soft);':''?>position:relative;">
      <?php if($done): ?><div style="position:absolute;top:14px;right:14px;" class="badge badge-moss"><i class="fa-solid fa-check"></i> Completed</div><?php endif; ?>
      <div style="font-size:22px;margin-bottom:8px;">🎯</div>
      <h3 style="margin:0 0 4px;font-size:17px;"><?=e($g['goal_name'])?></h3>
      <div style="font-size:13px;color:var(--ink-soft);margin-bottom:12px;">₹<?=number_format($g['saved_amount'],2)?> saved of ₹<?=number_format($g['target_amount'],2)?></div>
      <div class="progress-track" style="margin-bottom:8px;"><div class="progress-fill" style="width:<?=$pct?>%;background:<?=$done?'var(--moss)':'var(--rust)'?>"></div></div>
      <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--ink-soft);margin-bottom:14px;">
        <span><?=$pct?>%</span>
        <?php if($dl!==null): ?><span><?=$dl?> day<?=$dl!=1?'s':''?> left</span><?php endif; ?>
      </div>
      <?php if(!$done&&$sug>0): ?>
      <div style="background:var(--gold-soft);border-radius:10px;padding:10px 12px;margin-bottom:12px;font-size:13px;">
        <i class="fa-solid fa-lightbulb" style="color:var(--gold);"></i>
        Save <strong>₹<?=number_format($sug,2)?>/month</strong> to reach this goal on time<?=$inc>0?' (<strong>'.round($sug/$inc*100).'%</strong> of income)':''?>.
      </div>
      <?php endif; ?>
      <?php if(!$done): ?>
      <form method="POST" style="display:flex;gap:8px;margin-bottom:10px;">
        <?=csrf_field()?>
        <input type="hidden" name="goal_id" value="<?=$g['id']?>">
        <input type="number" name="amount" step="0.01" min="1" placeholder="Add ₹" style="flex:1;padding:8px 12px;font-size:13px;">
        <button type="submit" name="contribute" class="btn btn-rust btn-sm">Add</button>
      </form>
      <?php endif; ?>
      <a href="?delete=<?=$g['id']?>" class="btn btn-danger btn-sm" style="width:100%;justify-content:center;" onclick="return confirm('Delete this goal?')"><i class="fa-solid fa-trash"></i> Delete</a>
    </div>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="tile"><div class="empty-state"><i class="fa-solid fa-bullseye"></i><h4>No savings goals yet</h4><p>Create a goal and track your progress toward it.</p><button class="btn btn-rust" onclick="document.getElementById('addGoalModal').classList.add('open')">Create First Goal</button></div></div>
  <?php endif; ?>
</div>

<div class="modal-backdrop" id="addGoalModal">
  <div class="modal-box">
    <h3 style="margin:0 0 18px;">New Savings Goal</h3>
    <form method="POST">
      <?=csrf_field()?>
      <div class="field"><label>Goal Name</label><input type="text" name="goal_name" placeholder="e.g. Buy a Laptop" required></div>
      <div class="field"><label>Target Amount (₹)</label><input type="number" name="target_amount" step="100" min="1" required></div>
      <div class="field"><label>Target Date</label><input type="date" name="target_date" required></div>
      <div style="display:flex;gap:10px;margin-top:4px;">
        <button type="submit" name="add_goal" class="btn btn-rust">Create Goal</button>
        <button type="button" class="btn btn-line" onclick="document.getElementById('addGoalModal').classList.remove('open')">Cancel</button>
      </div>
    </form>
  </div>
</div>
<script>document.getElementById('addGoalModal').addEventListener('click',function(e){if(e.target===this)this.classList.remove('open');});</script>
</body></html>

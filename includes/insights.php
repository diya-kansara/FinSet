<?php
function generate_insights(int $uid): array {
    $ins = [];
    $m=$_=date('m'); $y=date('Y');
    $pm=$m==1?12:$m-1; $py=$m==1?$y-1:$y;
    $ge=fn($mo,$yr)=>(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=?",[$uid,$mo,$yr])['t']??0);
    $gi=fn($mo,$yr)=>(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income  WHERE user_id=? AND MONTH(income_date)=?  AND YEAR(income_date)=?", [$uid,$mo,$yr])['t']??0);
    $ce=$ge($m,$y); $pe=$ge($pm,$py); $ci=$gi($m,$y); $pi=$gi($pm,$py);

    if($pe>0&&$ce>0){$p=round(($ce-$pe)/$pe*100); if($p>10) $ins[]=['icon'=>'fa-arrow-trend-up','color'=>'rust','text'=>"Spending is up <strong>{$p}%</strong> vs last month."]; elseif($p<-10) $ins[]=['icon'=>'fa-arrow-trend-down','color'=>'moss','text'=>"Great — you spent <strong>".abs($p)."%</strong> less than last month."];}
    if($pi>0&&$ci>0){$p=round(($ci-$pi)/$pi*100); if($p>5) $ins[]=['icon'=>'fa-sack-dollar','color'=>'moss','text'=>"Income grew <strong>{$p}%</strong> this month! 🎉"]; elseif($p<-10) $ins[]=['icon'=>'fa-circle-exclamation','color'=>'gold','text'=>"Income dropped <strong>".abs($p)."%</strong> vs last month."];}

    $cats=query("SELECT c.category_name, SUM(CASE WHEN MONTH(e.expense_date)=? AND YEAR(e.expense_date)=? THEN e.amount ELSE 0 END) AS cur, SUM(CASE WHEN MONTH(e.expense_date)=? AND YEAR(e.expense_date)=? THEN e.amount ELSE 0 END) AS prev FROM expenses e JOIN categories c ON e.category_id=c.id WHERE e.user_id=? GROUP BY c.category_name HAVING prev>0 AND cur>0",[$m,$y,$pm,$py,$uid]);
    foreach($cats as $cat){$p=round(($cat['cur']-$cat['prev'])/$cat['prev']*100); if($p>25) $ins[]=['icon'=>'fa-tag','color'=>'rust','text'=>"<strong>{$cat['category_name']}</strong> spending up <strong>{$p}%</strong> this month."]; elseif($p<-25) $ins[]=['icon'=>'fa-tag','color'=>'moss','text'=>"<strong>{$cat['category_name']}</strong> spending down <strong>".abs($p)."%</strong> — nice!"];}

    if($ci>0){$s=max(0,$ci-$ce);$r=round($s/$ci*100); if($r>=20) $ins[]=['icon'=>'fa-piggy-bank','color'=>'moss','text'=>"Saving <strong>{$r}%</strong> of income this month — above the 20% rule!"]; elseif($r>0&&$r<10) $ins[]=['icon'=>'fa-piggy-bank','color'=>'gold','text'=>"Savings rate is <strong>{$r}%</strong>. Try to reach 20%."];}

    $b=queryOne("SELECT amount FROM budgets WHERE user_id=? AND month=? AND year=?",[$uid,$m,$y]);
    if($b&&(float)$b['amount']>0){$p=round($ce/(float)$b['amount']*100); if($p>=90) $ins[]=['icon'=>'fa-triangle-exclamation','color'=>'rust','text'=>"Used <strong>{$p}%</strong> of your budget — almost gone!"]; elseif($p>=75) $ins[]=['icon'=>'fa-triangle-exclamation','color'=>'gold','text'=>"Used <strong>{$p}%</strong> of your monthly budget."];}

    $goals=query("SELECT goal_name,target_amount,saved_amount FROM savings_goals WHERE user_id=? AND status='active' AND target_amount>0",[$uid]);
    foreach($goals as $g){$p=round($g['saved_amount']/$g['target_amount']*100); if($p>=80&&$p<100) $ins[]=['icon'=>'fa-bullseye','color'=>'moss','text'=>"<strong>{$p}%</strong> towards your <strong>".e($g['goal_name'])."</strong> goal!"];}

    $up=queryOne("SELECT COUNT(*) AS c FROM recurring_transactions WHERE user_id=? AND status='active' AND next_run BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)",[$uid]);
    if((int)($up['c']??0)>0) $ins[]=['icon'=>'fa-calendar-check','color'=>'gold','text'=>"<strong>{$up['c']} recurring payment(s)</strong> due in the next 7 days."];

    $big=queryOne("SELECT e.description,e.amount,c.category_name FROM expenses e LEFT JOIN categories c ON e.category_id=c.id WHERE e.user_id=? AND MONTH(e.expense_date)=? AND YEAR(e.expense_date)=? ORDER BY e.amount DESC LIMIT 1",[$uid,$m,$y]);
    if($big&&(float)$big['amount']>0) $ins[]=['icon'=>'fa-receipt','color'=>'gold','text'=>"Biggest expense: <strong>".e($big['description']?:$big['category_name'])."</strong> at ₹".number_format($big['amount'],2)."."];

    return array_slice($ins,0,5);
}

function financial_health_score(int $uid): array {
    $m=date('m'); $y=date('Y');
    $inc=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM income  WHERE user_id=? AND MONTH(income_date)=?  AND YEAR(income_date)=?",[$uid,$m,$y])['t']??0);
    $exp=(float)(queryOne("SELECT COALESCE(SUM(amount),0) AS t FROM expenses WHERE user_id=? AND MONTH(expense_date)=? AND YEAR(expense_date)=?",[$uid,$m,$y])['t']??0);
    $ss=0; if($inc>0){$r=max(0,($inc-$exp)/$inc*100); $ss=min(40,($r/30)*40);}
    $bs=20; $b=queryOne("SELECT amount FROM budgets WHERE user_id=? AND month=? AND year=?",[$uid,$m,$y]);
    if($b&&(float)$b['amount']>0){$u=$exp/(float)$b['amount']; $bs=max(0,(1-max(0,$u-1))*20);}
    $gs=0; $goals=query("SELECT saved_amount,target_amount FROM savings_goals WHERE user_id=? AND status='active' AND target_amount>0 LIMIT 5",[$uid]);
    if($goals){$avg=array_sum(array_map(fn($g)=>min(1,$g['saved_amount']/$g['target_amount']),$goals))/count($goals); $gs=$avg*20;}
    $ds=0; $src=queryOne("SELECT COUNT(DISTINCT source) AS c FROM income WHERE user_id=? AND MONTH(income_date)=? AND YEAR(income_date)=?",[$uid,$m,$y]);
    $ds=min(20,(int)($src['c']??0)*7);
    $score=max(0,min(100,(int)round($ss+$bs+$gs+$ds)));
    $label=$score>=80?'Excellent':($score>=60?'Good':($score>=40?'Fair':'Needs Work'));
    $color=$score>=80?'moss':($score>=60?'gold':'rust');
    return ['score'=>$score,'label'=>$label,'color'=>$color];
}

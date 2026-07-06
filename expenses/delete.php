<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_user();
$uid=(int)$_SESSION['user_id'];
$id=(int)($_GET['id']??0);
execute("DELETE FROM expenses WHERE id=? AND user_id=?",[$id,$uid]);
flash_set('success','Expense deleted.');
header("Location:list.php"); exit();

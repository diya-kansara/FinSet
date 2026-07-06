<?php
/* Shared <head> — included at top of every authenticated page.
   head.php does NOT close </head> so pages can append scripts. */
$page_title = $page_title ?? 'FinSet';
$css  = asset('assets/css/style.css');
$fa   = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css';
$font = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($page_title, ENT_QUOTES) ?> — FinSet</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="<?= $font ?>">
<link rel="stylesheet" href="<?= $fa ?>">
<link rel="stylesheet" href="<?= $css ?>">

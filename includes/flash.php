<?php foreach (flash_get() as $f):
    $icon = $f['type']==='success' ? 'fa-circle-check' : ($f['type']==='danger' ? 'fa-circle-exclamation' : 'fa-circle-info');
?>
<div class="alert alert-<?= htmlspecialchars($f['type'],ENT_QUOTES) ?>">
    <i class="fa-solid <?= $icon ?>"></i>
    <?= htmlspecialchars($f['message'],ENT_QUOTES) ?>
</div>
<?php endforeach; ?>

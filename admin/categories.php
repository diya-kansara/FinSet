<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (isset($_POST['add_category'])) {
        $name = trim($_POST['category_name'] ?? '');
        if ($name) { insertGetId("INSERT INTO categories (category_name, user_id) VALUES (?, NULL)", [$name]); log_admin_action($_SESSION['admin_id'], "Added category: $name"); flash_set('success', "Category '$name' added."); }
    }
    if (isset($_POST['update_category'])) {
        $id = (int)$_POST['category_id']; $name = trim($_POST['category_name'] ?? '');
        if ($name) { execute("UPDATE categories SET category_name=? WHERE id=? AND user_id IS NULL", [$name, $id]); log_admin_action($_SESSION['admin_id'], "Updated category #$id"); flash_set('success', 'Category updated.'); }
    }
    header("Location:categories.php"); exit();
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    execute("DELETE FROM categories WHERE id=? AND user_id IS NULL", [$id]);
    log_admin_action($_SESSION['admin_id'], "Deleted category #$id");
    flash_set('success', 'Category deleted.');
    header("Location:categories.php"); exit();
}

$categories = query("SELECT * FROM categories WHERE user_id IS NULL ORDER BY category_name ASC");
$page_title = 'Categories'; $active_nav = 'categories';
include "../includes/head.php"; ?>
</head><body>
<?php include "../includes/admin_topnav.php"; ?>
<div class="content" style="max-width:800px;">
  <div style="margin-bottom:22px;"><div class="eyebrow">Admin</div><h1 style="margin:6px 0 0;font-size:28px;">Global Categories</h1></div>
  <?php include "../includes/flash.php"; ?>
  <div class="tile" style="margin-bottom:18px;">
    <h3 style="margin:0 0 14px;font-size:17px;">Add Category</h3>
    <form method="POST" style="display:flex;gap:10px;flex-wrap:wrap;">
      <?= csrf_field() ?>
      <input type="text" name="category_name" placeholder="Category name" required style="flex:1;min-width:200px;">
      <button type="submit" name="add_category" class="btn btn-rust">Add</button>
    </form>
  </div>
  <div class="tile">
    <?php if ($categories): ?>
    <table class="table">
      <thead><tr><th>#</th><th>Category Name</th><th>Update</th><th>Delete</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
        <tr>
          <td style="color:var(--ink-soft);"><?= $cat['id'] ?></td>
          <td><?= e($cat['category_name']) ?></td>
          <td>
            <form method="POST" style="display:flex;gap:8px;align-items:center;">
              <?= csrf_field() ?>
              <input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
              <input type="text" name="category_name" value="<?= e($cat['category_name']) ?>" style="max-width:200px;padding:7px 11px;font-size:13px;">
              <button type="submit" name="update_category" class="btn btn-line btn-sm">Update</button>
            </form>
          </td>
          <td><a href="?delete=<?= $cat['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-layer-group"></i><h4>No categories yet</h4></div>
    <?php endif; ?>
  </div>
</div></body></html>

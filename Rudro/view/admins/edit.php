<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../model/AdminModel.php';

if (!isset($_SESSION['login'])) { 
  header("Location: " . BASE_URL . "/view/auth/login.php"); 
  exit; 
}

$BASE = BASE_URL;
$ACTIVE = 'admins';

$id = intval($_GET['id'] ?? 0);
$admin = AdminModel::find($id);

include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';
?>

<div class="col-md-10 p-4">
  <h2>Edit Admin</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>

  <?php if ($admin): ?>
  <form method="post" enctype="multipart/form-data" action="<?= $BASE ?>/controller/control_admin_update.php" class="col-md-6">
    <input type="hidden" name="id" value="<?= (int)$admin['id'] ?>">

    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="a_username" class="form-control" 
             value="<?= htmlspecialchars($admin['a_username']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="text" name="a_password" class="form-control">
      <small class="text-muted">Enter a new password if you want to change it</small>
    </div>

    <div class="mb-3">
      <label class="form-label">Photo</label>
      <input type="file" name="admin_img" class="form-control" accept="image/*">
      <?php if (!empty($admin['admin_img'])): ?>
        <div class="mt-2">
          <img src="<?= $BASE ?>/<?= htmlspecialchars($admin['admin_img']) ?>" 
               alt="Admin" style="height:80px;border:1px solid #ccc;">
        </div>
        <input type="hidden" name="existing_img" value="<?= htmlspecialchars($admin['admin_img']) ?>">
      <?php endif; ?>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Update Admin</button>
      <a href="<?= $BASE ?>/view/admins/list.php" class="btn btn-secondary">Back</a>
    </div>
  </form>
  <?php else: ?>
    <div class="alert alert-danger">Admin not found.</div>
  <?php endif; ?>
</div>

<script src="<?= $BASE ?>/js/admin-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

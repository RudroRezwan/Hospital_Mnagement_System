<?php
if (session_status() === PHP_SESSION_NONE) { 
  session_start(); 
}

require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['login'])) { 
  header("Location: " . BASE_URL . "/view/auth/login.php"); 
  exit; 
}

$BASE = BASE_URL;
$ACTIVE = 'admins';

$imageErr = $_SESSION['imageErr'] ?? '';
$msg      = $_SESSION['msg'] ?? '';
unset($_SESSION['imageErr'], $_SESSION['msg']);

include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';
?>

<div class="col-md-10 p-4">
  <h2 class="mb-3">Add Admin</h2>
  <?php if ($msg) echo $msg; ?>

  <form id="adminForm" action="<?= $BASE ?>/controller/control_admin_add.php" 
        method="POST" enctype="multipart/form-data" 
        class="col-md-6" onsubmit="return validateAdminForm();">

    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" id="a_username" name="username" class="form-control" maxlength="100">
      <span id="a_username_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" id="a_password" name="password" class="form-control" maxlength="100">
      <span id="a_password_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Confirm Password</label>
      <input type="password" id="a_confirm" name="confirm" class="form-control" maxlength="100">
      <span id="a_confirm_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label for="imageInput" class="form-label">Admin Image</label>
      <input type="file" id="admin_img" name="imageInput" class="form-control" accept="image/*">
      <span id="admin_img_error" style="color:red"></span>
      <span style="color:red;"><?= htmlspecialchars($imageErr) ?></span>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">Create Admin</button>
  </form>
</div>

<script src="<?= $BASE ?>/js/admin-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

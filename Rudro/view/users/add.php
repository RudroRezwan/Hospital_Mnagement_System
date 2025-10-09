<?php
if (session_status() === PHP_SESSION_NONE) { 
  session_start(); 
}
if (!isset($_SESSION['login'])) { 
  header("Location: ../auth/login.php"); 
  exit; 
}

$BASE = '/hm-mvc';
$imageErr = $_SESSION['imageErr'] ?? '';
$msg      = $_SESSION['msg'] ?? '';
unset($_SESSION['imageErr'], $_SESSION['msg']);

include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';
?>

<div class="col-md-10 p-4">
  <h2 class="mb-3">Add User</h2>
  <?php if ($msg) echo $msg; ?>

  <form id="userForm" action="<?= $BASE ?>/controller/control_user_add.php"
        method="POST" enctype="multipart/form-data" 
        class="col-md-8" onsubmit="return validateUserForm();">

    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" id="fullName" name="fullName" class="form-control">
      <span id="fullName_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <input type="text" id="address" name="address" class="form-control">
      <span id="address_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">City</label>
      <input type="text" id="city" name="city" class="form-control">
      <span id="city_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Gender</label>
      <input type="text" id="gender" name="gender" class="form-control">
      <span id="gender_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" id="email" name="email" class="form-control">
      <span id="email_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" id="password" name="password" class="form-control">
      <span id="password_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Contact No</label>
      <input type="number" id="contactno" name="contactno" class="form-control">
      <span id="contactno_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">User Photo</label>
      <input type="file" id="user_img" name="user_img" class="form-control" accept="image/*">
      <span id="user_img_error" style="color:red"></span>
      <span style="color:red;"><?= htmlspecialchars($imageErr) ?></span>
    </div>

    <button type="submit" class="btn btn-success">Create User</button>
  </form>
</div>

<script src="<?= $BASE ?>/js/user-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

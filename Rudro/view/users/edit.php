<?php
session_start();
if (!isset($_SESSION['login'])) { 
  header("Location: ../auth/login.php"); 
  exit; 
}

$BASE = '/hm-mvc'; 

require_once __DIR__ . '/../../model/UserModel.php';
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';

$id = intval($_GET['id'] ?? 0);
$u  = UserModel::find($id);
?>
<div class="col-md-10 p-4">
  <h2>Update User</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>
  <?php if ($u): ?>
  <form id="userEditForm" enctype="multipart/form-data" method="post" 
        action="<?= $BASE ?>/controller/control_user_update.php" 
        class="col-md-8" onsubmit="return validateUserEditForm();">

    <input type="hidden" name="id" value="<?= $u['id'] ?>">

    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input name="fullName" id="fullName" class="form-control" value="<?= htmlspecialchars($u['fullName']) ?>">
      <span id="fullName_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <input name="address" id="address" class="form-control" value="<?= htmlspecialchars($u['address']) ?>">
      <span id="address_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">City</label>
      <input name="city" id="city" class="form-control" value="<?= htmlspecialchars($u['city']) ?>">
      <span id="city_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Gender</label>
      <input name="gender" id="gender" class="form-control" value="<?= htmlspecialchars($u['gender']) ?>">
      <span id="gender_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" id="email" type="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>">
      <span id="email_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input name="password" id="password" type="text" class="form-control" value="<?= htmlspecialchars($u['password']) ?>">
      <span id="password_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Contact No</label>
      <input name="contactno" id="contactno" class="form-control" value="<?= htmlspecialchars($u['contactno']) ?>">
      <span id="contactno_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">User Photo</label>
      <input type="file" name="user_img" id="user_img" class="form-control" accept="image/*">
      <span id="user_img_error" style="color:red"></span>
      <?php if (!empty($u['user_img'])): ?>
        <div class="mt-2">
          <img src="<?= $BASE ?>/<?= htmlspecialchars($u['user_img']) ?>" alt="current" style="max-height:100px">
        </div>
        <input type="hidden" name="existing_img" value="<?= htmlspecialchars($u['user_img']) ?>">
      <?php endif; ?>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="list.php" class="btn btn-secondary">Back</a>
    </div>

  </form>
  <?php else: ?>
    <div class="alert alert-danger">User not found.</div>
  <?php endif; ?>
</div>


<script src="<?= $BASE ?>/js/user-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

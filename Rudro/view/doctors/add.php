<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../model/SpecializationModel.php';

if (!isset($_SESSION['login'])) { 
  header("Location: " . BASE_URL . "/view/auth/login.php"); 
  exit; 
}

$BASE = BASE_URL;
$ACTIVE = 'doctors';

$specs = SpecializationModel::all();

include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';
?>

<div class="col-md-10 p-4">
  <h2>Admin | Add Doctor</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>

  <form id="doctorForm" enctype="multipart/form-data" method="post" 
        action="<?= $BASE ?>/controller/control_doctor_add.php" 
        class="col-md-8" onsubmit="return validateDoctorForm();">

    <div class="mb-3">
      <label class="form-label">Specialization</label>
      <select name="specilization" id="specilization" class="form-select">
        <?php while($s = $specs->fetch_assoc()): ?>
          <option value="<?= htmlspecialchars($s['specilization']) ?>">
            <?= htmlspecialchars($s['specilization']) ?>
          </option>
        <?php endwhile; ?>
      </select>
      <span id="specilization_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Doctor Name</label>
      <input name="doctorName" id="doctorName" class="form-control">
      <span id="doctorName_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" id="address" class="form-control"></textarea>
      <span id="address_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Fees</label>
      <input name="docFees" id="docFees" class="form-control">
      <span id="docFees_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Contact No</label>
      <input name="contactno" id="contactno" class="form-control">
      <span id="contactno_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="docEmail" id="docEmail" type="email" class="form-control">
      <span id="docEmail_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input name="password" id="password" type="text" class="form-control">
      <span id="password_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Doctor Photo</label>
      <input type="file" name="doctor_img" id="doctor_img" class="form-control" accept="image/*">
      <span id="doctor_img_error" style="color:red"></span>
    </div>     

    <button class="btn btn-success">Submit</button>
  </form>
</div>

<script src="<?= $BASE ?>/js/doctor-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../model/DoctorModel.php';
require_once __DIR__ . '/../../model/SpecializationModel.php';

if (!isset($_SESSION['login'])) { 
  header("Location: " . BASE_URL . "/view/auth/login.php"); 
  exit; 
}

$BASE = BASE_URL;
$ACTIVE = 'doctors';

$id  = intval($_GET['id'] ?? 0);
$doc = DoctorModel::find($id);
$specs = SpecializationModel::all();

include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';
?>

<div class="col-md-10 p-4">
  <h2>Update Doctor</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>
  
  <?php if ($doc): ?>
  <form id="doctorEditForm" enctype="multipart/form-data" method="post" 
        action="<?= $BASE ?>/controller/control_doctor_update.php" 
        class="col-md-8" onsubmit="return validateDoctorEditForm();">

    <input type="hidden" name="id" value="<?= (int)$doc['id'] ?>">

    <div class="mb-3">
      <label class="form-label">Specialization</label>
      <select name="specilization" id="specilization" class="form-select">
        <?php while($s = $specs->fetch_assoc()): ?>
          <option value="<?= htmlspecialchars($s['specilization']) ?>" 
            <?= $doc['specilization']===$s['specilization']?'selected':'' ?>>
            <?= htmlspecialchars($s['specilization']) ?>
          </option>
        <?php endwhile; ?>
      </select>
      <span id="specilization_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Doctor Name</label>
      <input name="doctorName" id="doctorName" class="form-control" 
             value="<?= htmlspecialchars($doc['doctorName']) ?>">
      <span id="doctorName_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" id="address" class="form-control"><?= htmlspecialchars($doc['address']) ?></textarea>
      <span id="address_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Fees</label>
      <input name="docFees" id="docFees" class="form-control" 
             value="<?= htmlspecialchars($doc['docFees']) ?>">
      <span id="docFees_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Contact No</label>
      <input name="contactno" id="contactno" class="form-control" 
             value="<?= htmlspecialchars($doc['contactno']) ?>">
      <span id="contactno_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="docEmail" id="docEmail" type="email" class="form-control" 
             value="<?= htmlspecialchars($doc['docEmail']) ?>">
      <span id="docEmail_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input name="password" id="password" type="text" class="form-control" 
             value="<?= htmlspecialchars($doc['password']) ?>">
      <span id="password_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Doctor Photo</label>
      <input type="file" name="doctor_img" id="doctor_img" class="form-control" accept="image/*">
      <span id="doctor_img_error" style="color:red"></span>
      <?php if (!empty($doc['doctor_img'])): ?>
        <div class="mt-2">
          <img src="<?= $BASE ?>/<?= htmlspecialchars($doc['doctor_img']) ?>" 
               alt="current photo" style="max-height:100px; border:1px solid #ccc;">
        </div>
        <input type="hidden" name="existing_img" value="<?= htmlspecialchars($doc['doctor_img']) ?>">
      <?php endif; ?>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="<?= $BASE ?>/view/doctors/list.php" class="btn btn-secondary">Back</a>
    </div>
  </form>

  <?php else: ?>
    <div class="alert alert-danger">Doctor not found.</div>
  <?php endif; ?>
</div>

<script src="<?= $BASE ?>/js/doctor-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

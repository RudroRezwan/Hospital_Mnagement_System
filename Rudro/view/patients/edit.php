<?php
session_start();
if (!isset($_SESSION['login'])) { 
  header("Location: ../auth/login.php"); 
  exit; 
}

require_once __DIR__ . '/../../model/PatientModel.php';
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';

$BASE = '/hm-mvc';
$id = intval($_GET['id'] ?? 0);
$p  = PatientModel::find($id);
?>
<div class="col-md-10 p-4">
  <h2>Update Patient</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>
  <?php if ($p): ?>
  <form id="patientEditForm" enctype="multipart/form-data" method="post" 
        action="../../controller/control_patient_update.php" 
        class="col-md-8" onsubmit="return validatePatientEditForm();">

    <input type="hidden" name="ID" value="<?= $p['ID'] ?>">

    <div class="mb-3">
      <label class="form-label">Doctor ID</label>
      <input name="Docid" id="Docid" class="form-control" value="<?= htmlspecialchars($p['Docid']) ?>">
      <span id="Docid_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="PatientName" id="PatientName" class="form-control" value="<?= htmlspecialchars($p['PatientName']) ?>">
      <span id="PatientName_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Contact</label>
      <input name="PatientContno" id="PatientContno" class="form-control" value="<?= htmlspecialchars($p['PatientContno']) ?>">
      <span id="PatientContno_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="PatientEmail" id="PatientEmail" type="email" class="form-control" value="<?= htmlspecialchars($p['PatientEmail']) ?>">
      <span id="PatientEmail_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Gender</label>
      <input name="PatientGender" id="PatientGender" class="form-control" value="<?= htmlspecialchars($p['PatientGender']) ?>">
      <span id="PatientGender_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="PatientAdd" id="PatientAdd" class="form-control"><?= htmlspecialchars($p['PatientAdd']) ?></textarea>
      <span id="PatientAdd_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Age</label>
      <input name="PatientAge" id="PatientAge" class="form-control" value="<?= htmlspecialchars($p['PatientAge']) ?>">
      <span id="PatientAge_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Medical History</label>
      <textarea name="PatientMedhis" id="PatientMedhis" class="form-control"><?= htmlspecialchars($p['PatientMedhis']) ?></textarea>
      <span id="PatientMedhis_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Patient Photo</label>
      <input type="file" name="patient_img" id="patient_img" class="form-control" accept="image/*">
      <span id="patient_img_error" style="color:red"></span>
      <?php if (!empty($p['patient_img'])): ?>
        <div class="mt-2">
          <img src="../../<?= htmlspecialchars($p['patient_img']) ?>" alt="current" style="max-height:100px">
        </div>
        <input type="hidden" name="existing_img" value="<?= htmlspecialchars($p['patient_img']) ?>">
      <?php endif; ?>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="list.php" class="btn btn-secondary">Back</a>
    </div>

  </form>
  <?php else: ?>
    <div class="alert alert-danger">Patient not found.</div>
  <?php endif; ?>
</div>

<script src="<?= $BASE ?>/js/patient-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

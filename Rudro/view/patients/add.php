<?php
if (session_status() === PHP_SESSION_NONE) { 
  session_start(); 
}
if (!isset($_SESSION['login'])) { 
  header("Location: /hm-mvc/view/auth/login.php"); 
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
  <h2 class="mb-3">Add Patient</h2>
  <?php if ($msg) echo $msg; ?>

  <form id="patientForm" action="<?= $BASE ?>/controller/control_patient_add.php"
        method="POST" enctype="multipart/form-data" 
        class="col-md-8" onsubmit="return validatePatientForm();">

    <div class="mb-3">
      <label class="form-label">Doctor ID</label>
      <input type="number" id="Docid" name="Docid" class="form-control">
      <span id="Docid_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Patient Name</label>
      <input type="text" id="PatientName" name="PatientName" class="form-control">
      <span id="PatientName_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Contact</label>
      <input type="number" id="PatientContno" name="PatientContno" class="form-control">
      <span id="PatientContno_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" id="PatientEmail" name="PatientEmail" class="form-control">
      <span id="PatientEmail_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Gender</label>
      <input type="text" id="PatientGender" name="PatientGender" class="form-control">
      <span id="PatientGender_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea id="PatientAdd" name="PatientAdd" class="form-control"></textarea>
      <span id="PatientAdd_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Age</label>
      <input type="text" id="PatientAge" name="PatientAge" class="form-control">
      <span id="PatientAge_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Medical History</label>
      <textarea id="PatientMedhis" name="PatientMedhis" class="form-control"></textarea>
      <span id="PatientMedhis_error" style="color:red"></span>
    </div>

    <div class="mb-3">
      <label class="form-label">Patient Photo</label>
      <input type="file" id="patient_img" name="patient_img" class="form-control" accept="image/*">
      <span id="patient_img_error" style="color:red"></span>
      <span style="color:red;"><?= htmlspecialchars($imageErr) ?></span>
    </div>

    <button type="submit" class="btn btn-success">Create Patient</button>
  </form>
</div>

<script src="<?= $BASE ?>/js/patient-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

<?php
session_start();
if (!isset($_SESSION['login'])) { 
  header("Location: ../auth/login.php"); 
  exit; 
}

$BASE = '/hm-mvc';
require_once __DIR__ . '/../../model/SpecializationModel.php';
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';

$id = intval($_GET['id'] ?? 0); 
$spec = SpecializationModel::find($id);
?>
<div class="col-md-10 p-4">
  <h2>Update Specialization</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>
  <?php if ($spec): ?>
  <form id="specializationEditForm" method="post" 
        action="<?= $BASE ?>/controller/control_spec_update.php" 
        class="col-md-6" onsubmit="return validateSpecializationEditForm();">

    <input type="hidden" name="id" value="<?= $spec['id'] ?>">

    <div class="mb-3">
      <label class="form-label">Specialization</label>
      <input name="specilization" id="specilization" 
             class="form-control" 
             value="<?= htmlspecialchars($spec['specilization']) ?>">
      <span id="specilization_error" style="color:red"></span>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="list.php" class="btn btn-secondary">Back</a>
    </div>

  </form>
  <?php else: ?>
    <div class="alert alert-danger">Not found.</div>
  <?php endif; ?>
</div>

<script src="<?= $BASE ?>/js/specialization-edit-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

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

$specs = SpecializationModel::all();
?>
<div class="col-md-10 p-4">
  <h2>Doctor Specialization</h2>
  
  <?php if (!empty($_SESSION['msg'])): ?>
    <div class="mb-3">
      <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
    </div>
  <?php endif; ?>

  <form id="specializationForm" class="row g-2 mb-4" method="post" 
        action="<?= $BASE ?>/controller/control_spec_add.php"
        onsubmit="return validateSpecializationForm();">

    <div class="col-auto">
      <input type="text" class="form-control" 
             name="specilization" id="specilization" 
             placeholder="New Specialization">
      <span id="specilization_error" style="color:red"></span>
    </div>

    <div class="col-auto">
      <button type="submit" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add
      </button>
    </div>
  </form>

  <table class="table table-bordered table-striped">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Specialization</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $i = 1; while ($s = $specs->fetch_assoc()): ?>
      <tr>
        <td><?= $i++; ?></td>
        <td><?= htmlspecialchars($s['specilization']) ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="./edit.php?id=<?= $s['id'] ?>">
            <i class="bi bi-pencil-square"></i> Edit
          </a>
          <a class="btn btn-sm btn-outline-danger" 
             href="<?= $BASE ?>/controller/control_spec_delete.php?id=<?= $s['id'] ?>" 
             onclick="return confirm('Are you sure you want to delete this specialization?');">
            <i class="bi bi-trash"></i> Delete
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script src="<?= $BASE ?>/js/specialization-validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>

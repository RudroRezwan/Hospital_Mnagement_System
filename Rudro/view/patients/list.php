<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }

$BASE = '/hm-mvc'; 
require_once __DIR__ . '/../../model/PatientModel.php';
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';

$rows = PatientModel::all();
?>
<div class="col-md-10 p-4">
  <h2>Manage Patients</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>
  <table class="table table-bordered align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Gender</th>
        <th>Address</th>
        <th>Age</th>
        <th>Photo</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=1; while($p=$rows->fetch_assoc()): ?>
        <tr>
          <td><?= $i++; ?></td>
          <td><?= htmlspecialchars($p['PatientName']) ?></td>
          <td><?= htmlspecialchars($p['PatientContno']) ?></td>
          <td><?= htmlspecialchars($p['PatientEmail']) ?></td>
          <td><?= htmlspecialchars($p['PatientGender']) ?></td>
          <td><?= htmlspecialchars($p['PatientAdd']) ?></td>
          <td><?= htmlspecialchars($p['PatientAge']) ?></td>
          <td style="width:80px;">
            <?php if (!empty($p['patient_img'])): ?>
              <img
                src="<?= $BASE ?>/<?= htmlspecialchars($p['patient_img']) ?>"
                alt="Patient <?= htmlspecialchars($p['PatientName']) ?> photo"
                style="height:60px;width:60px;object-fit:cover;border-radius:8px;border:1px solid #e5e5e5;"
                onerror="this.style.display='none';"
              >
            <?php else: ?>
              <span class="badge bg-secondary">No image</span>
            <?php endif; ?>
          </td>
          <td>
            <a class="btn btn-sm btn-primary" href="./edit.php?id=<?= $p['ID'] ?>">
              <i class="bi bi-pencil-square"></i> Edit
            </a>
            <a class="btn btn-sm btn-outline-danger"
               href="<?= $BASE ?>/controller/control_patient_delete.php?id=<?= $p['ID'] ?>"
               onclick="return confirm('Delete?')">
               <i class="bi bi-trash"></i> Delete
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

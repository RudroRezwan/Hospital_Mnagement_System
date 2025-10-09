<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../model/DoctorModel.php';

if (!isset($_SESSION['login'])) { 
  header("Location: " . BASE_URL . "/view/auth/login.php"); 
  exit; 
}

$BASE   = BASE_URL;
$ACTIVE = 'doctors';

$doctors = DoctorModel::all();

include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';
?>
<div class="col-md-10 p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Manage Doctors</h2>
    <a class="btn btn-success" href="<?= $BASE ?>/view/doctors/add.php">
      <i class="bi bi-person-plus me-1"></i> Add Doctor
    </a>
  </div>

  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Specialization</th>
          <th>Name</th>
          <th>Address</th>
          <th>Fees</th>
          <th>Contact</th>
          <th>Email</th>
          <th>Photo</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; while ($d = $doctors->fetch_assoc()): ?>
        <tr>
          <td><?= $i++; ?></td>
          <td><?= htmlspecialchars($d['specilization']) ?></td>
          <td><?= htmlspecialchars($d['doctorName']) ?></td>
          <td><?= htmlspecialchars($d['address']) ?></td>
          <td><?= htmlspecialchars($d['docFees']) ?></td>
          <td><?= htmlspecialchars($d['contactno']) ?></td>
          <td><?= htmlspecialchars($d['docEmail']) ?></td>
          <td style="width:80px;">
            <?php if (!empty($d['doctor_img'])): ?>
              <img
                src="<?= $BASE ?>/<?= htmlspecialchars($d['doctor_img']) ?>"
                alt="Dr. <?= htmlspecialchars($d['doctorName']) ?> photo"
                style="height:60px;width:60px;object-fit:cover;border-radius:8px;border:1px solid #e5e5e5;"
                onerror="this.style.display='none';"
              >
            <?php else: ?>
              <span class="badge bg-secondary">No image</span>
            <?php endif; ?>
          </td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-primary" 
               href="<?= $BASE ?>/view/doctors/edit.php?id=<?= (int)$d['id'] ?>">
               <i class="bi bi-pencil-square"></i> Edit
            </a>
            <a class="btn btn-sm btn-outline-danger" 
               href="<?= $BASE ?>/controller/control_doctor_delete.php?id=<?= (int)$d['id'] ?>"
               onclick="return confirm('Delete this doctor?')">
               <i class="bi bi-trash"></i> Delete
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

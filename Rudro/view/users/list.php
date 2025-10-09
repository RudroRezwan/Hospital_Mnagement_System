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

$rows = UserModel::all();
?>
<div class="col-md-10 p-4">
  <h2>Manage Users</h2>
  <?php if (!empty($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>
  <table class="table table-bordered align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Address</th>
        <th>City</th>
        <th>Gender</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Photo</th> 
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=1; while($u=$rows->fetch_assoc()): ?>
      <tr>
        <td><?= $i++; ?></td>
        <td><?= htmlspecialchars($u['fullName']) ?></td>
        <td><?= htmlspecialchars($u['address']) ?></td>
        <td><?= htmlspecialchars($u['city']) ?></td>
        <td><?= htmlspecialchars($u['gender']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['contactno']) ?></td>
        <td style="width:80px;">
          <?php if (!empty($u['user_img'])): ?>
            <img
              src="<?= $BASE ?>/<?= htmlspecialchars($u['user_img']) ?>"
              alt="User <?= htmlspecialchars($u['fullName']) ?> photo"
              style="height:60px;width:60px;object-fit:cover;border-radius:8px;border:1px solid #e5e5e5;"
              onerror="this.style.display='none';"
            >
          <?php else: ?>
            <span class="badge bg-secondary">No image</span>
          <?php endif; ?>
        </td>
        <td>
          <a class="btn btn-sm btn-primary" href="./edit.php?id=<?= (int)$u['id'] ?>">
            <i class="bi bi-pencil-square"></i> Edit
          </a>
          <a class="btn btn-sm btn-outline-danger"
             href="<?= $BASE ?>/controller/control_user_delete.php?id=<?= (int)$u['id'] ?>"
             onclick="return confirm('Delete this user?')">
            <i class="bi bi-trash"></i> Delete
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

<?php
session_start();
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

$msg = "";
$uid = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;

if (isset($_POST['submit']) && $uid > 0) {
    $fname   = trim($_POST['fname'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city    = trim($_POST['city'] ?? '');
    $gender  = trim($_POST['gender'] ?? '');

    if ($stmt = mysqli_prepare($con, "UPDATE `user` SET fullName = ?, address = ?, city = ?, gender = ? WHERE id = ?")) {
        mysqli_stmt_bind_param($stmt, "ssssi", $fname, $address, $city, $gender, $uid);
        if (mysqli_stmt_execute($stmt)) { $msg = "Your profile was updated successfully."; }
        mysqli_stmt_close($stmt);
    }
}

$user = [
  'fullName' => 'User',
  'address'  => '',
  'city'     => '',
  'gender'   => '',
  'email'    => ''
];

if ($uid > 0) {
    if ($stmt = mysqli_prepare($con, "SELECT fullName, address, city, gender, email FROM `user` WHERE id = ? LIMIT 1")) {
        mysqli_stmt_bind_param($stmt, "i", $uid);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && ($row = mysqli_fetch_assoc($res))) { $user = $row; }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>User | Edit Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{
      --ink:#2c3e50; --muted:#6b7280; --panel:#fff; --page:#f4f4f4; --border:#e5e7eb;
      --shadow:0 4px 8px rgba(0,0,0,.1); --btn:#2c3e50; --btn-hover:#1a242f;
      --btn-sec:#ffffff; --btn-sec-br:#cbd5e1; --btn-sec-text:#111827; --btn-sec-hover:#f3f4f6;
      --field:#ffffff; --success:#16a34a; --success-bg:#ecfdf5; --success-br:#a7f3d0;
    }
    *{ box-sizing:border-box; }
    body{ font-family: Arial, sans-serif; margin:0; padding:0; background:var(--page); color:#111; }
    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }
    .main-content{ flex:1; overflow:auto; padding:20px; }
    #page-title{ margin-bottom:16px; }
    .mainTitle{ color:#333; margin:0 0 8px; }
    .breadcrumb{ margin:6px 0 0; padding:0; list-style:none; display:flex; gap:8px; color:var(--muted); font-size:13px; }
    .breadcrumb li::after{ content:"/"; margin:0 6px; color:#c4c7cb; }
    .breadcrumb li:last-child::after{ content:""; }
    .card{ background:var(--panel); border-radius:10px; padding:20px; box-shadow:var(--shadow); max-width:840px; }
    .panel-title{ margin:0 0 12px; color:var(--ink); font-weight:700; }
    .subhead{ margin:0 0 6px; color:#374151; }
    .alert-success{ background:var(--success-bg); color:var(--success); border:1px solid var(--success-br); padding:10px 12px; border-radius:8px; margin:0 0 14px; font-weight:600; }
    form .form-group{ margin-bottom:14px; }
    label{ display:block; font-size:14px; color:#374151; margin:0 0 6px; }
    .form-control{ width:100%; background:var(--field); border:1px solid var(--border); border-radius:8px; padding:10px 12px; font-size:14px; color:#111; outline:none; }
    .form-control:focus{ border-color:#b7c1d1; box-shadow:0 0 0 3px rgba(60,120,255,0.08); }
    textarea.form-control{ min-height:96px; resize:vertical; }
    .btn{ display:inline-block; padding:10px 14px; border-radius:8px; text-decoration:none; font-size:14px; line-height:1; cursor:pointer; border:none; }
    .btn-primary{ background:var(--btn); color:#fff; }
    .btn-primary:hover{ background:var(--btn-hover); }
    .btn-secondary{ background:var(--btn-sec); color:var(--btn-sec-text); border:1px solid var(--btn-sec-br); }
    .btn-secondary:hover{ background:var(--btn-sec-hover); }
    .actions{ display:flex; gap:10px; align-items:center; margin-top:6px; flex-wrap:wrap; }
    .row{ display:flex; flex-wrap:wrap; gap:12px; }
    .col-12{ flex:1 1 100%; }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <aside class="sidebar">
      <?php include('../include/sidebar.php'); ?>
    </aside>

    <div class="main-shell">
      <?php include('../include/header.php'); ?>

      <div class="main-content">
        <section id="page-title">
          <div class="row">
            <div class="col-12">
              <h1 class="mainTitle">User | Edit Profile</h1>
              <ol class="breadcrumb">
                <li><span>User</span></li>
                <li class="active"><span>Edit Profile</span></li>
              </ol>
            </div>
          </div>
        </section>

        <div class="card">
          <?php if (!empty($msg)): ?>
            <div class="alert-success"><?php echo htmlspecialchars($msg); ?></div>
          <?php endif; ?>

          <h5 class="panel-title">Edit Profile</h5>

          <h4 class="subhead"><?php echo htmlspecialchars($user['fullName']); ?>'s Profile</h4>
          <hr style="border:none; border-top:1px solid var(--border); margin:10px 0 16px;" />

          <form role="form" name="edit" method="post">
            <div class="form-group">
              <label for="fname">User Name</label>
              <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($user['fullName']); ?>">
            </div>

            <div class="form-group">
              <label for="address">Address</label>
              <textarea name="address" class="form-control"><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>

            <div class="form-group">
              <label for="city">City</label>
              <input type="text" name="city" class="form-control" required value="<?php echo htmlspecialchars($user['city']); ?>">
            </div>

            <div class="form-group">
              <label for="gender">Gender</label>
              <select name="gender" class="form-control" required>
                <?php $g = strtolower(trim($user['gender'])); ?>
                <option value="" <?php echo $g===''?'selected':''; ?>>Select gender</option>
                <option value="male" <?php echo $g==='male'?'selected':''; ?>>Male</option>
                <option value="female" <?php echo $g==='female'?'selected':''; ?>>Female</option>
                <option value="other" <?php echo $g==='other'?'selected':''; ?>>Other</option>
              </select>
            </div>

            <div class="form-group">
              <label for="uemail">User Email</label>
              <input type="email" name="uemail" class="form-control" readonly value="<?php echo htmlspecialchars($user['email']); ?>">
            </div>
            
            <div class="actions">
              <button type="submit" name="submit" class="btn btn-primary">Update</button>
              <a href="change-emaild.php" class="btn btn-secondary">Update Email</a>
            </div>
          </form>
        </div>

      </div>

      <?php include('../include/footer.php'); ?>
    </div>
  </div>
</body>
</html>

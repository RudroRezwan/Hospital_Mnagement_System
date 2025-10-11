<?php
session_start();
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

date_default_timezone_set('Asia/Dhaka');

if (isset($_POST['submit'])) {
    $uid   = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
    $cpass = $_POST['cpass'] ?? '';
    $npass = $_POST['npass'] ?? '';

    if ($uid > 0 && $cpass !== '' && $npass !== '') {
        // Verify current password
        if ($stmt = mysqli_prepare($con, "SELECT 1 FROM `user` WHERE id = ? AND password = ? LIMIT 1")) {
            $c_hash = md5($cpass);
            mysqli_stmt_bind_param($stmt, "is", $uid, $c_hash);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $ok  = mysqli_fetch_row($res);
            mysqli_stmt_close($stmt);

            if ($ok) {
                // Update to new password
                if ($up = mysqli_prepare($con, "UPDATE `user` SET password = ? WHERE id = ?")) {
                    $n_hash = md5($npass);
                    mysqli_stmt_bind_param($up, "si", $n_hash, $uid);
                    mysqli_stmt_execute($up);
                    mysqli_stmt_close($up);
                    $_SESSION['msg1'] = "Password Changed Successfully !!";
                } else {
                    $_SESSION['msg1'] = "Server error. Please try again.";
                }
            } else {
                $_SESSION['msg1'] = "Old Password not match !!";
            }
        } else {
            $_SESSION['msg1'] = "Server error. Please try again.";
        }
    } else {
        $_SESSION['msg1'] = "Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Change your Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <style>
    :root{
      --ink:#2c3e50;
      --muted:#6b7280;
      --panel:#fff;
      --page:#f4f4f4;
      --border:#e5e7eb;
      --shadow:0 4px 8px rgba(0,0,0,.1);
      --btn:#2c3e50;
      --btn-hover:#1a242f;
      --field:#ffffff;
      --danger:#b91c1c;
      --danger-bg:#fef2f2;
      --danger-br:#fecaca;
      --success:#16a34a;
      --success-bg:#ecfdf5;
      --success-br:#a7f3d0;
    }
    *{ box-sizing:border-box; }
    body{ font-family: Arial, sans-serif; margin:0; padding:0; background:var(--page); color:#111; }

    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }

    .main-content{ flex:1; overflow:auto; padding:20px; }
    #page-title{ margin-bottom:16px; }
    .mainTitle{ color:#333; margin:0 0 8px; }
    .breadcrumb{
      margin:6px 0 0; padding:0; list-style:none; display:flex; gap:8px; color:var(--muted); font-size:13px;
    }
    .breadcrumb li::after{ content:"/"; margin:0 6px; color:#c4c7cb; }
    .breadcrumb li:last-child::after{ content:""; }

    .card{
      background:var(--panel); border-radius:10px; padding:20px;
      box-shadow:var(--shadow); transition:transform .2s ease; max-width:760px;
    }
    .card:hover{ transform:translateY(-2px); }
    .panel-title{ margin:0 0 12px; color:var(--ink); font-weight:700; }

    .alert{
      padding:10px 12px; border-radius:8px; margin:0 0 14px; font-size:14px; font-weight:600;
      border:1px solid transparent;
    }
    .alert-success{ background:var(--success-bg); color:var(--success); border-color:var(--success-br); }
    .alert-danger{ background:var(--danger-bg); color:var(--danger); border-color:var(--danger-br); }

    form .form-group{ margin-bottom:14px; }
    label{ display:block; font-size:14px; color:#374151; margin:0 0 6px; }
    .form-control{
      width:100%; background:var(--field);
      border:1px solid var(--border); border-radius:8px;
      padding:10px 12px; font-size:14px; color:#111; outline:none;
    }
    .form-control:focus{
      border-color:#b7c1d1; box-shadow:0 0 0 3px rgba(60,120,255,0.08);
    }

    .btn{
      display:inline-block; padding:10px 14px; border-radius:8px;
      text-decoration:none; font-size:14px; line-height:1; cursor:pointer; border:none;
    }
    .btn-primary{ background:var(--btn); color:#fff; }
    .btn-primary:hover{ background:var(--btn-hover); }

    .row{ display:flex; flex-wrap:wrap; gap:12px; }
    .col-12{ flex:1 1 100%; }
  </style>

  <script>
    function valid() {
      const f = document.chngpwd;
      if (!f.cpass.value.trim()) { alert("Current Password field is empty !!"); f.cpass.focus(); return false; }
      if (!f.npass.value.trim()) { alert("New Password field is empty !!");     f.npass.focus(); return false; }
      if (!f.cfpass.value.trim()){ alert("Confirm Password field is empty !!"); f.cfpass.focus(); return false; }
      if (f.npass.value !== f.cfpass.value) {
        alert("Password and Confirm Password field do not match !!");
        f.cfpass.focus();
        return false;
      }
      return true;
    }
  </script>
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
              <h1 class="mainTitle">Change Password</h1>
              <ol class="breadcrumb">
                <li><span>Profile</span></li>
                <li class="active"><span>Change Password</span></li>
              </ol>
            </div>
          </div>
        </section>

        <div class="card">
          <?php if (!empty($_SESSION['msg1'])): ?>
            <?php $isSuccess = (stripos($_SESSION['msg1'], 'success') !== false); ?>
            <div class="alert <?php echo $isSuccess ? 'alert-success' : 'alert-danger'; ?>">
              <?php echo htmlentities($_SESSION['msg1']); ?>
            </div>
            <?php $_SESSION['msg1'] = ""; ?>
          <?php endif; ?>

          <h5 class="panel-title">Change Password</h5>

          <form role="form" name="chngpwd" method="post" onsubmit="return valid();">
            <div class="form-group">
              <label>Current Password</label>
              <input type="password" name="cpass" class="form-control" placeholder="Enter Current Password">
            </div>
            <div class="form-group">
              <label>New Password</label>
              <input type="password" name="npass" class="form-control" placeholder="New Password">
            </div>
            <div class="form-group">
              <label>Confirm Password</label>
              <input type="password" name="cfpass" class="form-control" placeholder="Confirm Password">
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>

      </div>

      <?php include('../include/footer.php'); ?>
    </div>
  </div>
</body>
</html>

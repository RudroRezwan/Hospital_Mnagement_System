<?php
session_start();
error_reporting(0);
include('../include/config.php');

if (isset($_POST['submit'])) {
    $name  = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name !== '' && $email !== '' && ($stmt = mysqli_prepare($con, "SELECT id FROM `user` WHERE fullName = ? AND email = ? LIMIT 1"))) {
        mysqli_stmt_bind_param($stmt, "ss", $name, $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($row) {
            $_SESSION['name']  = $name;
            $_SESSION['email'] = $email;
            header('Location: reset-password.php');
            exit();
        } else {
            echo "<script>alert('Invalid details. Please try with valid details');</script>";
            echo "<script>window.location.href='forgot-password.php'</script>";
            exit();
        }
    } else {
        echo "<script>alert('Please fill all fields.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Patient | Password Recovery</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{
      --page:#f4f4f4; --panel:#fff; --border:#e5e7eb; --ink:#2c3e50; --muted:#6b7280;
      --shadow:0 8px 20px rgba(0,0,0,.08); --btn:#2c3e50; --btn-hover:#1a242f; --info:#2563eb;
    }
    *{ box-sizing:border-box; } html,body{ height:100%; }
    body{ margin:0; font-family: Arial, sans-serif; background:var(--page); color:#111;
          display:flex; align-items:center; justify-content:center; padding:20px; }
    .login-shell{ width:100%; max-width:460px; }
    .card{ background:var(--panel); border:1px solid var(--border); border-radius:12px; box-shadow:var(--shadow); padding:22px; }
    .legend{ margin:0 0 8px; color:var(--ink); font-size:18px; font-weight:700; text-align:center; }
    .subtext{ margin:0 0 14px; color:var(--muted); font-size:14px; text-align:center; }
    .form-group{ margin-bottom:12px; } label{ display:block; font-size:14px; color:#374151; margin:0 0 6px; }
    .form-control{ width:100%; border:1px solid var(--border); border-radius:8px; padding:10px 12px; font-size:14px; outline:none; background:#fff; }
    .form-control:focus{ border-color:#b7c1d1; box-shadow:0 0 0 3px rgba(60,120,255,0.08); }
    .btn{ display:inline-block; padding:10px 14px; border-radius:8px; border:none; background:var(--btn); color:#fff; cursor:pointer; font-size:14px; text-decoration:none; }
    .btn:hover{ background:var(--btn-hover); }
    .btn-secondary{ background:#fff; color:#111; border:1px solid var(--border); }
    .btn-secondary:hover{ background:#f3f4f6; }
    .actions{ margin-top:14px; display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
    .footer{ margin-top:12px; text-align:center; font-size:13px; color:var(--muted); }
    .link{ color:var(--info); text-decoration:none; }
    .link:hover{ text-decoration:underline; }
    .brandline{ margin-top:8px; font-weight:700; text-transform:uppercase; color:var(--ink); }
  </style>
</head>
<body>
  <div class="login-shell">
    <div class="card">
      <form method="post">
        <p class="legend">Patient Password Recovery</p>
        <p class="subtext">Please enter your valid information to recover your password.</p>

        <div class="form-group">
          <label for="fullname">Registered Full Name</label>
          <input type="text" class="form-control" name="fullname" id="fullname" placeholder="Registered Full Name" required>
        </div>

        <div class="form-group">
          <label for="email">Registered Email</label>
          <input type="email" class="form-control" name="email" id="email" placeholder="Registered Email" required>
        </div>

        <div class="actions">
          <a href="../Controller/user-login.php" class="btn btn-secondary">Back to Login</a>
          <button type="submit" class="btn" name="submit">Reset</button>
        </div>

        <div class="footer">
          <div>Already have an account? <a class="link" href="../Controller/user-login.php">Log in</a></div>
          <div class="brandline">Hospital Management System</div>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

<?php
session_start();
include('../include/config.php');

if (!isset($_SESSION['name'], $_SESSION['email'])) {
    header('Location: forgot-password.php');
    exit();
}

if (isset($_POST['change'])) {
    $name  = $_SESSION['name'];
    $email = $_SESSION['email'];
    $pass  = $_POST['password'] ?? '';

    if ($pass !== '') {
        $hash = md5($pass);

        if ($stmt = mysqli_prepare($con, "UPDATE `user` SET password = ? WHERE fullName = ? AND email = ?")) {
            mysqli_stmt_bind_param($stmt, "sss", $hash, $name, $email);
            mysqli_stmt_execute($stmt);
            $ok = mysqli_stmt_affected_rows($stmt) > 0;
            mysqli_stmt_close($stmt);

            if ($ok) {
                echo "<script>alert('Password successfully updated.');</script>";
                // Optional: clear the recovery session values
                unset($_SESSION['name'], $_SESSION['email']);
                echo "<script>window.location.href='../Controller/user-login.php'</script>";
                exit();
            } else {
                echo "<script>alert('Could not update password. Verify your details and try again.');</script>";
            }
        } else {
            echo "<script>alert('Server error. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Please enter a new password.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Password Reset</title>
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
    .footer{ margin-top:12px; text-align:center; font-size:13px; color:#6b7280; }
    .link{ color:#2563eb; text-decoration:none; }
    .link:hover{ text-decoration:underline; }
    .brandline{ margin-top:8px; font-weight:700; text-transform:uppercase; color:var(--ink); }
  </style>
  <script>
    function valid() {
      const f = document.passwordreset;
      if (f.password.value !== f.password_again.value) {
        alert("Password and Confirm Password Field do not match !!");
        f.password_again.focus();
        return false;
      }
      return true;
    }
  </script>
</head>
<body>
  <div class="login-shell">
    <div class="card">
      <form name="passwordreset" method="post" onsubmit="return valid();">
        <p class="legend">Patient Reset Password</p>
        <p class="subtext">Please set your new password.</p>

        <div class="form-group">
          <label for="password">New Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        </div>

        <div class="form-group">
          <label for="password_again">Confirm New Password</label>
          <input type="password" class="form-control" id="password_again" name="password_again" placeholder="Password again" required>
        </div>

        <div class="actions">
          <a href="../Controller/user-login.php" class="btn btn-secondary">Back to Login</a>
          <button type="submit" class="btn" name="change">Change</button>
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

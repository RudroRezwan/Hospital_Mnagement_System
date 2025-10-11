<?php
session_start();
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

include('../include/config.php');


mysqli_query($con, "
  CREATE TABLE IF NOT EXISTS `userlog` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `uid` INT(11) DEFAULT NULL,
    `username` VARCHAR(100) NOT NULL,
    `userip` VARCHAR(45) NOT NULL,
    `status` TINYINT(1) NOT NULL DEFAULT 0,
    `login_time` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_userlog_uid` (`uid`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
");


if (isset($_POST['submit'])) {

    $puname = $_POST['username'] ?? '';
    $ppwd   = md5($_POST['password'] ?? '');

   
    $sql = "SELECT id, email FROM `user` WHERE email = ? AND password = ? LIMIT 1";

    if ($stmt = mysqli_prepare($con, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $puname, $ppwd);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($res && mysqli_num_rows($res) > 0) {
           
            $row = mysqli_fetch_assoc($res);

            $_SESSION['login'] = $row['email'];
            $_SESSION['id']    = (int)$row['id'];

            $pid    = (int)$row['id'];
            $uip    = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $status = 1;

           
            if ($log = mysqli_prepare($con, "INSERT INTO userlog (uid, username, userip, status) VALUES (?, ?, ?, ?)")) {
                mysqli_stmt_bind_param($log, "issi", $pid, $puname, $uip, $status);
                mysqli_stmt_execute($log);
                mysqli_stmt_close($log);
            }

            mysqli_stmt_close($stmt);
            header("Location: ../View/dashboard.php");
            exit();

        } else {
            
            $_SESSION['login']  = $puname;
            $uip    = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $status = 0;

            if ($log = mysqli_prepare($con, "INSERT INTO userlog (username, userip, status) VALUES (?, ?, ?)")) {
                mysqli_stmt_bind_param($log, "ssi", $puname, $uip, $status);
                mysqli_stmt_execute($log);
                mysqli_stmt_close($log);
            }

            $_SESSION['errmsg'] = "Invalid username or password";
            mysqli_stmt_close($stmt);
            header("Location: user-login.php");
            exit();
        }
    } else {
        $_SESSION['errmsg'] = "Server error. Please try again.";
        header("Location: user-login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Patient Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{
      --page:#f4f4f4; --panel:#fff; --border:#e5e7eb; --ink:#2c3e50;
      --muted:#6b7280; --shadow:0 8px 20px rgba(0,0,0,.08);
      --btn:#2c3e50; --btn-hover:#1a242f;
      --danger:#b91c1c; --danger-bg:#fef2f2; --danger-br:#fecaca;
    }
    *{ box-sizing:border-box; } html,body{ height:100%; }
    body{ margin:0; font-family:Arial, sans-serif; background:var(--page); color:#111;
          display:flex; align-items:center; justify-content:center; padding:20px; }
    .login-shell{ width:100%; max-width:420px; }
    .brand{ text-align:center; margin-bottom:16px; }
    .brand a{ text-decoration:none; color:inherit; }
    .brand h2{ margin:0; color:var(--ink); }
    .card{ background:var(--panel); border:1px solid var(--border); border-radius:12px;
           box-shadow:var(--shadow); padding:22px; }
    .legend{ margin:0 0 8px; color:var(--ink); font-size:18px; font-weight:700; text-align:center; }
    .subtext{ margin:0 0 14px; color:var(--muted); font-size:14px; text-align:center; }
    .alert{ border:1px solid var(--danger-br); background:var(--danger-bg); color:var(--danger);
            padding:10px 12px; border-radius:8px; font-size:14px; margin-bottom:12px; text-align:center; }
    .form-group{ margin-bottom:12px; } label{ display:block; font-size:14px; color:#374151; margin:0 0 6px; }
    .form-control{ width:100%; border:1px solid var(--border); border-radius:8px;
                   padding:10px 12px; font-size:14px; outline:none; background:#fff; }
    .form-control:focus{ border-color:#b7c1d1; box-shadow:0 0 0 3px rgba(60,120,255,0.08); }
    .row-between{ display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:4px; }
    .link{ font-size:13px; color:#2563eb; text-decoration:none; } .link:hover{ text-decoration:underline; }
    .actions{ margin-top:14px; display:flex; justify-content:flex-end; }
    .btn{ display:inline-block; padding:10px 14px; border-radius:8px; border:none;
          background:var(--btn); color:#fff; cursor:pointer; font-size:14px; }
    .btn:hover{ background:var(--btn-hover); }
    .footer{ margin-top:12px; text-align:center; font-size:13px; color:var(--muted); }
    .footer .brandline{ margin-top:8px; font-weight:700; text-transform:uppercase; color:var(--ink); }
  </style>
</head>
<body>
  <div class="login-shell">
    <div class="brand">
      <a href="../../index.php"><h2>💊 | Patient Login</h2></a>
    </div>

    <div class="card">
      <form method="post" action="">
        <p class="legend">Sign in to your account</p>
        <p class="subtext">Please enter your email and password to log in.</p>

        <?php if (!empty($_SESSION['errmsg'])): ?>
          <div class="alert"><?php echo htmlentities($_SESSION['errmsg']); ?></div>
          <?php $_SESSION['errmsg'] = ""; ?>
        <?php endif; ?>

        <div class="form-group">
          <label for="username">Email</label>
          <input type="email" class="form-control" name="username" id="username" placeholder="Email" required>
        </div>

        <div class="form-group">
          <div class="row-between">
            <label for="password" style="margin:0;">Password</label>
            <a class="link" href="../View/forgot-password.php">Forgot password?</a>
          </div>
          <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
        </div>

        <div class="actions">
          <button type="submit" class="btn" name="submit">Login</button>
        </div>

        <div class="footer">
          <div>Don't have an account yet? <a class="link" href="../View/registration.php">Create an account</a></div>
          <div class="brandline">Hospital Management System</div>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

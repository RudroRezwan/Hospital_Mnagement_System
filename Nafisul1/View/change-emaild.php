<?php
session_start();
error_reporting(0);
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

$msg = "";
if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $sql   = mysqli_query($con, "UPDATE users SET email='$email' WHERE id='" . mysqli_real_escape_string($con, $_SESSION['id']) . "'");
    if ($sql) {
        $msg = "Your email updated Successfully";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>User | Change Email</title>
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

    .alert-success{
      background:var(--success-bg); color:var(--success);
      border:1px solid var(--success-br); padding:10px 12px; border-radius:8px;
      margin:0 0 14px; font-weight:600; font-size:14px;
    }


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
    .status{ display:block; margin-top:6px; font-size:12px; color:#6b7280; min-height:16px; }


    .btn{
      display:inline-block; padding:10px 14px; border-radius:8px;
      text-decoration:none; font-size:14px; line-height:1; cursor:pointer; border:none;
    }
    .btn-primary{ background:var(--btn); color:#fff; }
    .btn-primary:hover{ background:var(--btn-hover); }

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
              <h1 class="mainTitle">User | Change Email</h1>
              <ol class="breadcrumb">
                <li><span>User</span></li>
                <li class="active"><span>Change Email</span></li>
              </ol>
            </div>
          </div>
        </section>

        <div class="card">
          <?php if (!empty($msg)): ?>
            <div class="alert-success"><?php echo htmlentities($msg); ?></div>
          <?php endif; ?>

          <h5 class="panel-title">Change Email</h5>

          <form name="registration" id="updatemail" method="post">
            <div class="form-group">
              <label for="email">User Email</label>
              <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
              <span id="user-availability-status1" class="status"></span>
            </div>
            <button type="submit" name="submit" id="submit" class="btn btn-primary">Update</button>
          </form>
        </div>

      </div>

      <?php include('../include/footer.php'); ?>
    </div>
  </div>

  <script>
    (function(){
      const emailInput = document.getElementById('email');
      const statusSpan = document.getElementById('user-availability-status1');

      async function userAvailability() {
        const email = (emailInput.value || '').trim();
        if (!email) { statusSpan.textContent = ''; return; }

        try {
          
          const body = 'email=' + encodeURIComponent(email);
          const res  = await fetch('../Model/check_availability.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body
          });

          const text = await res.text();
         
          statusSpan.innerHTML = text;
        } catch (err) {
          console.error(err);
          statusSpan.textContent = 'Could not check email right now.';
        }
      }

      emailInput.addEventListener('blur', userAvailability);
    })();
  </script>
</body>
</html>

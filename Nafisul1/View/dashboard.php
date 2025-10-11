<?php
session_start();
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

$uid = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
$userName = 'User';

if ($uid > 0) {
    if ($stmt = mysqli_prepare($con, "SELECT fullName FROM `user` WHERE id = ? LIMIT 1")) {
        mysqli_stmt_bind_param($stmt, "i", $uid);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $userName = $row['fullName'] ?: $userName;
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>User | Dashboard</title>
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
      --primary:#895bb7; 
      --sidebar-w:240px;
      --header-h:56px;
    }
    *{ box-sizing:border-box; }
    body{ font-family: Arial, sans-serif; margin:0; padding:0; background:var(--page); color:#111; }
    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }
    .sidebar{
      width:var(--sidebar-w);
      background:#ffffff;
      border-right:1px solid var(--border);
      padding:10px;
      overflow:auto;
    }
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }
    .header-spacer{ height:var(--header-h); }
    .main-content{ flex:1; overflow:auto; padding:20px; }
    #page-title{ margin-bottom:16px; }
    .mainTitle{ color:#333; margin:0 0 8px; }
    .breadcrumb{
      margin:6px 0 0; padding:0; list-style:none; display:flex; gap:8px; color:var(--muted); font-size:13px;
    }
    .breadcrumb li::after{ content:"/"; margin:0 6px; color:#c4c7cb; }
    .breadcrumb li:last-child::after{ content:""; }
    .cards{
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap:16px;
    }
    .card{
      background:var(--panel);
      border-radius:12px;
      padding:20px;
      box-shadow:var(--shadow);
      border:1px solid var(--border);
      transition:transform .2s ease, box-shadow .2s ease;
      text-align:center;
    }
    .card:hover{ transform:translateY(-3px); box-shadow:0 8px 16px rgba(0,0,0,.12); }
    .icon-badge{
      display:inline-flex; align-items:center; justify-content:center;
      width:56px; height:56px; border-radius:14px;
      background:#f3e9ff; color:#5a2d82; font-size:26px; margin-bottom:10px;
    }
    .card h2{ font-size:18px; margin:8px 0 6px; color:var(--ink); }
    .card p{ margin:0; color:#444; }
    .card a{
      display:inline-block; margin-top:10px; padding:8px 12px;
      background:var(--btn); color:#fff; border-radius:8px; text-decoration:none; font-size:14px;
      transition: background .2s ease;
    }
    .card a:hover{ background:var(--btn-hover); }
    .muted{ color:var(--muted); font-size:13px; }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <aside class="sidebar">
      <?php
        ob_start();
        @include('../include/sidebar.php');
        $sidebarOut = trim(ob_get_clean());
        echo $sidebarOut !== '' ? $sidebarOut : '<div class="muted">Sidebar</div>';
      ?>
    </aside>

    <div class="main-shell">
      <?php
        ob_start();
        @include('../include/header.php');
        $headerOut = trim(ob_get_clean());
        echo $headerOut !== '' ? $headerOut : '<div class="header-spacer"></div>';
      ?>

      <div class="main-content">
        <section id="page-title">
          <div>
            <h1 class="mainTitle">Welcome, <?php echo htmlspecialchars($userName); ?> 👋</h1>
            <ol class="breadcrumb">
              <li><span>User</span></li>
              <li class="active"><span>Dashboard</span></li>
            </ol>
          </div>
        </section>

        <div class="cards">
          <div class="card">
            <div class="icon-badge">👤</div>
            <h2>My Profile</h2>
            <p>Update your account details and contact info.</p>
            <a href="edit-profile.php">Update Profile</a>
          </div>

          <div class="card">
            <div class="icon-badge">📖</div>
            <h2>My Appointments</h2>
            <p>See upcoming and past appointments.</p>
            <a href="appointment-history.php">View History</a>
          </div>

          <div class="card">
            <div class="icon-badge">📅</div>
            <h2>Book My Appointment</h2>
            <p>Choose a doctor and reserve a slot.</p>
            <a href="book-appointment.php">Book Appointment</a>
          </div>
        </div>
      </div>

      <?php
        ob_start();
        @include('../include/footer.php');
        $footerOut = trim(ob_get_clean());
        echo $footerOut !== '' ? $footerOut : '';
      ?>
    </div>
  </div>
</body>
</html>

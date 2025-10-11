<?php
session_start();
error_reporting(0);
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

if (isset($_GET['cancel']) && isset($_GET['id'])) {
    $uid = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
    $aid = (int)$_GET['id'];
    if ($uid > 0 && $aid > 0) {
        if ($stmt = mysqli_prepare($con, "DELETE FROM appointment WHERE id = ? AND userId = ?")) {
            mysqli_stmt_bind_param($stmt, "ii", $aid, $uid);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $_SESSION['msg'] = "Your appointment has been removed.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>User | Appointment History</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{ --ink:#2c3e50; --muted:#6b7280; --panel:#fff; --page:#f4f4f4; --border:#e5e7eb; --shadow:0 4px 8px rgba(0,0,0,.1); --btn:#2c3e50; --btn-hover:#1a242f; }
    *{ box-sizing:border-box; } body{ font-family: Arial, sans-serif; margin:0; padding:0; background:var(--page); color:#111; }
    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }
    .header-wrap{ background:#fff; border-bottom:1px solid var(--border); padding:14px 20px; display:flex; align-items:center; justify-content:space-between; }
    .header-title{ font-size:18px; font-weight:bold; color:var(--ink); margin:0; }
    .main-content{ flex:1; overflow:auto; padding:20px; }
    .card{ background:var(--panel); border-radius:10px; padding:20px; box-shadow:var(--shadow); }
    .table{ width:100%; border-collapse:separate; border-spacing:0; background:#fff; border-radius:10px; overflow:hidden; }
    .table thead th{ background:#f7f7f8; text-align:left; font-weight:600; padding:12px 14px; border-bottom:1px solid var(--border); font-size:14px; color:var(--ink); white-space:nowrap; }
    .table tbody td{ padding:12px 14px; border-bottom:1px solid #f0f1f3; font-size:14px; color:#555; vertical-align:top; }
    .center{ text-align:center; } .btn{ padding:6px 10px; border-radius:6px; text-decoration:none; font-size:13px; background:var(--btn); color:#fff; }
    .btn:hover{ background:var(--btn-hover); } .muted{ color:var(--muted); }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <aside class="sidebar"><?php include('../include/sidebar.php'); ?></aside>
    <div class="main-shell">
      <div class="header-wrap"><h1 class="header-title">Hospital Management System</h1></div>
      <div class="main-content">
        <?php if (!empty($_SESSION['msg'])){ echo '<div class="muted">'.htmlentities($_SESSION['msg']).'</div>'; $_SESSION['msg']=""; } ?>
        <div class="card">
          <table class="table">
            <thead>
              <tr>
                <th class="center">#</th>
                <th>Doctor Name</th>
                <th>Specialization</th>
                <th>Consultancy Fee</th>
                <th>Appointment Date / Time</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $uid = (int)($_SESSION['id'] ?? 0);
              $cnt = 1; $had = false;
              if ($uid > 0 && $stmt = mysqli_prepare($con, "
                SELECT a.id, a.doctorSpecilization, a.consultancyFees, a.appointmentDate, a.appointmentTime, d.doctorName
                FROM appointment a
                LEFT JOIN doctors d ON d.id = a.doctorId
                WHERE a.userId = ?
                ORDER BY a.id DESC
              ")) {
                mysqli_stmt_bind_param($stmt, "i", $uid);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                while ($row = mysqli_fetch_assoc($res)) {
                  $had = true;
                  $doc = $row['doctorName'] ? $row['doctorName'] : '—';
                  echo '<tr>';
                  echo '<td class="center">'.($cnt++).'</td>';
                  echo '<td>'.htmlspecialchars($doc).'</td>';
                  echo '<td>'.htmlspecialchars($row['doctorSpecilization']).'</td>';
                  echo '<td>'.htmlspecialchars($row['consultancyFees']).'</td>';
                  echo '<td>'.htmlspecialchars($row['appointmentDate']).' / '.htmlspecialchars($row['appointmentTime']).'</td>';
                  echo '<td><a class="btn" href="appointment-history.php?id='.urlencode($row['id']).'&cancel=1" onclick="return confirm(\'Remove this appointment?\')">Remove</a></td>';
                  echo '</tr>';
                }
                mysqli_stmt_close($stmt);
              }
              if (!$had) echo '<tr><td colspan="6" class="center muted">No appointments yet.</td></tr>';
              ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php include('../include/footer.php'); ?>
    </div>
  </div>
</body>
</html>

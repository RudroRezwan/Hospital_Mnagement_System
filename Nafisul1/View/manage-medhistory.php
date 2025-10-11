<?php
session_start();
error_reporting(0);
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

$uid = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
$rows = [];
if ($uid > 0 && ($stmt = mysqli_prepare(
    $con,
    "SELECT p.ID, p.PatientName, p.PatientContno, p.PatientGender
     FROM tblpatient p
     JOIN `user` u ON u.email = p.PatientEmail
     WHERE u.id = ?
     ORDER BY p.ID DESC"
))) {
    mysqli_stmt_bind_param($stmt, "i", $uid);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Patient Medical History</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{
      --ink:#2c3e50; --muted:#6b7280; --panel:#fff; --page:#f4f4f4; --border:#e5e7eb;
      --shadow:0 4px 8px rgba(0,0,0,.1); --btn:#2c3e50; --btn-hover:#1a242f;
    }
    *{ box-sizing:border-box; }
    body{ font-family: Arial, sans-serif; margin:0; padding:0; background:var(--page); color:#111; }
    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }
    .header-wrap{ background:#fff; border-bottom:1px solid var(--border); padding:14px 20px; display:flex; align-items:center; justify-content:space-between; }
    .header-title{ font-size:18px; font-weight:bold; color:var(--ink); margin:0; }
    .main-content{ flex:1; overflow:auto; padding:20px; }
    #page-title{ margin-bottom:16px; }
    .mainTitle{ color:#333; margin:0 0 8px; }
    .breadcrumb{ margin:6px 0 0; padding:0; list-style:none; display:flex; gap:8px; color:var(--muted); font-size:13px; }
    .breadcrumb li::after{ content:"/"; margin:0 6px; color:#c4c7cb; }
    .breadcrumb li:last-child::after{ content:""; }
    .card{ background:var(--panel); border-radius:10px; padding:20px; box-shadow:var(--shadow); transition:transform .2s ease; }
    .card:hover{ transform:translateY(-2px); }
    .over-title{ color:var(--ink); margin:0 0 15px; }
    .text-bold{ font-weight:700; }
    .table{ width:100%; border-collapse:separate; border-spacing:0; background:#fff; border-radius:10px; overflow:hidden; }
    .table thead th{ background:#f7f7f8; text-align:left; font-weight:600; padding:12px 14px; border-bottom:1px solid var(--border); font-size:14px; color:var(--ink); }
    .table tbody td{ padding:12px 14px; border-bottom:1px solid #f0f1f3; font-size:14px; color:#555; }
    .table tbody tr:last-child td{ border-bottom:none; }
    .center{ text-align:center; }
    .btn{ display:inline-block; padding:8px 12px; border-radius:6px; text-decoration:none; font-size:13px; line-height:1; }
    .btn-info{ background:var(--btn); color:#fff; }
    .btn-info:hover{ background:var(--btn-hover); }
    .muted{ color:var(--muted); text-align:center; padding:10px; }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <aside class="sidebar">
      <?php include('../include/sidebar.php'); ?>
    </aside>

    <div class="main-shell">
      <div class="header-wrap">
        <h1 class="header-title">Hospital Management System</h1>
      </div>

      <div class="main-content">
        <section id="page-title">
          <h1 class="mainTitle">Patient Medical History</h1>
          <ol class="breadcrumb">
            <li><span>Dashboard</span></li>
            <li class="active"><span>Patient Medical History</span></li>
          </ol>
        </section>

        <div class="card">
          <h5 class="over-title margin-bottom-15">View <span class="text-bold">Medical History</span></h5>
          <table class="table">
            <thead>
              <tr>
                <th class="center">#</th>
                <th>Patient Name</th>
                <th>Patient Contact Number</th>
                <th>Patient Gender</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (count($rows) === 0) {
                echo '<tr><td colspan="5" class="muted">No medical history found.</td></tr>';
              } else {
                $cnt = 1;
                foreach ($rows as $row) {
                  echo '<tr>';
                  echo '<td class="center">'. $cnt++ .'.</td>';
                  echo '<td>'. htmlspecialchars($row['PatientName']) .'</td>';
                  echo '<td>'. htmlspecialchars($row['PatientContno']) .'</td>';
                  echo '<td>'. htmlspecialchars($row['PatientGender']) .'</td>';
                  echo '<td><a href="view-medhistory.php?viewid='. urlencode($row['ID']) .'" class="btn btn-info btn-sm">View Details</a></td>';
                  echo '</tr>';
                }
              }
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

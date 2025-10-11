<?php
session_start();
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

$vid = isset($_GET['viewid']) ? (int)$_GET['viewid'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit']) && $vid > 0) {
    $bp    = mysqli_real_escape_string($con, $_POST['bp'] ?? '');
    $bs    = mysqli_real_escape_string($con, $_POST['bs'] ?? '');
    $weight= mysqli_real_escape_string($con, $_POST['weight'] ?? '');
    $temp  = mysqli_real_escape_string($con, $_POST['temp'] ?? '');
    $pres  = mysqli_real_escape_string($con, $_POST['pres'] ?? '');

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO tblmedicalhistory (PatientID, BloodPressure, BloodSugar, Weight, Temperature, MedicalPres)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "isssss", $vid, $bp, $bs, $weight, $temp, $pres);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Medical history has been added.');</script>";
        echo "<script>window.location.href='manage-patient.php'</script>";
        exit();
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
    mysqli_stmt_close($stmt);
}

$patient = null;
if ($vid > 0) {
    $stmt = mysqli_prepare($con, "SELECT * FROM tblpatient WHERE ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $vid);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $patient = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

$history = [];
if ($vid > 0) {
    $stmt = mysqli_prepare($con, "SELECT * FROM tblmedicalhistory WHERE PatientID = ? ORDER BY CreationDate DESC");
    mysqli_stmt_bind_param($stmt, "i", $vid);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($r = mysqli_fetch_assoc($res)) $history[] = $r;
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>User | Medical History</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{
      --ink:#2c3e50; --muted:#6b7280; --panel:#fff; --page:#f4f4f4; --border:#e5e7eb;
      --shadow:0 4px 8px rgba(0,0,0,.1); --head:#f7f7f8;
    }
    *{ box-sizing:border-box; }
    body{ margin:0; font-family:Arial, sans-serif; background:var(--page); color:#111; }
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
    .section-title{ font-weight:700; color:var(--ink); margin:10px 0 12px; }
    .table{ width:100%; border-collapse:separate; border-spacing:0; background:#fff; border-radius:10px; overflow:hidden; margin-bottom:20px; }
    .table thead th{ background:var(--head); text-align:left; font-weight:600; padding:12px 14px; border-bottom:1px solid var(--border); font-size:14px; color:var(--ink); }
    .table tbody td, .table tbody th{ padding:12px 14px; border-bottom:1px solid #f0f1f3; font-size:14px; color:#555; vertical-align:top; }
    .table tbody tr:last-child td{ border-bottom:none; }
    .center{ text-align:center; }
    .subhead-row th{ background:#fafafa; color:#4b5563; font-weight:700; text-align:center; font-size:15px; }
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
          <div class="row">
            <div class="col-12">
              <h1 class="mainTitle">User | Medical History</h1>
              <ol class="breadcrumb">
                <li><span>Users</span></li>
                <li class="active"><span>Medical History</span></li>
              </ol>
            </div>
          </div>
        </section>

        <div class="card">
          <div class="section-title">Patient Details</div>
          <?php if ($patient): ?>
          <table class="table">
            <tbody>
              <tr>
                <th>Patient Name</th><td><?=htmlspecialchars($patient['PatientName'])?></td>
                <th>Email</th><td><?=htmlspecialchars($patient['PatientEmail'])?></td>
              </tr>
              <tr>
                <th>Contact</th><td><?=htmlspecialchars($patient['PatientContno'])?></td>
                <th>Address</th><td><?=htmlspecialchars($patient['PatientAdd'])?></td>
              </tr>
              <tr>
                <th>Gender</th><td><?=htmlspecialchars($patient['PatientGender'])?></td>
                <th>Age</th><td><?=htmlspecialchars($patient['PatientAge'])?></td>
              </tr>
              <tr>
                <th>Medical History</th><td><?=htmlspecialchars($patient['PatientMedhis'])?></td>
                <th>Reg Date</th><td><?=htmlspecialchars($patient['CreationDate'])?></td>
              </tr>
            </tbody>
          </table>
          <?php else: ?>
          <p>No patient found.</p>
          <?php endif; ?>

          <div class="section-title">Medical History</div>
          <table class="table">
            <thead>
              <tr>
                <th>#</th>
                <th>Blood Pressure</th>
                <th>Weight</th>
                <th>Blood Sugar</th>
                <th>Temperature</th>
                <th>Medical Prescription</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (empty($history)) {
                  echo '<tr><td colspan="7" class="center">No medical history found.</td></tr>';
              } else {
                  $i=1;
                  foreach ($history as $row) {
                      echo '<tr>';
                      echo '<td class="center">'.$i++.'</td>';
                      echo '<td>'.htmlspecialchars($row['BloodPressure']).'</td>';
                      echo '<td>'.htmlspecialchars($row['Weight']).'</td>';
                      echo '<td>'.htmlspecialchars($row['BloodSugar']).'</td>';
                      echo '<td>'.htmlspecialchars($row['Temperature']).'</td>';
                      echo '<td>'.htmlspecialchars($row['MedicalPres']).'</td>';
                      echo '<td>'.htmlspecialchars($row['CreationDate']).'</td>';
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

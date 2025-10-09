<?php
session_start();
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

if (isset($_POST['submit'])) {
    $vid   = mysqli_real_escape_string($con, $_GET['viewid'] ?? '');
    $bp    = mysqli_real_escape_string($con, $_POST['bp'] ?? '');
    $bs    = mysqli_real_escape_string($con, $_POST['bs'] ?? '');
    $weight= mysqli_real_escape_string($con, $_POST['weight'] ?? '');
    $temp  = mysqli_real_escape_string($con, $_POST['temp'] ?? '');
    $pres  = mysqli_real_escape_string($con, $_POST['pres'] ?? '');

    $query = mysqli_query(
        $con,
        "INSERT INTO tblmedicalhistory (PatientID,BloodPressure,BloodSugar,Weight,Temperature,MedicalPres)
         VALUES ('$vid','$bp','$bs','$weight','$temp','$pres')"
    );

    if ($query) {
        echo '<script>alert("Medical history has been added.");</script>';
        echo "<script>window.location.href='manage-patient.php'</script>";
        exit();
    } else {
        echo '<script>alert("Something went wrong. Please try again.");</script>';
    }
}

$vid = mysqli_real_escape_string($con, $_GET['viewid'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Users | Medical History</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <style>
    :root{
      --ink:#2c3e50;
      --muted:#6b7280;
      --panel:#fff;
      --page:#f4f4f4;
      --border:#e5e7eb;
      --shadow:0 4px 8px rgba(0,0,0,.1);
      --head:#f7f7f8;
      --brand:#895bb7; 
    }
    *{ box-sizing:border-box; }
    body{ margin:0; font-family:Arial, sans-serif; background:var(--page); color:#111; }

    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }

    .header-wrap{
      background:#fff; border-bottom:1px solid var(--border);
      padding:14px 20px; display:flex; align-items:center; justify-content:space-between;
    }
    .header-title{ font-size:18px; font-weight:bold; color:var(--ink); margin:0; }

    /* Content */
    .main-content{ flex:1; overflow:auto; padding:20px; }
    #page-title{ margin-bottom:16px; }
    .mainTitle{ color:#333; margin:0 0 8px; }
    .breadcrumb{
      margin:6px 0 0; padding:0; list-style:none; display:flex; gap:8px; color:var(--muted); font-size:13px;
    }
    .breadcrumb li::after{ content:"/"; margin:0 6px; color:#c4c7cb; }
    .breadcrumb li:last-child::after{ content:""; }

    /* Card */
    .card{
      background:var(--panel); border-radius:10px; padding:20px;
      box-shadow:var(--shadow); transition:transform .2s ease;
    }
    .card:hover{ transform:translateY(-2px); }
    .over-title{ color:var(--ink); margin:0 0 15px; }
    .section-title{
      font-weight:700; color:var(--ink); margin:10px 0 12px;
    }

    /* Table */
    .table{
      width:100%; border-collapse:separate; border-spacing:0;
      background:#fff; border-radius:10px; overflow:hidden; margin:0 0 18px;
    }
    .table thead th{
      background:var(--head); text-align:left; font-weight:600;
      padding:12px 14px; border-bottom:1px solid var(--border); font-size:14px; color:var(--ink);
    }
    .table tbody td{
      padding:12px 14px; border-bottom:1px solid #f0f1f3; font-size:14px; color:#555; vertical-align:top;
    }
    .table tbody tr:last-child td{ border-bottom:none; }
    .center{ text-align:center; }
    .subhead-row th{
      background:#fafafa; color:#4b5563; font-weight:700; text-align:center; font-size:15px;
    }

 
    .row{ display:flex; flex-wrap:wrap; gap:12px; }
    .col-12{ flex:1 1 100%; }
    .mt-16{ margin-top:16px; }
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
              <h1 class="mainTitle">Users | Medical History</h1>
              <ol class="breadcrumb">
                <li><span>Users</span></li>
                <li class="active"><span>Medical History</span></li>
              </ol>
            </div>
          </div>
        </section>

        <!-- Content card -->
        <div class="card">
          <h5 class="over-title">Users <span class="text-bold">Medical History</span></h5>

          <!-- Patient Details -->
          <div class="section-title">Patient Details</div>
          <table class="table">
            <thead>
              <tr class="subhead-row">
                <th colspan="4">Patient Details</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $ret = mysqli_query($con, "SELECT * FROM tblpatient WHERE ID='$vid'");
              while ($row = mysqli_fetch_array($ret)) { ?>
                <tr>
                  <th scope="row">Patient Name</th>
                  <td><?php echo htmlentities($row['PatientName']); ?></td>
                  <th scope="row">Patient Email</th>
                  <td><?php echo htmlentities($row['PatientEmail']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Patient Mobile Number</th>
                  <td><?php echo htmlentities($row['PatientContno']); ?></td>
                  <th scope="row">Patient Address</th>
                  <td><?php echo htmlentities($row['PatientAdd']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Patient Gender</th>
                  <td><?php echo htmlentities($row['PatientGender']); ?></td>
                  <th scope="row">Patient Age</th>
                  <td><?php echo htmlentities($row['PatientAge']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Patient Medical History (if any)</th>
                  <td><?php echo htmlentities($row['PatientMedhis']); ?></td>
                  <th scope="row">Patient Reg Date</th>
                  <td><?php echo htmlentities($row['CreationDate']); ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>

          <!-- Medical History -->
          <div class="section-title mt-16">Medical History</div>
          <table class="table">
            <thead>
              <tr class="subhead-row">
                <th colspan="7">Medical History</th>
              </tr>
              <tr>
                <th>#</th>
                <th>Blood Pressure</th>
                <th>Weight</th>
                <th>Blood Sugar</th>
                <th>Body Temperature</th>
                <th>Medical Prescription</th>
                <th>Visit Date</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $cnt = 1;
              $ret = mysqli_query($con, "SELECT * FROM tblmedicalhistory WHERE PatientID='$vid'");
              while ($row = mysqli_fetch_array($ret)) { ?>
                <tr>
                  <td class="center"><?php echo $cnt; ?></td>
                  <td><?php echo htmlentities($row['BloodPressure']); ?></td>
                  <td><?php echo htmlentities($row['Weight']); ?></td>
                  <td><?php echo htmlentities($row['BloodSugar']); ?></td>
                  <td><?php echo htmlentities($row['Temperature']); ?></td>
                  <td><?php echo htmlentities($row['MedicalPres']); ?></td>
                  <td><?php echo htmlentities($row['CreationDate']); ?></td>
                </tr>
              <?php $cnt++; } ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php include('../include/footer.php'); ?>
    </div>
  </div>
</body>
</html>

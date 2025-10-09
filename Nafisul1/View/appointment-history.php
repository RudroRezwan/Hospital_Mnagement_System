<?php
session_start();
error_reporting(0);
include('../include/config.php');
include('../Model/checklogin.php');
check_login();

if(isset($_GET['cancel'])){
    mysqli_query($con, "UPDATE appointment SET userStatus='0' WHERE id = '".mysqli_real_escape_string($con, $_GET['id'])."'");
    $_SESSION['msg'] = "Your appointment canceled !!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>User | Appointment History</title>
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
    }
    *{ box-sizing:border-box; }
    body{ font-family: Arial, sans-serif; margin:0; padding:0; background:var(--page); color:#111; }

    /*  Layout  */
    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }

    /*  Main */
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }

    /* Header  */
    .header-wrap{
      background:#fff; border-bottom:1px solid var(--border);
      padding:14px 20px; display:flex; align-items:center; justify-content:space-between;
    }
    .header-title{ font-size:18px; font-weight:bold; color:var(--ink); margin:0; }

    /*  Content  */
    .main-content{ flex:1; overflow:auto; padding:20px; }
    #page-title{ margin-bottom:16px; }
    .mainTitle{ color:#333; margin:0 0 8px; }
    .breadcrumb{
      margin:6px 0 0; padding:0; list-style:none; display:flex; gap:8px; color:var(--muted); font-size:13px;
    }
    .breadcrumb li::after{ content:"/"; margin:0 6px; color:#c4c7cb; }
    .breadcrumb li:last-child::after{ content:""; }

    /*  Card  */
    .card{
      background:var(--panel); border-radius:10px; padding:20px;
      box-shadow:var(--shadow); transition:transform .2s ease;
    }
    .card:hover{ transform:translateY(-2px); }

    /* Alerts  */
    .alert{ padding:10px 12px; border-radius:8px; margin:0 0 12px; font-size:14px; }
    .alert-danger{ background:#fde8e8; color:#a94442; border:1px solid #f5c2c0; }

    /* Table  */
    .table{
      width:100%; border-collapse:separate; border-spacing:0;
      background:#fff; border-radius:10px; overflow:hidden;
    }
    .table thead th{
      background:#f7f7f8; text-align:left; font-weight:600; padding:12px 14px;
      border-bottom:1px solid var(--border); font-size:14px; color:var(--ink); white-space:nowrap;
    }
    .table tbody td{
      padding:12px 14px; border-bottom:1px solid #f0f1f3; font-size:14px; color:#555; vertical-align:top;
    }
    .table tbody tr:last-child td{ border-bottom:none; }
    .center{ text-align:center; }

    /*  Buttons  */
    .btn{ display:inline-block; padding:8px 12px; border-radius:6px; text-decoration:none; font-size:13px; line-height:1; cursor:pointer; border:none; }
    .btn-primary{ background:var(--btn); color:#fff; }
    .btn-primary:hover{ background:var(--btn-hover); }

    /* row */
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
      <div class="header-wrap">
        <h1 class="header-title">Hospital Management System</h1>
      </div>

      <div class="main-content">
        <section id="page-title">
          <div class="row">
            <div class="col-12">
              <h1 class="mainTitle">Appointment History</h1>
              <ol class="breadcrumb">
                <li><span>Dashboard</span></li>
                <li class="active"><span>Appointment History</span></li>
              </ol>
            </div>
          </div>
        </section>

        <div class="card">
          <?php if (!empty($_SESSION['msg'])): ?>
            <div class="alert alert-danger"><?php echo htmlentities($_SESSION['msg']); ?></div>
            <?php $_SESSION['msg']=""; ?>
          <?php endif; ?>

          <table class="table">
            <thead>
              <tr>
                <th class="center">#</th>
                <th>Doctor Name</th>
                <th>Specialization</th>
                <th>Consultancy Fee</th>
                <th>Appointment Date / Time</th>
                <th>Appointment Creation Date</th>
                <th>Current Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($con,"
                SELECT doctors.doctorName AS docname, appointment.*
                FROM appointment
                JOIN doctors ON doctors.id = appointment.doctorId
                WHERE appointment.userId = '".mysqli_real_escape_string($con, $_SESSION['id'])."'
                ORDER BY appointment.postingDate DESC
              ");
              $cnt=1;
              while($row = mysqli_fetch_array($sql)){
                if(($row['userStatus']==1) && ($row['doctorStatus']==1)) $status = "Active";
                if(($row['userStatus']==0) && ($row['doctorStatus']==1)) $status = "Cancel by You";
                if(($row['userStatus']==1) && ($row['doctorStatus']==0)) $status = "Cancel by Doctor";
              ?>
              <tr>
                <td class="center"><?php echo $cnt; ?>.</td>
                <td><?php echo htmlspecialchars($row['docname']); ?></td>
                <td><?php echo htmlspecialchars($row['doctorSpecialization']); ?></td>
                <td><?php echo htmlspecialchars($row['consultancyFees']); ?></td>
                <td><?php echo htmlspecialchars($row['appointmentDate']); ?> / <?php echo htmlspecialchars($row['appointmentTime']); ?></td>
                <td><?php echo htmlspecialchars($row['postingDate']); ?></td>
                <td><?php echo $status; ?></td>
                <td>
                  <?php if(($row['userStatus']==1) && ($row['doctorStatus']==1)){ ?>
                    <a
                      href="appointment-history.php?id=<?php echo urlencode($row['id']); ?>&cancel=update"
                      class="btn btn-primary"
                      onclick="return confirm('Are you sure you want to cancel this appointment ?')"
                      title="Cancel Appointment"
                    >Cancel</a>
                  <?php } else { echo "Canceled"; } ?>
                </td>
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

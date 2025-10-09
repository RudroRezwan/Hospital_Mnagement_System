<?php
session_start();

include('../include/config.php');
include('../Model/checklogin.php');
check_login();

if(isset($_POST['submit'])){
    $specilization = $_POST['Doctorspecialization'];
    $doctorid      = $_POST['doctor'];
    $userid        = $_SESSION['id'];
    $fees          = $_POST['fees'];
    $appdate       = $_POST['appdate'];
    $time          = $_POST['apptime'];
    $userstatus    = 1;
    $docstatus     = 1;

    $query = mysqli_query(
        $con,
        "INSERT INTO appointment
        (doctorSpecialization,doctorId,userId,consultancyFees,appointmentDate,appointmentTime,userStatus,doctorStatus)
        VALUES('$specilization','$doctorid','$userid','$fees','$appdate','$time','$userstatus','$docstatus')"
    );
    if($query){
        echo "<script>alert('Your appointment successfully booked');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Book Appointment</title>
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
      --err:#a94442;
      --err-bg:#fde8e8;
      --err-br:#f5c2c0;
    }
    *{ box-sizing:border-box; }
    body{
      font-family: Arial, sans-serif;
      margin:0; padding:0; background:var(--page); color:#111;
    }

    /* Layout */
    .dashboard-container{ display:flex; height:100vh; overflow:hidden; }
    .main-shell{ flex:1; display:flex; flex-direction:column; min-width:0; }

    .header-wrap{
      background:#fff; border-bottom:1px solid var(--border);
      padding:14px 20px; display:flex; align-items:center; justify-content:space-between;
    }
    .header-title{ font-size:18px; font-weight:bold; color:var(--ink); margin:0; }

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
      max-width:760px;
    }
    .card:hover{ transform:translateY(-2px); }
    .panel-title{ margin:0 0 12px; color:var(--ink); font-weight:700; }

    .alert{
      padding:10px 12px; border-radius:8px; margin:0 0 10px; font-size:14px;
    }
    .alert-danger{
      background:var(--err-bg); color:var(--err); border:1px solid var(--err-br);
    }

    /* Form */
    form .form-group{ margin-bottom:14px; }
    label{ display:block; font-size:14px; color:#374151; margin:0 0 6px; }
    .form-control{
      width:100%;
      background:var(--field);
      border:1px solid var(--border);
      border-radius:8px;
      padding:10px 12px;
      font-size:14px;
      color:#111;
      outline:none;
    }
    .form-control:focus{
      border-color:#b7c1d1;
      box-shadow:0 0 0 3px rgba(60,120,255,0.08);
    }
    .help{ font-size:12px; color:#6b7280; margin-top:4px; }

    /* Buttons */
    .btn{
      display:inline-block; padding:10px 18px; border-radius:8px;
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
      <div class="header-wrap">
        <h1 class="header-title">Hospital Management System</h1>
      </div>

      <div class="main-content">
        <section id="page-title">
          <div class="row">
            <div class="col-12">
              <h1 class="mainTitle">Book Appointment</h1>
              <ol class="breadcrumb">
                <li><span>Dashboard</span></li>
                <li class="active"><span>Book Appointment</span></li>
              </ol>
            </div>
          </div>
        </section>

        <div class="card">
          <h5 class="panel-title">Book Appointment</h5>

         
          <?php if (!empty($_SESSION['msg1'])): ?>
            <div class="alert alert-danger"><?php echo htmlentities($_SESSION['msg1']); ?></div>
            <?php unset($_SESSION['msg1']); ?>
          <?php endif; ?>

          <form role="form" name="book" method="post">
            <div class="form-group">
              <label for="Doctorspecialization">Doctor Specialization</label>
              <select name="Doctorspecialization" class="form-control" id="Doctorspecialization" required>
                <option value="">Select Specialization</option>
                <?php
                $ret = mysqli_query($con,"SELECT * FROM doctorspecilization");
                while($row = mysqli_fetch_array($ret)){ ?>
                  <option value="<?php echo htmlentities($row['specilization']); ?>">
                    <?php echo htmlentities($row['specilization']); ?>
                  </option>
                <?php } ?>
              </select>
            </div>

            <!-- Doc -->
            <div class="form-group">
              <label for="doctor">Doctors</label>
              <select name="doctor" class="form-control" id="doctor" required>
                <option value="">Select Doctor</option>
              </select>
            </div>

            <!-- Consultancy Fees -->
            <div class="form-group">
              <label for="fees">Consultancy Fees</label>
              <select name="fees" class="form-control" id="fees" required>
                <option value="">Select fee</option>
              </select>
            </div>

            <!-- Date -->
            <div class="form-group">
              <label for="appdate">Date</label>
              <input type="date" class="form-control" name="appdate" id="appdate" required>
            </div>

            <!-- Time -->
            <div class="form-group">
              <label for="apptime">Time</label>
              <input type="time" class="form-control" name="apptime" id="apptime" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>

      </div>

      <?php include('../include/footer.php'); ?>
    </div>
  </div>

  <script>
    
    const specializationEl = document.getElementById('Doctorspecialization');
    const doctorEl = document.getElementById('doctor');
    const feesEl = document.getElementById('fees');

    async function postForm(url = '', data = {}) {
      const formBody = Object.keys(data)
        .map(k => encodeURIComponent(k) + '=' + encodeURIComponent(data[k]))
        .join('&');

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formBody
      });
      return res.text(); 
    }

    async function getdoctor(val){
      if(!val){
        doctorEl.innerHTML = '<option value="">Select Doctor</option>';
        feesEl.innerHTML = '<option value="">Select fee</option>';
        return;
      }
      try {
        const html = await postForm('../Model/get_doctor.php', { specilizationid: val });
        doctorEl.innerHTML = html || '<option value="">Select Doctor</option>';
        
        feesEl.innerHTML = '<option value="">Select fee</option>';
      } catch (e) {
        console.error(e);
      }
    }

    async function getfee(val){
      if(!val){
        feesEl.innerHTML = '<option value="">Select fee</option>';
        return;
      }
      try {
        const html = await postForm('../Model/get_doctor.php', { doctor: val });
        
        feesEl.innerHTML = html || '<option value="">Select fee</option>';
      } catch (e) {
        console.error(e);
      }
    }

    specializationEl.addEventListener('change', (e)=> getdoctor(e.target.value));
    doctorEl.addEventListener('change', (e)=> getfee(e.target.value));
  </script>
</body>
</html>

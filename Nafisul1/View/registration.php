<?php
include_once('../include/config.php');

$form_error = "";
$form_ok    = "";

if (isset($_POST['submit'])) {
    // --- Gather & sanitize ---
    $fname    = trim($_POST['full_name'] ?? "");
    $address  = trim($_POST['address'] ?? "");
    $city     = trim($_POST['city'] ?? "");
    $gender   = trim($_POST['gender'] ?? "");
    $email    = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $cpass    = $_POST['password_again'] ?? "";

    // --- Server-side validation ---
    if ($fname === "" || $address === "" || $city === "" || $gender === "" || $email === "" || $password === "" || $cpass === "") {
        $form_error = "Please fill up all the details !!";
    } elseif (!preg_match('/^[A-Za-z\s]+$/', $fname) || !preg_match('/^[A-Za-z\s]+$/', $city)) {
        $form_error = "Only alphabets are allowed for Full Name and City !!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = "Please enter a valid email address.";
    } elseif ($password !== $cpass) {
        $form_error = "Password and Confirm Password Field do not match!";
    } else {
        // Check duplicate email in `user` table
        $dup = $con->prepare("SELECT 1 FROM `user` WHERE email = ?");
        $dup->bind_param("s", $email);
        $dup->execute();
        $dup->store_result();
        if ($dup->num_rows > 0) {
            $form_error = "This email is already registered.";
        } else {
            // Insert (note: `fullName`, and `contactno` is required by schema)
            $password_h = md5($password); // kept for compatibility with your login flow
            $contactno  = 0; // placeholder since your form doesn't collect phone yet

            $stmt = $con->prepare("
                INSERT INTO `user` (`fullName`, `address`, `city`, `gender`, `email`, `password`, `contactno`)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("ssssssi", $fname, $address, $city, $gender, $email, $password_h, $contactno);

            if ($stmt->execute()) {
                $form_ok = "Successfully Registered. You can login now";
            } else {
                $form_error = "Registration failed. Please try again.";
            }
            $stmt->close();
        }
        $dup->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>User Registration - HMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <style>
    :root{
      --page:#f4f4f4;
      --panel:#fff;
      --border:#e5e7eb;
      --ink:#2c3e50;
      --muted:#6b7280;
      --shadow:0 8px 20px rgba(0,0,0,.08);
      --btn:#2c3e50;
      --btn-hover:#1a242f;
      --info:#2563eb;
      --ok:#16a34a;
      --ok-bg:#ecfdf5;
      --ok-br:#a7f3d0;
      --err:#b91c1c;
      --err-bg:#fef2f2;
      --err-br:#fecaca;
    }
    *{ box-sizing:border-box; }
    html,body{ height:100%; }
    body{
      margin:0; font-family: Arial, sans-serif; background:var(--page); color:#111;
      display:flex; align-items:center; justify-content:center; padding:20px;
    }

    .shell{ width:100%; max-width:520px; }

    .brand{ text-align:center; margin-bottom:16px; }
    .brand a{ text-decoration:none; color:inherit; }
    .brand h2{ margin:0; color:var(--ink); }

    .card{
      background:var(--panel); border:1px solid var(--border); border-radius:12px;
      box-shadow:var(--shadow); padding:22px;
    }

    .legend{ margin:0 0 8px; color:var(--ink); font-size:18px; font-weight:700; text-align:center; }
    .subtext{ margin:0 0 14px; color:var(--muted); font-size:14px; text-align:center; }

    .form-group{ margin-bottom:12px; }
    label{ display:block; font-size:14px; color:#374151; margin:0 0 6px; }
    .form-control{
      width:100%; border:1px solid var(--border); border-radius:8px;
      padding:10px 12px; font-size:14px; outline:none; background:#fff;
    }
    .form-control:focus{ border-color:#b7c1d1; box-shadow:0 0 0 3px rgba(60,120,255,0.08); }

    .radio-row{ display:flex; gap:14px; align-items:center; flex-wrap:wrap; }
    .radio-row label{ margin:0; display:inline-flex; align-items:center; gap:6px; cursor:pointer; }
    .radio-row input{ margin:0; }

    .btn{
      display:inline-block; padding:10px 14px; border-radius:8px; border:none;
      background:var(--btn); color:#fff; cursor:pointer; font-size:14px; text-decoration:none;
    }
    .btn:hover{ background:var(--btn-hover); }
    .btn-secondary{
      background:#fff; color:#111; border:1px solid var(--border);
    }
    .btn-secondary:hover{ background:#f3f4f6; }

    .alert{ padding:10px 12px; border-radius:8px; margin:0 0 12px; font-size:14px; }
    .alert-success{ background:var(--ok-bg); color:var(--ok); border:1px solid var(--ok-br); }
    .alert-danger{ background:var(--err-bg); color:var(--err); border:1px solid var(--err-br); }

    .actions{
      margin-top:14px; display:flex; align-items:center; justify-content:space-between;
      gap:10px; flex-wrap:wrap;
    }

    .footer{
      margin-top:12px; text-align:center; font-size:13px; color:var(--muted);
    }
    .link{ color:var(--info); text-decoration:none; }
    .link:hover{ text-decoration:underline; }
  </style>

  <script>
    function onlyLettersSpaces(value){ return /^[A-Za-z\s]+$/.test(value || ""); }

    function valid(){
      const f = document.registration;
      const fname   = f.full_name.value.trim();
      const address = f.address.value.trim();
      const city    = f.city.value.trim();
      const gender  = (f.gender.value || "").trim();
      const email   = f.email.value.trim();
      const pass    = f.password.value;
      const cpass   = f.password_again.value;

      if (!fname || !address || !city || !gender || !email || !pass || !cpass){
        alert("Please fill up all the details !!");
        return false;
      }
      if (!onlyLettersSpaces(fname) || !onlyLettersSpaces(city)){
        alert("Only alphabets are allowed for Full Name and City !!");
        return false;
      }
      if (pass !== cpass){
        alert("Password and Confirm Password Field do not match!");
        return false;
      }
      return true;
    }

    async function userAvailability(){
      const emailEl = document.getElementById('email');
      const statusEl = document.getElementById('user-availability-status1');
      const email = (emailEl.value || '').trim();
      if (!email){ statusEl.textContent = ''; return; }
      try {
        const res = await fetch('../Model/check_availability.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'email=' + encodeURIComponent(email)
        });
        const text = await res.text();
        statusEl.innerHTML = text;
      } catch (e) {
        statusEl.textContent = 'Could not verify email right now.';
      }
    }

    document.addEventListener('DOMContentLoaded', function(){
      const emailEl = document.getElementById('email');
      if (emailEl) emailEl.addEventListener('blur', userAvailability);
    });
  </script>
</head>
<body>
  <div class="shell">
    <div class="brand">
      <a href="../../index.php"><h2>HMS | Patient Registration</h2></a>
    </div>

    <div class="card">
      <?php if (!empty($form_error)): ?>
        <div class="alert alert-danger"><?php echo htmlentities($form_error); ?></div>
      <?php endif; ?>
      <?php if (!empty($form_ok)): ?>
        <div class="alert alert-success"><?php echo htmlentities($form_ok); ?></div>
      <?php endif; ?>

      <form name="registration" id="registration" method="post" onsubmit="return valid();">
        <p class="legend">Sign Up</p>
        <p class="subtext">Enter your personal details below:</p>

        <div class="form-group">
          <label for="full_name">Full Name</label>
          <input
            type="text"
            class="form-control"
            name="full_name"
            id="full_name"
            placeholder="Full Name"
            required
            pattern="[A-Za-z\s]+"
            title="Only letters and spaces are allowed."
          >
        </div>

        <div class="form-group">
          <label for="address">Address</label>
          <input type="text" class="form-control" name="address" id="address" placeholder="Address" required>
        </div>

        <div class="form-group">
          <label for="city">City</label>
          <input
            type="text"
            class="form-control"
            name="city"
            id="city"
            placeholder="City"
            required
            pattern="[A-Za-z\s]+"
            title="Only letters and spaces are allowed."
          >
        </div>

        <div class="form-group">
          <label class="block">Gender</label>
          <div class="radio-row">
            <label><input type="radio" name="gender" value="female" required> Female</label>
            <label><input type="radio" name="gender" value="male" required> Male</label>
            <label><input type="radio" name="gender" value="other" required> Other</label>
          </div>
        </div>

        <p class="subtext" style="margin-top:12px;">Enter your account details below:</p>

        <div class="form-group">
          <label for="email">Email (will be your username)</label>
          <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
          <span id="user-availability-status1" style="display:block; min-height:16px; font-size:12px; margin-top:6px;"></span>
        </div>

        <div class="form-group">
          <label for="password">Create Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        </div>

        <div class="form-group">
          <label for="password_again">Confirm Password</label>
          <input type="password" class="form-control" id="password_again" name="password_again" placeholder="Password Again" required>
        </div>

        <div class="actions">
          <a href="../Controller/user-login.php" class="btn btn-secondary">Back to Login</a>
          <button type="submit" class="btn" id="submit" name="submit">Submit</button>
        </div>

        <div class="footer">
          <div>Already have an account? <a class="link" href="../Controller/user-login.php">Log in</a></div>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

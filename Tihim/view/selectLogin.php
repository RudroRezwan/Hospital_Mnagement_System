<?php

?>

<html>
   <head>
      <title>Hospital Management System</title>

      <style>
         body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, #93bbd8ff, #ffffff);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
         }

         .main-content {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
         }

         .container {
            background: #fff;
            padding: 40px 60px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
            width: 1600px;
            height: 550px;
            background: linear-gradient(120deg, #93bbd8ff, #ffffff);
         }

         h1 {
            color: #0d47a1;
            margin-bottom: 15px;
            font-size: 26px;
         }

         p {
            font-size: 16px;
            color: #555;
            margin-bottom: 25px;
         }

         .card-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 40px;
         }

         .card {
            background: #f9f9f9;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 250px;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease;
         }

         .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
         }

         a {
            display: inline-block;
            padding: 14px 35px;
            border-radius: 8px;
            background: #1976d2;
            color: #fff;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
            letter-spacing: 0.5px;
            text-decoration: none;
         }

         a:hover {
            background: #0d47a1;
         }

         footer {
            background-color: #000;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            font-size: 15px;
            letter-spacing: 0.5px;
         }

         footer p {
            margin: 5px 0;
         }

      </style>

   </head>
   <body>
      <div class="main-content">
         <div class="container">
            <h1>Welcome to Hospital Management System</h1>
            <p>Please select your login type:</p>
            <div class="card-container">
               <div class="card">
                  <a href="../../Nafisul1/Controller/user-login.php">Patient</a>
               </div>
               <div class="card">
                  <a href="doctorLogin.php">Doctor</a>
               </div>
               <div class="card">
                  <a href="../../Rudro/view/auth/login.php">Admin</a>
               </div>
            </div>
         </div>
      </div>

      <footer>
         <p>Contact Us: support@hospitalms.com | Phone: +880 1234-567890</p>
         <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
      </footer>
   </body>
</html>

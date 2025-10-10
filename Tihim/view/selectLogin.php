<?php

?>

<html>
   <head>
      <title>Hospital Management System</title>

      <style>
         /* Base Styles */
         body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, #93bbd8, #ffd9d9);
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
            flex-direction: column;
            align-items: center;
            padding: 40px 0;
         }

         h1, h2 {
            color: #0d47a1;
         }

         p {
            font-size: 16px;
            color: #444;
            line-height: 1.6;
         }

         /* Login Container */
         .container {
            background: linear-gradient(120deg, #dceeff, #ffffff);
            padding: 50px 70px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            text-align: center;
            width: 80%;
            max-width: 1300px;
            transition: all 0.3s ease;
            margin-bottom: 40px;
         }

         .container:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
         }

         .container h1 {
            font-size: 30px;
            margin-bottom: 10px;
         }

         .container p {
            margin-bottom: 30px;
         }

         /* Login Cards */
         .card-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            flex-wrap: wrap;
         }

         .card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 260px;
            height: 260px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease;
         }

         .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
         }

         a {
            display: inline-block;
            padding: 14px 35px;
            border-radius: 10px;
            background: #1976d2;
            color: #fff;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
         }

         a:hover {
            background: #0d47a1;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
         }

         /* About Us Card */
         .about-card {
            background: #fcffbe;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            padding: 50px 70px;
            width: 80%;
            max-width: 1300px;
            margin-bottom: 50px;
            text-align: left;
            transition: all 0.3s ease;
         }

         .about-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
         }

         .about-card h1 {
            font-size: 28px;
            margin-bottom: 15px;
         }

         .about-card p {
            color: #333;
            font-size: 16px;
         }

         /* Footer */
         footer {
            background-color: #000;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            font-size: 15px;
            letter-spacing: 0.5px;
         }

         footer p {
            margin: 5px 0;
         }

         /* Responsive */
         @media (max-width: 1000px) {
            .container, .about-card {
               width: 90%;
            }

            .card {
               width: 200px;
               height: 200px;
            }

            .about-card h1 {
               font-size: 24px;
            }
         }
      </style>

   </head>
   <body>
      <div class="main-content">

         <!-- Login Section -->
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

         <!-- About Us Section -->
         <div class="about-card">
            <h1>About Us</h1>
            <p>
               The <strong>Hospital Management System (HMS)</strong> is a smart platform designed to simplify healthcare 
               management by streamlining patient registration, doctor scheduling, billing, and administrative workflows 
               in one integrated environment.  
               <br><br>
               Our mission is to bring efficiency, accuracy, and compassion to healthcare management through innovation 
               and user-friendly digital tools — making hospitals smarter, faster, and more connected.
            </p>
         </div>

      </div>

      <!-- Footer Section -->
      <footer>
         <p>Contact Us: support@hospitalms.com | Phone: +880 1234-567890</p>
         <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
      </footer>
   </body>
</html>

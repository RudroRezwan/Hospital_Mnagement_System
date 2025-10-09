<div class="sidebar app-aside" id="sidebar">
  <div class="sidebar-container perfect-scrollbar">
    <nav>
      <div class="navbar-title">
        <span>🔳 Main Navigation</span>
      </div>

      <ul class="main-navigation-menu">
        <li>
          <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>">
            <div class="item-content">
              <div class="item-media">🏠</div>
              <div class="item-inner"><span class="title">Dashboard</span></div>
            </div>
          </a>
        </li>

        <li>
          <a href="book-appointment.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='book-appointment.php'?'active':''; ?>">
            <div class="item-content">
              <div class="item-media">📅</div>
              <div class="item-inner"><span class="title">Book Appointment</span></div>
            </div>
          </a>
        </li>

        <li>
          <a href="appointment-history.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='appointment-history.php'?'active':''; ?>">
            <div class="item-content">
              <div class="item-media">📖</div>
              <div class="item-inner"><span class="title">Appointment History</span></div>
            </div>
          </a>
        </li>

        <li>
          <a href="manage-medhistory.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='manage-medhistory.php'?'active':''; ?>">
            <div class="item-content">
              <div class="item-media">📝</div>
              <div class="item-inner"><span class="title">Medical History</span></div>
            </div>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</div>

<style>
  .sidebar{
    width:300px; /* sidebar size changes */
    background:#895bb7;
    color:#fff;
    padding:20px;
    overflow-y:auto;
  }

  .navbar-title{
    margin:0 0 12px;
    font-weight:600;
    color:#f0f0f0;
  }

  .main-navigation-menu{ list-style:none; padding:0; margin:0; }
  .main-navigation-menu li{ margin-bottom:6px; }

  .main-navigation-menu li a{
    display:block;
    padding:15px 0px;
    border-radius:10px;
    color:#fff;
    text-decoration:none;
    transition:background .3s ease;
  }
  .main-navigation-menu li a:hover{
    background:rgba(255,255,255,.15);
    text-decoration:none;
  }
  .main-navigation-menu li a.active{
    background:rgba(255,255,255,.25);
    font-weight:600;
  }

  .item-content{ display:flex; align-items:center; gap:8px; }
  .item-media{ font-size:18px; width:24px; text-align:center; text-decoration:none; }
  .item-inner .title{ display:inline-block; line-height:1.2; }
</style>

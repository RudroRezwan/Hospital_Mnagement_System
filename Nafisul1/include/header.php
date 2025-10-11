<?php
// include/header.php
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/config.php';

$fullName = 'User';

$uid = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
if ($uid > 0) {
    
    if ($stmt = mysqli_prepare($con, "SELECT fullName FROM `user` WHERE id = ? LIMIT 1")) {
        mysqli_stmt_bind_param($stmt, "i", $uid);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            if (!empty($row['fullName'])) $fullName = $row['fullName'];
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<div class="header-wrap">
  <h1 class="header-title">Hospital Management System</h1>

  <div class="user-menu" id="userMenu">
    <button class="user-chip" id="userChip" aria-haspopup="menu" aria-expanded="false">
      <span class="user-avatar" aria-hidden="true">👤</span>
      <span class="user-name"><?php echo htmlspecialchars($fullName); ?></span>
      <span class="chev" aria-hidden="true">▾</span>
    </button>

    <div class="dropdown" role="menu" aria-label="User menu" id="userDropdown">
      <!-- paths are from /include/ to /View/ and /Controller/ -->
      <a href="../View/edit-profile.php" role="menuitem">My Profile</a>
      <a href="../View/change-password.php" role="menuitem">Change Password</a>
      <a href="../Controller/logout.php" role="menuitem">Logout</a>
    </div>
  </div>
</div>

<style>
  :root{
    --border: #e5e7eb;
    --ink: #2c3e50;
    --shadow: 0 4px 8px rgba(0,0,0,.1);
  }

  .header-wrap{
    background:#fff;
    border-bottom:1px solid var(--border);
    padding:14px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
  }
  .header-title{
    font-size:18px;
    font-weight:bold;
    color:var(--ink);
    margin:0;
  }

  .user-menu{ position:relative; }
  .user-chip{
    display:flex; align-items:center; gap:8px;
    background:#fff; border:1px solid var(--border);
    padding:8px 10px; border-radius:999px; cursor:pointer;
    font-size:14px; color:#111;
  }
  .user-chip:focus{ outline:none; box-shadow:0 0 0 3px rgba(60,120,255,.12); }
  .user-avatar{ display:inline-flex; width:22px; height:22px; align-items:center; justify-content:center; }
  .user-name{ max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
  .chev{ opacity:.7; }

  .dropdown{
    position:absolute; right:0; top:calc(100% + 8px);
    min-width:200px; background:#fff; border:1px solid var(--border);
    border-radius:10px; box-shadow:var(--shadow); padding:6px;
    display:none; z-index:20;
  }
  .dropdown.open{ display:block; }
  .dropdown a{
    display:block; padding:10px 12px; border-radius:8px;
    color:#111; text-decoration:none; font-size:14px;
  }
  .dropdown a:hover{ background:#f3f4f6; }
</style>

<script>
  (function(){
    const chip = document.getElementById('userChip');
    const menu = document.getElementById('userDropdown');

    function closeMenu(){
      menu.classList.remove('open');
      chip && chip.setAttribute('aria-expanded','false');
    }
    function openMenu(){
      menu.classList.add('open');
      chip && chip.setAttribute('aria-expanded','true');
    }

    chip && chip.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = menu.classList.contains('open');
      if (isOpen) { closeMenu(); } else { openMenu(); }
    });

    document.addEventListener('click', (e) => {
      if (!menu.contains(e.target) && e.target !== chip) closeMenu();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMenu();
    });
  })();
</script>

<?php
session_start();
session_unset();
session_destroy();
header("Location: ../Controller/user-login.php");
exit;
?>

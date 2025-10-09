<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['login'])) 
{
    header("Location: " . BASE_URL . "/view/auth/login.php");
    exit;
}

require_once BASE_PATH . '/model/AdminModel.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) 
{
    $_SESSION['msg'] = "<div class='alert alert-danger'>Invalid admin id.</div>";
    header("Location: " . BASE_URL . "/view/admins/list.php");
    exit;
}
$admin = AdminModel::find($id);
$ok = AdminModel::deleteById($id);
if ($ok) 
{
    if ($admin && !empty($admin['admin_img'])) {
        $abs = BASE_PATH . '/' . $admin['admin_img'];
        if (is_file($abs)) {
            @unlink($abs);
        }
    }
    $_SESSION['msg'] = "<div class='alert alert-success'>Admin deleted.</div>";
} 
else 
{
    $_SESSION['msg'] = "<div class='alert alert-danger'>Failed to delete admin.</div>";
}
header("Location: " . BASE_URL . "/view/admins/list.php");
exit;
?>

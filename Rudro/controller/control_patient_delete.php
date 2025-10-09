<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/UserModel.php';
if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $user = UserModel::find($id);
    if ($user && !empty($user['user_img'])) {
        $filePath = BASE_PATH . '/' . $user['user_img'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }
    UserModel::delete($id);

    $_SESSION['msg'] = "<div class='alert alert-success'>User deleted successfully!</div>";
} 
else {
    $_SESSION['msg'] = "<div class='alert alert-danger'>Invalid user ID.</div>";
}

header("Location: " . BASE_URL . "/view/users/list.php"); 
exit;
?>

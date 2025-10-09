<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/UserModel.php';
if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['user_img']) || $_FILES['user_img']['error'] !== 0) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>User photo is required!</div>";
        header("Location: " . BASE_URL . "/view/users/add.php");
        exit;
    }
    $allowed = ["image/jpeg","image/png","image/webp","image/gif"];
    $maxSize = 10 * 1024 * 1024; 
    $fileType = $_FILES['user_img']['type'];
    $fileSize = $_FILES['user_img']['size'];

    if (!in_array($fileType, $allowed) || $fileSize > $maxSize) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Invalid image format or file too large (max 2MB)!</div>";
        header("Location: " . BASE_URL . "/view/users/add.php");
        exit;
    }
    $dirRel = "uploads/users/";
    $dirAbs = BASE_PATH . '/' . $dirRel;
    if (!is_dir($dirAbs)) { mkdir($dirAbs, 0777, true); }

    $ext = strtolower(pathinfo($_FILES['user_img']['name'], PATHINFO_EXTENSION));
    $safeName = 'user_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
    $targetRel = $dirRel . $safeName;
    $targetAbs = $dirAbs . $safeName;

    if (!move_uploaded_file($_FILES['user_img']['tmp_name'], $targetAbs)) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Failed to upload user photo!</div>";
        header("Location: " . BASE_URL . "/view/users/add.php");
        exit;
    }
    $ok = UserModel::create(['fullName'=> trim($_POST['fullName'] ?? ''),'address'=> trim($_POST['address'] ?? ''),'city'=> trim($_POST['city'] ?? ''),'gender'=> trim($_POST['gender'] ?? ''),
        'email'=> trim($_POST['email'] ?? ''),'password'=> trim($_POST['password'] ?? ''),'contactno'=> intval($_POST['contactno'] ?? 0),'user_img'=> $targetRel]);
    $_SESSION['msg'] = $ok ? "<div class='alert alert-success'>User added successfully!</div>"
        : "<div class='alert alert-danger'>Failed to add user!</div>";

    header("Location: " . BASE_URL . "/view/users/list.php");
    exit;

    }
?>

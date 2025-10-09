<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/AdminModel.php';
require_once BASE_PATH . '/model/AdminPassword_Validation.php';

if (!isset($_SESSION['login'])) {
    header("Location: " . BASE_URL . "/view/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old     = $_POST['oldpass']      ?? '';
    $new     = $_POST['newpass']      ?? '';
    $confirm = $_POST['confirmpass']  ?? '';
    [$ok, $errors] = Validation::validateChangePassword($old, $new, $confirm);

    if (!$ok) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = ['oldpass' => '', 'newpass' => '', 'confirmpass' => ''];
        header("Location: " . BASE_URL . "/view/auth/change-password.php");
        exit;
    }
    $changed = AdminModel::changePassword($old, $new);
    $_SESSION['msg'] = $changed
        ? "<div class='alert alert-success'>Password changed.</div>"
        : "<div class='alert alert-danger'>Old password incorrect.</div>";

    header("Location: " . BASE_URL . "/view/auth/change-password.php");
    exit;
}
header("Location: " . BASE_URL . "/view/auth/change-password.php");
exit;

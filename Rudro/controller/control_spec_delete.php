<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/SpecializationModel.php';
if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) SpecializationModel::delete($id);

$_SESSION['msg'] = "<div class='alert alert-success'>Specialization deleted</div>";
header("Location: " . BASE_URL . "/view/specs/list.php");
exit;
?>

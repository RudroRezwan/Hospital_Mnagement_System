<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/PatientModel.php';
if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['patient_img']) || $_FILES['patient_img']['error'] !== 0) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Patient photo is required!</div>";
        header("Location: " . BASE_URL . "/view/patients/add.php");
        exit;
    }

    $allowed = ["image/jpeg","image/png","image/webp","image/gif"];
    $maxSize = 10 * 1024 * 1024; 

    if (!in_array($_FILES['patient_img']['type'], $allowed) || $_FILES['patient_img']['size'] > $maxSize) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Invalid image format/size (max 2MB)!</div>";
        header("Location: " . BASE_URL . "/view/patients/add.php");
        exit;
    }
    $dirRel = "uploads/patients/";
    $dirAbs = BASE_PATH . '/' . $dirRel;
    if (!is_dir($dirAbs)) { mkdir($dirAbs, 0777, true); }

    $ext = strtolower(pathinfo($_FILES['patient_img']['name'], PATHINFO_EXTENSION));
    $safeName = 'patient_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
    $targetRel = $dirRel . $safeName;
    $targetAbs = $dirAbs . $safeName;

    if (!move_uploaded_file($_FILES['patient_img']['tmp_name'], $targetAbs)) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Failed to upload patient photo!</div>";
        header("Location: " . BASE_URL . "/view/patients/add.php");
        exit;
    }
    $ok = PatientModel::create(['Docid'=> $_POST['Docid'] ?? '','PatientName'=> $_POST['PatientName'] ?? '','PatientContno'=> $_POST['PatientContno'] ?? '',
    'PatientEmail'=> $_POST['PatientEmail'] ?? '','PatientGender'=> $_POST['PatientGender'] ?? '','PatientAdd'=> $_POST['PatientAdd'] ?? '',
    'PatientAge'=> $_POST['PatientAge'] ?? '','PatientMedhis'=> $_POST['PatientMedhis'] ?? '','patient_img'=> $targetRel]);

    $_SESSION['msg'] = $ok? "<div class='alert alert-success'>Patient added successfully!</div>"
        : "<div class='alert alert-danger'>Failed to add patient!</div>";

    header("Location: " . BASE_URL . "/view/patients/list.php");
    exit;
}
?>

<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/DoctorModel.php';
if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id) {
    $doc = DoctorModel::find($id);

    if ($doc && !empty($doc['doctor_img'])) {
        $filePath = BASE_PATH . '/' . $doc['doctor_img'];
        if (file_exists($filePath)) {
            @unlink($filePath); 
        }
    }
    DoctorModel::delete($id);

    $_SESSION['msg'] = "<div class='alert alert-success'>Doctor deleted successfully!</div>";
} 
else {
    $_SESSION['msg'] = "<div class='alert alert-danger'>Invalid doctor ID.</div>";
}

header("Location: " . BASE_URL . "/view/doctors/list.php"); 
exit;

<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/PatientModel.php';

if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['ID']);
    $ok = PatientModel::update($id, ['Docid'=> $_POST['Docid'] ?? '','PatientName'=> $_POST['PatientName'] ?? '','PatientContno'=> $_POST['PatientContno'] ?? '','PatientEmail'=> $_POST['PatientEmail'] ?? '',
        'PatientGender'=> $_POST['PatientGender'] ?? '','PatientAdd'=> $_POST['PatientAdd'] ?? '','PatientAge'=> $_POST['PatientAge'] ?? '','PatientMedhis'=> $_POST['PatientMedhis'] ?? '',]);
    $imgPath = $_POST['existing_img'] ?? null;
    if ($ok && isset($_FILES['patient_img']) && $_FILES['patient_img']['error'] === 0) {
        $allowedType = ["image/jpeg","image/png","image/webp","image/gif"];
        $maxSize = 10*1024*1024; 

        $fileType = $_FILES['patient_img']['type'];
        $fileSize = $_FILES['patient_img']['size'];
        $tmpName  = $_FILES['patient_img']['tmp_name'];

        if (in_array($fileType, $allowedType) && $fileSize <= $maxSize) {
            $uploadDirRel = "uploads/patients/";
            $uploadDirAbs = BASE_PATH . '/' . $uploadDirRel;
            if (!is_dir($uploadDirAbs)) { mkdir($uploadDirAbs, 0777, true); }

            $ext = strtolower(pathinfo($_FILES["patient_img"]["name"], PATHINFO_EXTENSION));
            $safeName = 'patient_' . $id . '_' . time() . '.' . $ext;
            $targetRel = $uploadDirRel . $safeName;
            $targetAbs = $uploadDirAbs . $safeName;

            if (move_uploaded_file($tmpName, $targetAbs)) {
                $old = PatientModel::find($id);
                if ($old && !empty($old['patient_img'])) {
                    $oldPath = BASE_PATH . '/' . $old['patient_img'];
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                PatientModel::updateImage($id, $targetRel);
            }
        }
    }

    $_SESSION['msg'] = $ok? "<div class='alert alert-success'>Patient updated successfully</div>"
        : "<div class='alert alert-danger'>Patient update failed</div>";

    header("Location: " . BASE_URL . "/view/patients/edit.php?id=" . $id); 
    exit;
}
?>

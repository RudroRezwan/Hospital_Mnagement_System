<?php
session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}
require_once BASE_PATH . '/model/mydb.php';
require_once BASE_PATH . '/model/DoctorModel.php';

$imageErr = "";
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
    $specilization = trim($_POST['specilization'] ?? '');
    $doctorName    = trim($_POST['doctorName'] ?? '');
    $address       = trim($_POST['address'] ?? '');
    $docFees       = trim($_POST['docFees'] ?? '');
    $contactno     = trim($_POST['contactno'] ?? '');
    $docEmail      = trim($_POST['docEmail'] ?? '');
    $password      = trim($_POST['password'] ?? '');

    if ($specilization === '' || $doctorName === '' || $docEmail === '' || $password === '') {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Required fields are missing.</div>";
        header("Location: " . BASE_URL . "/view/doctors/add.php");
        exit;
    }
    $imgPath = null;
    $hasErr  = false;

    if (isset($_FILES["doctor_img"]) && ($_FILES["doctor_img"]["error"] === 0)) {

        $allowedType = ["image/jpeg", "image/png", "image/webp", "image/gif"];
        $maxSize     = 10 * 1024 * 1024;

        $fileType = $_FILES["doctor_img"]["type"];
        $fileSize = $_FILES["doctor_img"]["size"];
        $tmpName  = $_FILES["doctor_img"]["tmp_name"];

        if (!in_array($fileType, $allowedType, true)) {
            $hasErr = true;
            $imageErr = "Unsupported Type. Allowed: JPG, PNG, WEBP, GIF";
        } 
        elseif ($fileSize > $maxSize) {
            $hasErr = true;
            $imageErr = "File is Too Large (max 2 MB).";
        } 
        else {
            $uploadDirRel = "uploads/doctors/";                
            $uploadDirAbs = BASE_PATH . '/' . $uploadDirRel;

            if (!is_dir($uploadDirAbs)) {
                @mkdir($uploadDirAbs, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES["doctor_img"]["name"], PATHINFO_EXTENSION));
            $safeName = 'doctor_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;

            $targetRel = $uploadDirRel . $safeName;
            $targetAbs = $uploadDirAbs . $safeName;

            if (!move_uploaded_file($tmpName, $targetAbs)) {
                $hasErr = true;
                $imageErr = "Failed to move uploaded file.";
            } else {
                $imgPath = $targetRel;
            }
        }
    } 
    elseif (!empty($_FILES["doctor_img"]["name"])) {
        $hasErr = true;
        $imageErr = "Upload error code: " . (int)($_FILES["doctor_img"]["error"]);
    }

    if ($hasErr) {
        $_SESSION['imageErr'] = $imageErr;
        $_SESSION['msg'] = "<div class='alert alert-warning'>Doctor added but issue with image: $imageErr</div>";
        header("Location: " . BASE_URL . "/view/doctors/add.php");
        exit;
    }
    $doctor = ['specilization' => $specilization, 'doctorName'=> $doctorName,'address'=> $address,'docFees'=> $docFees,'contactno'=> $contactno,'docEmail'=> $docEmail,'password'=> $password,'doctor_img'=> $imgPath];
    $ok = DoctorModel::create($doctor);
    $_SESSION['msg'] = $ok? "<div class='alert alert-success'>Doctor created successfully.</div>"
        : "<div class='alert alert-danger'>Failed to create doctor (duplicate email?).</div>";

    header("Location: " . BASE_URL . "/view/doctors/add.php");
    exit;
}
header("Location: " . BASE_URL . "/view/doctors/add.php");
exit;
?>

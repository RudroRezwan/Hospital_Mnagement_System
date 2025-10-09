<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/DoctorModel.php';
require_once BASE_PATH . '/model/mydb.php';
if (!isset($_SESSION['login'])) {
    header("Location: " . BASE_URL . "/view/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $doctor = ['specilization' => $_POST['specilization'],'doctorName'=> $_POST['doctorName'],'address'=> $_POST['address'],'docFees'=> $_POST['docFees'],'contactno'=> $_POST['contactno'],'docEmail'=> $_POST['docEmail'],'password'=> $_POST['password']];

    $imgPath = $_POST['existing_img'] ?? null;

    if (isset($_FILES['doctor_img']) && $_FILES['doctor_img']['error'] === 0) {
        $allowedType = ["image/jpeg", "image/png", "image/webp", "image/gif"];
        $maxSize = 10 * 1024 * 1024;

        $fileType = $_FILES['doctor_img']['type'];
        $fileSize = $_FILES['doctor_img']['size'];
        $tmpName  = $_FILES['doctor_img']['tmp_name'];

        if (in_array($fileType, $allowedType) && $fileSize <= $maxSize) {
            $uploadDirRel = "uploads/doctors/";
            $uploadDirAbs = BASE_PATH . '/' . $uploadDirRel;
            if (!is_dir($uploadDirAbs)) {
                mkdir($uploadDirAbs, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES["doctor_img"]["name"], PATHINFO_EXTENSION));
            $safeName = 'doctor_' . $id . '_' . time() . '.' . $ext;
            $targetRel = $uploadDirRel . $safeName;
            $targetAbs = $uploadDirAbs . $safeName;

            if (move_uploaded_file($tmpName, $targetAbs)) {
                if (!empty($imgPath) && file_exists(BASE_PATH . '/' . $imgPath)) {
                    @unlink(BASE_PATH . '/' . $imgPath);
                }
                $imgPath = $targetRel;
                DoctorModel::updateImage($id, $imgPath);
            }
        }
    }
    $ok = DoctorModel::update($id, $doctor);
    $_SESSION['msg'] = $ok? "<div class='alert alert-success'>Doctor updated successfully.</div>"
        : "<div class='alert alert-danger'>Failed to update doctor.</div>";

    header("Location: " . BASE_URL . "/view/doctors/edit.php?id=" . $id);
    exit;
}
?>

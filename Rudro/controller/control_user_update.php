<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/UserModel.php';
if (!isset($_SESSION['login'])) { 
    header("Location: " . BASE_URL . "/view/auth/login.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $ok = UserModel::update($id, ['fullName'=> $_POST['fullName'] ?? '','address'=> $_POST['address'] ?? '','city'=> $_POST['city'] ?? '',
        'gender'=> $_POST['gender'] ?? '','email'=> $_POST['email'] ?? '','password'=> $_POST['password'] ?? '','contactno'=> $_POST['contactno'] ?? '',]);
    $_SESSION['msg'] = $ok 
        ? "<div class='alert alert-success'>User updated successfully.</div>"
        : "<div class='alert alert-danger'>Update failed.</div>";
    if ($ok && isset($_FILES['user_img']) && $_FILES['user_img']['error'] === 0) {
        $allowedType = ["image/jpeg","image/png","image/webp","image/gif"];
        $maxSize = 10 * 1024 * 1024;

        $fileType = $_FILES['user_img']['type'];
        $fileSize = $_FILES['user_img']['size'];
        $tmpName  = $_FILES['user_img']['tmp_name'];

        if (in_array($fileType, $allowedType) && $fileSize <= $maxSize) {
            $uploadDirRel = "uploads/users/";
            $uploadDirAbs = BASE_PATH . '/' . $uploadDirRel;

            if (!is_dir($uploadDirAbs)) { 
                mkdir($uploadDirAbs, 0777, true); 
            }

            $ext = strtolower(pathinfo($_FILES['user_img']['name'], PATHINFO_EXTENSION));
            $safeName = 'user_' . $id . '_' . time() . '.' . $ext;
            $targetRel = $uploadDirRel . $safeName;
            $targetAbs = $uploadDirAbs . $safeName;

            if (move_uploaded_file($tmpName, $targetAbs)) {
                $old = UserModel::find($id);
                if ($old && !empty($old['user_img'])) {
                    $oldPath = BASE_PATH . '/' . $old['user_img'];
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                UserModel::updateImage($id, $targetRel);
            }
        }
    }
    header("Location: " . BASE_URL . "/view/users/edit.php?id=" . $id);
    exit;
}
?>

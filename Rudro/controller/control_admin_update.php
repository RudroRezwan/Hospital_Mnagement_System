<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once BASE_PATH . '/model/AdminModel.php';
if (!isset($_SESSION['login'])) 
{
    header("Location: " . BASE_URL . "/view/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
    $id = intval($_POST['id']);
    $username = $_POST['a_username'] ?? '';
    $password = $_POST['a_password'] ?? '';
    $imgPath = $_POST['existing_img'] ?? null;

    $ok = AdminModel::update($id, ['a_username' => $username,'a_password' => $password]);

    if ($ok && isset($_FILES['admin_img']) && $_FILES['admin_img']['error'] === 0) {
        $allowed = ["image/jpeg","image/png","image/webp","image/gif"];
        $maxSize = 2 * 1024 * 1024;

        if (in_array($_FILES['admin_img']['type'], $allowed) && $_FILES['admin_img']['size'] <= $maxSize) {

            $dirRel = "uploads/admins/";
            $dirAbs = BASE_PATH . '/' . $dirRel;
            if (!is_dir($dirAbs)) mkdir($dirAbs, 0777, true);

            $ext = strtolower(pathinfo($_FILES['admin_img']['name'], PATHINFO_EXTENSION));
            $safeName = 'admin_' . $id . '_' . time() . '.' . $ext;
            $targetRel = $dirRel . $safeName;
            $targetAbs = $dirAbs . $safeName;

            if (move_uploaded_file($_FILES['admin_img']['tmp_name'], $targetAbs)) {
                if (!empty($imgPath) && file_exists(BASE_PATH . '/' . $imgPath)) {
                    @unlink(BASE_PATH . '/' . $imgPath);
                }
                AdminModel::updateImage($id, $targetRel);
            }
        }
    }

    $_SESSION['msg'] = $ok? "<div class='alert alert-success'>Admin updated successfully!</div>"
        : "<div class='alert alert-danger'>Update failed!</div>";
    header("Location: " . BASE_URL . "/view/admins/edit.php?id=" . $id);
    exit;
}
?>
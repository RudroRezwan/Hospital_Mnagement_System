<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['login'])) 
{
    header("Location: " . BASE_URL . "/view/auth/login.php");
    exit;
}

require_once BASE_PATH . '/model/mydb.php';
require_once BASE_PATH . '/model/AdminModel.php';

$imageErr = "";
$msg = "";

if (isset($_POST["submit"])) 
    {
  
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if ($username === '' || $password === '') 
    {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Username and password are required.</div>";
        header("Location: " . BASE_URL . "/view/admins/add.php");
        exit;
    }
    if ($password !== $confirm) 
    {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Password and confirm password do not match.</div>";
        header("Location: " . BASE_URL . "/view/admins/add.php");
        exit;
    }

    $imgPath = null;
    $hasErr  = false;

    if (isset($_FILES["imageInput"]) && ($_FILES["imageInput"]["error"] === 0)) 
        {
        $allowedType = ["image/jpeg", "image/png", "image/webp", "image/gif"];
        $maxSize     = 10 * 1024 * 1024; 

        $fileType = $_FILES["imageInput"]["type"];
        $fileSize = $_FILES["imageInput"]["size"];
        $tmpName  = $_FILES["imageInput"]["tmp_name"];

        if (!in_array($fileType, $allowedType, true)) 
        {
            $hasErr = true;
            $imageErr = "Unsupported Type";
        } 
        elseif ($fileSize > $maxSize) 
        {
            $hasErr = true;
            $imageErr = "File is Too Large";
        } 
        else 
        {
            $uploadDirRel = "uploads/admins/"; 
            $uploadDirAbs = BASE_PATH . '/' . $uploadDirRel;

        if (!is_dir($uploadDirAbs)) 
        {
                @mkdir($uploadDirAbs, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES["imageInput"]["name"], PATHINFO_EXTENSION));
        $safeName = 'admin_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;

        $targetRel = $uploadDirRel . $safeName; 
        $targetAbs = $uploadDirAbs . $safeName; 

        if (!move_uploaded_file($tmpName, $targetAbs)) 
        {
                $hasErr = true;
                $imageErr = "Failed to move uploaded file";
        } 
        else 
        {
                $imgPath = $targetRel;
        }
        }
    } 
    elseif (!empty($_FILES["imageInput"]["name"])) 
    {
        $hasErr = true;
        $imageErr = "Upload error code: " . (int)($_FILES["imageInput"]["error"]);
    }

    if ($hasErr) 
    {
        $_SESSION['imageErr'] = $imageErr;
        $_SESSION['msg'] = "<div class='alert alert-warning'>Please fix the highlighted upload issue.</div>";
        header("Location: " . BASE_URL . "/view/admins/add.php");
        exit;
    }
    $ok = AdminModel::createAdmin($username, $password, $imgPath);
    $_SESSION['msg'] = $ok? "<div class='alert alert-success'>Admin created successfully.</div>"
        : "<div class='alert alert-danger'>Failed to create admin (username duplicate?).</div>";

    header("Location: " . BASE_URL . "/view/admins/add.php");
    exit;
}

header("Location: " . BASE_URL . "/view/admins/add.php");
exit;
?>

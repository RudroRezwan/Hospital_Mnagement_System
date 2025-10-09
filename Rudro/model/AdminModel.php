<?php
require_once __DIR__ . '/mydb.php';

class AdminModel
{

    public static function changePassword(string $old, string $new): bool
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT id FROM admin WHERE a_password=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $old);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (!$res || !$res->num_rows) {
            return false;
        }
        $stmt2 = mysqli_prepare($db, "UPDATE admin SET a_password=? WHERE a_password=?");
        mysqli_stmt_bind_param($stmt2, "ss", $new, $old);
        return mysqli_stmt_execute($stmt2);
    }

    public static function changePasswordById(int $adminId, string $old, string $new): bool
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT id FROM admin WHERE id=? AND a_password=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "is", $adminId, $old);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (!$res || !$res->num_rows) {
            return false;
        }
        $stmt2 = mysqli_prepare($db, "UPDATE admin SET a_password=? WHERE id=?");
        mysqli_stmt_bind_param($stmt2, "si", $new, $adminId);
        return mysqli_stmt_execute($stmt2);
    }

    public static function createAdmin(string $username, string $password, ?string $imgPath): bool
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "INSERT INTO admin (a_username, a_password, admin_img) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $username, $password, $imgPath);
        return mysqli_stmt_execute($stmt);
    }

    public static function all()
    {
        $db = getDBConnection();
        return mysqli_query($db, "SELECT id, a_username, admin_img FROM admin ORDER BY id DESC");
    }

    public static function find(int $id): ?array
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT id, a_username, admin_img FROM admin WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        return $res && $res->num_rows ? $res->fetch_assoc() : null;
    }

    public static function deleteById(int $id): bool
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "DELETE FROM admin WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public static function updateImage(int $id, ?string $relPath): bool
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "UPDATE admin SET admin_img=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $relPath, $id);
        return mysqli_stmt_execute($stmt);
    }

    public static function checkLogin(string $username, string $password): ?array
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT id, a_username, admin_img FROM admin WHERE a_username=? AND a_password=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        return $res && $res->num_rows ? $res->fetch_assoc() : null;
    }
}
?>

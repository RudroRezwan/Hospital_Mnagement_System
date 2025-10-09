<?php
require_once __DIR__ . '/mydb.php';

class UserModel 
{
    public static function all() 
    {
        $db = getDBConnection();
        return mysqli_query($db, "SELECT * FROM user ORDER BY id ASC");
    }

    public static function find(int $id): ?array 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT * FROM user WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        return $res && $res->num_rows ? $res->fetch_assoc() : null;
    }

    public static function create(array $u): bool 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db,"INSERT INTO user (fullName, address, city, gender, email, password, contactno, user_img) VALUES (?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,"ssssssis",$u['fullName'],$u['address'],$u['city'],$u['gender'],$u['email'],$u['password'],$u['contactno'],$u['user_img']);
        return mysqli_stmt_execute($stmt);
    }

    public static function update(int $id, array $u): bool 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db,"UPDATE user SET fullName=?, address=?, city=?, gender=?, email=?, password=?, contactno=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,"sssssisi",$u['fullName'],$u['address'],$u['city'],$u['gender'],$u['email'],$u['password'],$u['contactno'],$id);
        return mysqli_stmt_execute($stmt);
    }

    public static function delete(int $id): bool 
    {
        $user = self::find($id);
        if ($user && !empty($user['user_img'])) 
            {
            $filePath = __DIR__ . '/../' . $user['user_img'];
            if (file_exists($filePath)) 
            {
                @unlink($filePath);
            }
        }
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "DELETE FROM user WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public static function updateImage(int $id, ?string $relPath): bool 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "UPDATE user SET user_img=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $relPath, $id);
        return mysqli_stmt_execute($stmt);
    }

    public static function count(): int 
    {
        $db = getDBConnection();
        $res = mysqli_query($db, "SELECT COUNT(*) AS c FROM user");
        $row = $res ? $res->fetch_assoc() : ['c' => 0];
        return intval($row['c']);
    }
}
?>

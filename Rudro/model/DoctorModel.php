<?php
require_once __DIR__ . '/mydb.php';

class DoctorModel 
{

    public static function all() 
    {
        $db = getDBConnection();
        return mysqli_query($db,"SELECT id, specilization, doctorName, address, docFees, contactno, docEmail, doctor_img FROM doctors ORDER BY id DESC");
    }

    public static function find($id) 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT * FROM doctors WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        return $res ? $res->fetch_assoc() : null;
    }

    public static function create($d) 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare(
            $db,
            "INSERT INTO doctors (specilization, doctorName, address, docFees, contactno, docEmail, password, doctor_img) 
             VALUES (?,?,?,?,?,?,?,?)" );
        mysqli_stmt_bind_param($stmt,"ssssisss",$d['specilization'],$d['doctorName'],$d['address'],$d['docFees'], $d['contactno'],$d['docEmail'],$d['password'],$d['doctor_img']);
        return mysqli_stmt_execute($stmt);
    }

    public static function update($id, $d) 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db,"UPDATE doctors SET specilization=?, doctorName=?, address=?, docFees=?, contactno=?, docEmail=?, password=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,"ssssissi",$d['specilization'],$d['doctorName'],$d['address'],$d['docFees'],$d['contactno'],$d['docEmail'],$d['password'],$id);
        return mysqli_stmt_execute($stmt);
    }

    public static function delete($id) {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "DELETE FROM doctors WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public static function count() {
        $db = getDBConnection();
        $res = mysqli_query($db, "SELECT COUNT(*) AS c FROM doctors");
        $row = $res ? $res->fetch_assoc() : ['c' => 0];
        return $row['c'];
    }

    public static function updateImage(int $id, ?string $relPath): bool {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "UPDATE doctors SET doctor_img=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $relPath, $id);
        return mysqli_stmt_execute($stmt);
    }
}
?>

<?php
require_once __DIR__ . '/mydb.php';

class PatientModel 
{
    public static function all() 
    {
        $db = getDBConnection();
        return mysqli_query($db, "SELECT * FROM tblpatient ORDER BY ID DESC");
    }

    public static function find(int $id): ?array 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT * FROM tblpatient WHERE ID=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        return $res && $res->num_rows ? $res->fetch_assoc() : null;
    }

    public static function create(array $p): bool 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db,"INSERT INTO tblpatient(Docid, PatientName, PatientContno, PatientEmail, PatientGender, PatientAdd, PatientAge, PatientMedhis, patient_img)VALUES (?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,"isissssss",$p['Docid'],$p['PatientName'],$p['PatientContno'],$p['PatientEmail'],$p['PatientGender'],$p['PatientAdd'],$p['PatientAge'],$p['PatientMedhis'],$p['patient_img']);
        return mysqli_stmt_execute($stmt);
    }

    public static function update(int $id, array $p): bool
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db,"UPDATE tblpatient SET Docid=?, PatientName=?, PatientContno=?, PatientEmail=?, PatientGender=?, PatientAdd=?, PatientAge=?, PatientMedhis=? WHERE ID=?");
        mysqli_stmt_bind_param($stmt,"isisssssi",$p['Docid'],$p['PatientName'],$p['PatientContno'],$p['PatientEmail'],$p['PatientGender'],$p['PatientAdd'],$p['PatientAge'],$p['PatientMedhis'],$id);
        return mysqli_stmt_execute($stmt);
    }

   public static function delete(int $id): bool 
   {
    $patient = self::find($id);
    if ($patient && !empty($patient['patient_img'])) 
        {
        $filePath = __DIR__ . '/../' . $patient['patient_img'];
        if (file_exists($filePath))
        {
            @unlink($filePath);
        }
    }
    $db = getDBConnection();
    $stmt = mysqli_prepare($db, "DELETE FROM tblpatient WHERE ID=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    return mysqli_stmt_execute($stmt);
}


    public static function count(): int 
    {
        $db = getDBConnection();
        $res = mysqli_query($db, "SELECT COUNT(*) AS c FROM tblpatient");
        $row = $res ? $res->fetch_assoc() : ['c' => 0];
        return intval($row['c']);
    }

    public static function updateImage(int $id, ?string $relPath): bool 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "UPDATE tblpatient SET patient_img=? WHERE ID=?");
        mysqli_stmt_bind_param($stmt, "si", $relPath, $id);
        return mysqli_stmt_execute($stmt);
    }
}
?>

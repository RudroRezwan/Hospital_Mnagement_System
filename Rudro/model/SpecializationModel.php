<?php
require_once __DIR__ . '/mydb.php';

class SpecializationModel 
{
    public static function all() 
    {
        $db = getDBConnection();
        return mysqli_query($db, "SELECT * FROM doctorspecilization ORDER BY id ASC");
    }

    public static function find($id) 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "SELECT * FROM doctorspecilization WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt)->fetch_assoc();
    }

    public static function create(string $spec) 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "INSERT INTO doctorspecilization (specilization) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $spec);
        return mysqli_stmt_execute($stmt);
    }

   public static function update(int $id, string $spec) 
   {
    $db = getDBConnection();
    $stmt = mysqli_prepare($db, "UPDATE doctorspecilization SET specilization=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $spec, $id);
    return mysqli_stmt_execute($stmt);
    }

    public static function delete($id) 
    {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "DELETE FROM doctorspecilization WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public static function count() 
    {
        $db = getDBConnection();
        $r = mysqli_query($db, "SELECT COUNT(*) c FROM doctorspecilization");
        return $r->fetch_assoc()['c'];
    }
}
?>

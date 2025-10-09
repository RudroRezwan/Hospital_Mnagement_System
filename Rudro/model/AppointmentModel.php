<?php
require_once __DIR__ . '/mydb.php';

class AppointmentModel 
{
    public static function historyAll() {
        $db = getDBConnection();
        return mysqli_query($db, "SELECT * FROM appointment ORDER BY id DESC");
    }

   public static function countAll() 
   {
    $db = getDBConnection();
    $r = mysqli_query($db, "SELECT COUNT(*) AS c FROM appointment");
    $row = $r->fetch_assoc();
    return $row['c'];
    }

    public static function countDistinctPatients() 
    {
    $db = getDBConnection();
    $r = mysqli_query($db, "SELECT COUNT(DISTINCT userId) AS c FROM appointment");
    $row = $r->fetch_assoc();
    return $row['c'];
    }


    public static function delete($id) {
        $db = getDBConnection();
        $stmt = mysqli_prepare($db, "DELETE FROM appointment WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }
}
?>

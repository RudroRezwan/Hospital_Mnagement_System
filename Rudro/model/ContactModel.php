<?php
require_once __DIR__ . '/mydb.php';

class ContactModel {
   public static function countAll() 
    {
    $db = getDBConnection();
    $r = mysqli_query($db, "SELECT COUNT(*) AS c FROM tblcontactus"); // table is tblcontactus
    $row = $r->fetch_assoc();
    return $row['c'];
    }

    public static function listFiltered($filter) {
        $db = getDBConnection();
        if ($filter === 'done') 
        { $sql = "SELECT id, fullname, email, contactno, message, date, IFNULL(status,'notdone') AS status
                    FROM tblcontactus WHERE status='done' ORDER BY id DESC";
            return mysqli_query($db, $sql);
        } 
        elseif ($filter === 'notdone') 
        { $sql = "SELECT id, fullname, email, contactno, message, date, IFNULL(status,'notdone') AS status
                    FROM tblcontactus WHERE (status IS NULL OR status='notdone') ORDER BY id DESC";
            return mysqli_query($db, $sql);
        } 
        else 
        { $sql = "SELECT id, fullname, email, contactno, message, date, IFNULL(status,'notdone') AS status
                    FROM tblcontactus ORDER BY id DESC";
            return mysqli_query($db, $sql);
        }
    }

    public static function updateStatus($id, $status) 
    {
        $db = getDBConnection();
        $status = ($status === 'done') ? 'done' : 'notdone';
        $stmt = mysqli_prepare($db, "UPDATE tblcontactus SET status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        return mysqli_stmt_execute($stmt);
    }
}
?>

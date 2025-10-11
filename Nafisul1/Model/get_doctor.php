<?php
require_once('../include/config.php');

if (!empty($_POST['specilizationid'])) {
    $spec = $_POST['specilizationid'];
    if ($stmt = mysqli_prepare($con, "SELECT id, doctorName FROM doctors WHERE specilization = ? ORDER BY doctorName")) {
        mysqli_stmt_bind_param($stmt, "s", $spec);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        echo '<option value="">Select Doctor</option>';
        while ($row = mysqli_fetch_assoc($res)) {
            echo '<option value="'.htmlspecialchars($row['id']).'">'.htmlspecialchars($row['doctorName']).'</option>';
        }
        mysqli_stmt_close($stmt);
    }
    exit;
}

if (!empty($_POST['doctor'])) {
    $docId = (int)$_POST['doctor'];
    if ($stmt = mysqli_prepare($con, "SELECT docFees FROM doctors WHERE id = ? LIMIT 1")) {
        mysqli_stmt_bind_param($stmt, "i", $docId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        echo '<option value="">Select fee</option>';
        if ($row = mysqli_fetch_assoc($res)) {
            $fee = (int)$row['docFees'];
            echo '<option value="'.$fee.'">'.$fee.'</option>';
        }
        mysqli_stmt_close($stmt);
    }
    exit;
}
?>

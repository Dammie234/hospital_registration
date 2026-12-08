<?php
function next_hospital_number($conn)
{
    $res = mysqli_query($conn, "SELECT MAX(id)+1 FROM patients");
    $row = mysqli_fetch_row($res);
    $next = $row[0];
    if (!$next) {
        $next = 1;
    }
    return 'HRS-' . date('Y') . '-' . str_pad($next, 5, '0', STR_PAD_LEFT);
}
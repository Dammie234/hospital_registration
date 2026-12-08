<?php
// db connection - used by every page
$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = 'root';
$db_name = 'hospital_registration';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, 8889);
// keep old error behaviour after PHP upgrade
mysqli_report(MYSQLI_REPORT_OFF);

if (!$conn) {
    die('Database connection problem.');
}

mysqli_set_charset($conn, 'latin1');
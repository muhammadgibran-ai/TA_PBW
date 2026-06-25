<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'depottelur88';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($servername, $username, $password, $database);
$db_error = '';

if (!$conn) {
    $db_error = mysqli_connect_error();
}

function database_connected()
{
    global $conn;

    return $conn instanceof mysqli;
}

function database_error_message()
{
    global $db_error;

    return $db_error ?: 'Database belum dapat dihubungi.';
}
?>

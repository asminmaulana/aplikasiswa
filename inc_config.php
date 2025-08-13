<?php
// inc_config.php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // sesuaikan
$DB_NAME = 'asmin_app';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
?>

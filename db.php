<?php
$host = "localhost";
$user = "root";
$password = ""; // default XAMPP password is empty
$dbname = "ecommerce_kpss"; // create this DB in phpMyAdmin

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
$host = "localhost"; // Host database
$user = "root"; // Username database
$pass = ""; // Password database
$dbname = "demokukuh"; // Nama database

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

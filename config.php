<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "demokukuh";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

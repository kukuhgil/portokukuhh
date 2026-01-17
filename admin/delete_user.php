<?php
session_start();
include 'db.php'; // Koneksi ke database

// Cek apakah yang mengakses adalah admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id'])) {
    $userId = $_GET['id'];

    // Hapus user dari database
    $sql = "DELETE FROM users WHERE id = '$userId'";

    if ($conn->query($sql) === TRUE) {
        header('Location: manage_users.php');
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

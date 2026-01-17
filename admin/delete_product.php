<?php
session_start();
include 'db.php'; // Koneksi ke database

if (isset($_GET['id'])) {
    $productId = $_GET['id'];

    $sql = "DELETE FROM products WHERE id = '$productId'";
    if ($conn->query($sql) === TRUE) {
        header('Location: products.php'); // Redirect ke halaman produk
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<?php
session_start();
include 'admin/db.php';

// Memeriksa apakah ID produk dikirim melalui URL
if (isset($_GET['id'])) {
    $productId = $_GET['id'];

    // Mengambil detail produk dari database berdasarkan ID
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika produk ditemukan
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "Produk tidak ditemukan.";
        exit();
    }
} else {
    echo "ID produk tidak ditemukan.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <title>Detail Produk - <?php echo $product['name']; ?></title>
</head>
<body>
    <?php include "layout/header.php"; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid">
            </div>
            <div class="col-md-6">
                <h2><?php echo $product['name']; ?></h2>
                <p class="text-muted">Harga: $<?php echo number_format($product['price'], 2); ?></p>
                <p><strong>About: <br><br></strong> <?php echo $product['description']; ?></p>
                <a href="cart.php?action=add&id=<?php echo $product['id']; ?>&name=<?php echo urlencode($product['name']); ?>&price=<?php echo $product['price']; ?>&image=<?php echo urlencode($product['image']); ?>" class="btn btn-primary">Beli Tiket</a>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <?php include "layout/footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
session_start();
include "config.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['action']) && $_GET['action'] == 'decrease' && isset($_GET['id'])) {
    $productId = $_GET['id'];

    foreach ($_SESSION['cart'] as $key => &$item) {
        if ($item['id'] == $productId) {
            if ($item['quantity'] > 1) {
                $item['quantity']--;
            } else {
                unset($_SESSION['cart'][$key]);
            }
            break;
        }
    }

    header('Location: cart.php');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'increase' && isset($_GET['id'])) {
    $productId = $_GET['id'];

    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $productId) {
            $item['quantity']++;
            break;
        }
    }

    header('Location: cart.php');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $productId = $_GET['id'];
    $productName = $_GET['name'];
    $productPrice = $_GET['price'];
    $productImage = $_GET['image'];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $productId) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }

    // Jika produk belum ada di keranjang, tambahkan produk baru
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $productId,
            'name' => $productName,
            'price' => $productPrice,
            'quantity' => 1,
            'image' => $productImage
        ];
    }

    header('Location: cart.php');
    exit();
}

// Menyimpan cart ke database saat checkout
if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Silakan login terlebih dahulu'); window.location.href = 'login.php';</script>";
        exit();
    }

    $userId = $_SESSION['user_id'];
    $totalAmount = 0;

    // Menyimpan setiap item di keranjang ke database
    foreach ($_SESSION['cart'] as $item) {
        $productId = $item['id'];
        $productName = $item['name'];
        $productPrice = $item['price'];
        $quantity = $item['quantity'];
        $totalPrice = $productPrice * $quantity;
        $totalAmount += $totalPrice;

        $query = "INSERT INTO cart_items (user_id, product_id, product_name, product_price, quantity, total_price) 
                  VALUES ('$userId', '$productId', '$productName', '$productPrice', '$quantity', '$totalPrice')";
        $result = mysqli_query($conn, $query);
    }

    if ($result) {
        // Kosongkan keranjang setelah checkout
        $_SESSION['cart'] = [];
        echo "<script>alert('Checkout berhasil!'); window.location.href = 'checkout.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat melakukan checkout. Silakan coba lagi.'); window.location.href = 'cart.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Demo Online Store</title>
</head>
<body>
    <?php include "layout/header.php"; ?>

    <div class="container my-5">
        <h1>Keranjang Belanja</h1>
        <?php if (empty($_SESSION['cart'])) { ?>
            <p>Keranjang Anda kosong. Silakan pilih produk untuk ditambahkan ke keranjang. <br><br></p>
        <?php } else { ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Fungsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $item) { 
                        $productId = $item['id'];
                        $queryImage = "SELECT image FROM products WHERE id = '$productId'";
                        $resultImage = mysqli_query($conn, $queryImage);
                        $productImage = mysqli_fetch_assoc($resultImage)['image'];

                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                        <tr>
                            <td>
                                <img src="<?php echo $productImage; ?>" alt="<?php echo $item['name']; ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            </td>
                            <td><?php echo $item['name']; ?></td>
                            <td><?php echo '$' . number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo '$' . number_format($subtotal, 2); ?></td>
                            <td>
                                <a href="cart.php?action=increase&id=<?php echo $item['id']; ?>" class="btn btn-success">+</a>
                                <a href="cart.php?action=decrease&id=<?php echo $item['id']; ?>" class="btn btn-danger">-</a>
                            </td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="4"><strong>Total</strong></td>
                        <td><strong><?php echo '$' . number_format($total, 2); ?></strong></td>
                    </tr>
                </tbody>
            </table>

            <form method="POST" action="cart.php">
                <button type="submit" name="checkout" class="btn btn-primary">Lanjutkan Pembayaran</button>
            </form>
            <a href="index.php" class="btn btn-secondary">Kembali ke Halaman Utama</a>
        <?php } ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <?php include "layout/footer.php"; ?>
</body>
</html>

<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location.href = 'login.php';</script>";
    exit();
}

$userId = $_SESSION['user_id'];

if (empty($_SESSION['cart'])) {
    $query = "SELECT p.id, p.name, p.price, ci.quantity 
              FROM cart_items ci 
              JOIN products p ON ci.product_id = p.id 
              WHERE ci.user_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $_SESSION['cart'] = [];

    // Menyimpan hasil query ke session cart
    while ($row = $result->fetch_assoc()) {
        $_SESSION['cart'][] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'quantity' => $row['quantity']
        ];
    }
}

if (isset($_POST['checkout'])) {
    // Ambil data dari form checkout dan validasi
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['number']);
    $orderDate = $_POST['order_date'];

    if (empty($name) || empty($email) || empty($number) || empty($orderDate)) {
        echo "<script>alert('Semua field harus diisi!');</script>";
        exit();
    }

    $orderID = "#" . strtoupper(substr(uniqid(), -8));

    // Hitung total harga pesanan
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Simpan data pengguna dalam session
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    $_SESSION['phone'] = $number;
    $_SESSION['order_date'] = $orderDate;
    $_SESSION['orderID'] = $orderID;

    if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    } else {
        echo "<script>alert('Anda harus login terlebih dahulu!'); window.location.href = 'login.php';</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_id, order_date, total_amount, nama, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdsss", $userId, $orderID, $orderDate, $total, $name, $email, $number);

    if ($stmt->execute()) {
        // Ambil ID pesanan yang baru dibuat
        $orderId = $stmt->insert_id;

        $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $productId = $item['id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            $itemTotal = $price * $quantity;

            $stmtItem->bind_param("iiidd", $orderId, $productId, $quantity, $price, $itemTotal);
            $stmtItem->execute();
        }

        unset($_SESSION['cart']);
        
        header('Location: payment.php');
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $stmtItem->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <title>Checkout</title>
</head>
<body>
    <?php include "layout/header.php"; ?>

    <div class="container mt-5">
        <h1 class="text-center">Checkout</h1>

        <div class="row">
            <div class="col-md-8">
                <h3>Daftar Produk</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($_SESSION['cart'] as $item) {
                            $itemTotal = $item['price'] * $item['quantity'];
                            $total += $itemTotal;
                            echo "<tr>
                                    <td>{$item['name']}</td>
                                    <td>\${$item['price']}</td>
                                    <td>{$item['quantity']}</td>
                                    <td>\${$itemTotal}</td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <h3>Total: $<?php echo number_format($total, 2); ?></h3>
            </div>

            <div class="col-md-4">
                <h3>Informasi Pembeli</h3>
                <form method="POST" action="checkout.php">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="number">Nomor Telepon</label>
                        <input type="tel" class="form-control" id="number" name="number" required maxlength="15" pattern="[0-9]+" title="Nomor telepon hanya boleh berisi angka. Maksimal 15 digit.">
                    </div>
                    <div class="form-group">
                        <label for="order_date">Tanggal Pemesanan</label>
                        <input type="date" class="form-control" id="order_date" name="order_date" required>
                    </div>
                    <button type="submit" name="checkout" class="btn btn-primary btn-block">Selesaikan Pembelian</button>
                </form>
                <br>
                <br>
            </div>
        </div>
    </div>

    <?php include "layout/footer.php"; ?>
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById("order_date").value = today;
        });
    </script>
</body>
</html>

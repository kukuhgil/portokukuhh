<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu untuk melanjutkan pembayaran.'); window.location.href = 'login.php';</script>";
    exit();
}

// Ambil order_id dari session
$orderID = isset($_SESSION['orderID']) ? $_SESSION['orderID'] : '';

$query = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $orderID);  // Mengikat orderID ke query
$stmt->execute();
$result = $stmt->get_result();

// Mengecek apakah order ditemukan
if ($result->num_rows > 0) {
    $orderData = $result->fetch_assoc();  // Ambil data order dalam bentuk array
    $name = $orderData['nama'];
    $email = $orderData['email'];
    $phone = $orderData['phone'];
    $orderDate = $orderData['order_date'];
    $totalAmount = $orderData['total_amount'];
} else {
    echo "<script>alert('Order tidak ditemukan.'); window.location.href = 'index.php';</script>";
    exit();
}

// Menyimpan data pembayaran ke dalam tabel payments
$queryInsertPayment = "INSERT INTO payments (order_id, user_id, payment_method, amount, payment_status) 
                        VALUES (?, ?, ?, ?, 'Pending')";
$stmtInsert = $conn->prepare($queryInsertPayment);
$stmtInsert->bind_param("sisd", $orderID, $userID, $paymentMethod, $totalAmount);

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "layout/header.php"; ?>
    <div class="container mt-5">
        <h2 class="text-center my-5">Halaman Pembayaran</h2>

        <div class="row">
            <div class="col-md-6">
                <h3>Detail Pembeli</h3>
                <p><strong>Nama:</strong> <?php echo $name; ?></p>
                <p><strong>Email:</strong> <?php echo $email; ?></p>
                <p><strong>Nomor Telepon:</strong> <?php echo $phone; ?></p>
                <p><strong>Order ID:</strong> <?php echo $orderID; ?></p>
                <p><strong>Tanggal Pemesanan:</strong> <?php echo $orderDate; ?></p>
            </div>

            <div class="col-md-6">
                <h3>Detail Pembayaran</h3>
                <p><strong>Total Pembayaran:</strong> $<?php echo number_format($totalAmount, 2); ?></p>
                <form method="POST" action="process_payment.php">
                    <div class="form-group">
                        <label for="payment-method">Metode Pembayaran</label>
                        <select class="form-control" name="payment_method" id="payment-method" required>
                            <option value="Cash">Cash</option>
                            <option value="Kredit">Kredit</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-block" name="pay">Bayar Sekarang</button>
                </form>
            </div>
        </div>
    </div>
<br>
<br>
<br>
<br>
<br>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<?php include"layout/footer.php"; ?>
</body>
</html>

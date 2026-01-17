<?php
session_start();

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'demokukuh';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil orderID dan userID dari session
$orderID = isset($_SESSION['orderID']) ? $_SESSION['orderID'] : '';
$userID = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';

// Pastikan orderID dan userID tidak kosong
if (empty($orderID) || empty($userID)) {
    echo "<script>alert('Order ID atau User ID tidak tersedia.'); window.location.href = 'index.php';</script>";
    exit();
}

// Query untuk mengambil data dari tabel orders berdasarkan orderID
$sql = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $orderID);
$stmt->execute();
$result = $stmt->get_result();

// Periksa apakah ada data yang ditemukan
if ($result->num_rows > 0) {
    $order = $result->fetch_assoc();
    $total = $order['total_amount'];
    $name = $order['nama'];
    $email = $order['email'];
    $phone = $order['phone'];
    $orderDate = $order['order_date'];
} else {
    echo "<script>alert('Data pesanan tidak ditemukan.'); window.location.href = 'index.php';</script>";
    exit();
}

$stmt->close();

// Query untuk mengambil data produk dari cart_items berdasarkan user_id
$sql = "SELECT * FROM cart_items WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();

// Menyusun detail produk
$products = '';
while ($item = $result->fetch_assoc()) {
    $itemTotal = $item['product_price'] * $item['quantity'];
    $products .= "Produk: {$item['product_name']}\nHarga: \${$item['product_price']}\nJumlah: {$item['quantity']}\nTotal: \${$itemTotal}\n\n";
}
$stmt->close();

// Ambil metode pembayaran
$paymentMethod = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'Tidak Diketahui';

// Membuat ID Tiket
$ticketID = "TKT-" . strtoupper(uniqid());

$telegramMessage = "Pembayaran Berhasil!\n\n";
$telegramMessage .= "Order ID: $orderID\nNama: $name\nEmail: $email\nNomor Telepon: $phone\nTanggal Pemesanan: $orderDate\nMetode Pembayaran: $paymentMethod\nTotal Pembayaran: $$total\n\nDetail Produk:\n$products\nID Tiket: $ticketID";

$telegramBotToken = '';
$telegramChatId = '';

$telegramUrl = "https://api.telegram.org/bot$telegramBotToken/sendMessage?chat_id=$telegramChatId&text=" . urlencode($telegramMessage);
$ch = curl_init($telegramUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Periksa apakah pesan berhasil dikirim
if ($response) {
    $deleteCartItems = "DELETE FROM cart_items WHERE user_id = ?";
    $stmtDelete = $conn->prepare($deleteCartItems);
    $stmtDelete->bind_param("i", $userID);
    $stmtDelete->execute();
    $stmtDelete->close();

    // Insert data pembayaran
    $insertPayment = "INSERT INTO payments (order_id, user_id, payment_method, amount, payment_status) VALUES (?, ?, ?, ?, 'Completed')";
    $stmtInsertPayment = $conn->prepare($insertPayment);
    $stmtInsertPayment->bind_param("sisd", $orderID, $userID, $paymentMethod, $total);
    $stmtInsertPayment->execute();
    $stmtInsertPayment->close();

    echo "<script>alert('Pembayaran berhasil!'); window.location.href = 'index.php';</script>";
} else {
    echo "<script>alert('Pembayaran gagal! Mohon coba lagi.'); window.location.href = 'index.php';</script>";
}
?>


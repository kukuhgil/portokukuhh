<?php
session_start();

include 'config.php';

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Cek apakah keranjang sudah ada, jika belum, buat array keranjang baru
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $productId = $_GET['id'];
    $productName = $_GET['name'];
    $productPrice = $_GET['price'];

    // Cek apakah produk sudah ada di keranjang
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
            'quantity' => 1
        ];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Demo Website Store</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content {
            flex-grow: 1;
            padding-top: 80px;
        }

        .banner img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

@media (max-width: 576px) {
    .col-sm-6 {
        flex: 0 0 50%;  
        max-width: 50%;
    }
    
    .card img {
        height: 150px;
    }

    .card-body {
        padding: 1rem;
    }
}

            .card-body {
            padding: 1rem;
            }
    

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            text-align: center;
        }

        .row {
            margin-left: -15px;
            margin-right: -15px;
        }

        .col-sm-6, .col-md-3 {
            padding-left: 15px;
            padding-right: 15px;
        }

        .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .card {
            margin-bottom: 20px;
        }

        .card-body p {
            font-size: 0.9rem;
            color: #333;
        }
    </style>
</head>
<body>
    <?php include "layout/header.php"; ?>
    
    <div class="banner">
        <img src="foto/banner.jpg" class="img-fluid">
    </div>

    <div class="text-center mt-4">
        <h2>Kaçırmayın! Konser Biletlerinizi<br>Hemen Alın dan Canlı Müzik Keyfini Yaşayın</h2>
    </div>
    
    <div class="container my-5">
        <h1 class="text-center mb-4">International</h1>
        <div class="row">
    <div class="row">
    <!-- Card 1 -->
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="shadow bg-white rounded">
            <img src="foto/ax7.jpg" class="card-img-top" alt="Avenged Sevenfold">
            <div class="card-body">
                <h5 class="card-title">Avenged Sevenfold</h5>
                <p class="card-text">$29.99</p>
                <p class="card-text">27-28 Kasım <br><span class="font-weight-bold">City Of Evil</span></p>
                <a href="cart.php?action=add&id=1&name=Avenged Sevenfold&price=29.99&image=foto/ax7.jpg" class="btn btn-primary">Bilet Al</a>
                <a href="detail_product.php?id=1" class="btn btn-outline-secondary">Detail</a>
                </div>
        </div>
    </div>
    <!-- Card 2 -->
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="shadow bg-white rounded">
            <img src="foto/greendays.jpg" class="card-img-top" alt="Green Day">
            <div class="card-body">
                <h5 class="card-title">Green Day</h5>
                <p class="card-text">$49.99</p>
                <p class="card-text">5-6 Aralık <br><span class="font-weight-bold">Insomniac</span></p>
                <a href="cart.php?action=add&id=2&name=Green Day&price=49.99&image=foto/greendays.jpg" class="btn btn-primary">Bilet Al</a>
                <a href="detail_product.php?id=2" class="btn btn-outline-secondary">Detail</a>
                </div>
        </div>
    </div>
    <!-- Card 3 -->
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="shadow bg-white rounded">
            <img src="foto/mcr.jpg" class="card-img-top" alt="My Chemical Romance">
            <div class="card-body">
                <h5 class="card-title">My Chemical Romance</h5>
                <p class="card-text">$39.99</p>
                <p class="card-text">18-19 Aralık <br><span class="font-weight-bold">The Black Parade</span></p>
                <a href="cart.php?action=add&id=3&name=My Chemical Romance&price=39.99&image=foto/mcr.jpg" class="btn btn-primary">Bilet Al</a>
                <a href="detail_product.php?id=3" class="btn btn-outline-secondary">Detail</a>
            </div>
        </div>
    </div>
    <!-- Card 4 -->
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="shadow bg-white rounded">
            <img src="foto/blink.jpg" class="card-img-top" alt="Blink 182">
            <div class="card-body">
                <h5 class="card-title">Blink 182</h5>
                <p class="card-text">$19.99</p>
                <p class="card-text">28-29 Aralık <br><span class="font-weight-bold">One More Time...</span></p>
                <a href="cart.php?action=add&id=4&name=Blink 182&price=19.99&image=foto/blink.jpg" class="btn btn-primary">Bilet Al</a>
                <a href="detail_product.php?id=4" class="btn btn-outline-secondary">Detail</a>
            </div>
        </div>
    </div>
</div>
        </div>
        <br>
        <h1 class="text-center mb-4">Indonesia</h1>
        <div class="row">
            <!-- Card 1 -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="shadow bg-white rounded">
                    <img src="foto/ind11.png" class="card-img-top" alt="For Revenge">
                    <div class="card-body">
                        <h5 class="card-title">For Revenge</h5>
                        <p class="card-text">$15.99</p>
                        <p class="card-text">3-4 Ocak <br><span class="font-weight-bold">Penyangkalan</span></p>
                        <a href="cart.php?action=add&id=5&name=For Revenge&price=15.99&image=foto/ind11.png" class="btn btn-primary">Bilet Al</a>
                        <a href="detail_product.php?id=5" class="btn btn-outline-secondary">Detail</a>
                        </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="shadow bg-white rounded">
                    <img src="foto/ind2.png" class="card-img-top" alt="Bernadya">
                    <div class="card-body">
                        <h5 class="card-title">Bernadya</h5>
                        <p class="card-text">$15.99</p>
                        <p class="card-text">10-11 Ocak <br><span class="font-weight-bold">Terlintas</span></p>
                        <a href="cart.php?action=add&id=6&name=Bernadya&price=15.99&image=foto/ind2.png" class="btn btn-primary">Bilet Al</a>
                        <a href="detail_product.php?id=6" class="btn btn-outline-secondary">Detail</a>
                        </div>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="shadow bg-white rounded">
                    <img src="foto/ind3.png" class="card-img-top" alt="Fabio Asher">
                    <div class="card-body">
                        <h5 class="card-title">Fabio Asher</h5>
                        <p class="card-text">$15.99</p>
                        <p class="card-text">18-19 Ocak <br><span class="font-weight-bold">Everlast</span></p>
                        <a href="cart.php?action=add&id=7&name=Hindia&price=15.99&image=foto/ind3.png" class="btn btn-primary">Bilet Al</a>
                        <a href="detail_product.php?id=7" class="btn btn-outline-secondary">Detail</a>
                        </div>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="shadow bg-white rounded">
                    <img src="foto/ind4.png" class="card-img-top" alt="Nadin Amizah">
                    <div class="card-body">
                        <h5 class="card-title">Nadin Amizah</h5>
                        <p class="card-text">$15.99</p>
                        <p class="card-text">28-29 Ocak <br><span class="font-weight-bold">Kalah Bertaruh</span></p>
                        <a href="cart.php?action=add&id=8&name=Nadin Amizah&price=15.99&image=foto/ind4.png" class="btn btn-primary">Bilet Al</a>
                        <a href="detail_product.php?id=8" class="btn btn-outline-secondary">Detail</a>
                        </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "layout/footer.php"; ?>
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

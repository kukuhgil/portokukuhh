<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <title>Demo Website Store</title>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <a class="navbar-brand" href="#"><span class="font-weight-bold">Demo Online Store</span></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarText">
          <ul class="navbar-nav mr-auto">
              <li class="nav-item active">
                  <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item">
                  <a class="nav-link" href="about.php">About Us</a>
              </li>
          </ul>
          <span class="navbar-text">
            <?php 
            include 'config.php'; // Koneksi ke database

    // Periksa apakah pengguna sudah login
            if (isset($_SESSION['username'])):
        // Ambil data pengguna dari database (misalnya berdasarkan username)
            $username = $_SESSION['username'];
            $sql = "SELECT profile_pic FROM users WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->bind_result($profilePic);
            $stmt->fetch();
            $stmt->close();


        ?>
        <a class="nav-link" href="profile.php">
    <?php if (isset($profilePic) && !empty($profilePic)): ?>
        <img src="uploads/<?php echo htmlspecialchars($profilePic); ?>" alt="Profile Picture" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;">
        <?php else: ?>
        <img src="uploads/default-profile.jpg" alt="Default Profile Picture" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;">
        <?php endif; ?>
    Hoş Geldiniz <?php echo htmlspecialchars($_SESSION['username']); ?>
</a>

    <?php else: ?>
        <a class="nav-link" href="login.php">Login</a>
    <?php endif; ?>
</span>
          <span class="navbar-text">
              <?php if(isset($_SESSION['username'])): ?>
                  <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right text-dark"></i></a>
              <?php endif; ?>
          </span>
          </span>
      </div>
  </nav>
</header>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
</body>
</html>
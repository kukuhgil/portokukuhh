<?php
session_start();

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password === $confirmPassword) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Proses unggah foto profil
        $profilePic = 'default-profile.jpg';

        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
            $fileName = basename($_FILES['profile_pic']['name']);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array(strtolower($fileExtension), $allowedExtensions)) {
                $newFileName = uniqid() . '.' . $fileExtension;
                $dest_path = 'uploads/' . $newFileName;

                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $profilePic = $newFileName;
                }
            } else {
                echo "<p>Format file tidak didukung. Gunakan jpg, jpeg, png, atau gif.</p>";
            }
        }

        // Simpan data ke database termasuk foto profil
        $query = "INSERT INTO users (username, email, password, profile_pic) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssss', $username, $email, $hashedPassword, $profilePic);

        if ($stmt->execute()) {
            $_SESSION['username'] = $username;
            header('Location: profile.php');
        } else {
            echo "<p>Terjadi kesalahan. Coba lagi.</p>";
        }
    } else {
        echo "<p>Password dan konfirmasi password tidak cocok!</p>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>

<?php include"layout/header.php" ?>

<div class="container mt-5">
        <h2 class="text-center mb-4">Demo Store</h2>
        
        <form action="register.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="username">Kullanıcı Ad</label>
        <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="password">Şifre</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <div class="form-group">
        <label for="confirm_password">Tekrar Şifre</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
    </div>

    <div class="form-group">
        <label for="profile_pic">Foto Profil (Opsional)</label>
        <input type="file" class="form-control-file" id="profile_pic" name="profile_pic">
    </div>

    <button type="submit" class="btn btn-primary btn-block">Admin Ol</button>
</form>

    </div>
<br>
<br>
    <?php include"layout/footer.php" ?>
</body>
</html>
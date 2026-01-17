<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi kata sandi dan konfirmasi
    if ($password != $confirm_password) {
        echo "<script>alert('Kata sandi tidak cocok!');</script>";    
        echo "<script>window.location = 'register_admin.php';</script>";
        exit();
    }
    
    // Enkripsi kata sandi
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Detail koneksi ke database
    $host = "localhost"; 
    $user = "root";      
    $pass = "";          
    $dbname = "demokukuh"; 

    // Koneksi ke database
    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Proses unggah foto profil
    if (!empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic'])) {
        $profilePicPath = 'uploads/' . $user['profile_pic'];
    } else {
        $profilePicPath = 'uploads/default-profile.jpg';
    }

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
        $fileName = basename($_FILES['profile_pic']['name']);
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($fileExtension), $allowedExtensions)) {
            $newFileName = uniqid() . '.' . $fileExtension;
            $dest_path = 'uploads/' . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $profilePic = $newFileName; // Simpan nama file jika unggah berhasil
            }
        } else {
            echo "<p>Format file tidak didukung. Gunakan jpg, jpeg, png, atau gif.</p>";
        }
    }

    // Query untuk menyimpan data pengguna baru dengan foto profil
    $sql = "INSERT INTO users (username, email, password, profile_pic) VALUES ('$username', '$email', '$hashed_password', '$profilePic')";

    if ($conn->query($sql) === TRUE) {
        $user_id = $conn->insert_id; // Ambil id pengguna yang baru saja dimasukkan

        // Simpan data pengguna ke session
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['profile_pic'] = $defaultProfilePic;
        $_SESSION['logged_in'] = true;

        // Redirect ke halaman utama setelah registrasi berhasil
        header("Location: index.php");
        exit();
    } else {
        echo "<p>Terjadi kesalahan. Coba lagi.</p>";
    }

    $conn->close();
}
?>

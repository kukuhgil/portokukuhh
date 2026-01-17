<?php
session_start();

include 'config.php';

$userId = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <style>
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
    </style>
</head>
<body>

<?php include"layout/header.php";?>

<div class="container mt-5 d-flex justify-content-center align-items-center">
    <div class="row w-100 text-center">
        <div class="col-md-12" >
            <?php $profilePicture = !empty($user['profile_pic']) ? 'uploads/' . $user['profile_pic'] : 'uploads/default-profile.jpg';?>
            <img src="<?php echo htmlspecialchars($profilePicture); ?>" alt="Profile Picture" class="profile-img mb-3">
            <h4><?= htmlspecialchars($user['username']) ?></h4>
            <p><?= htmlspecialchars($user['email']) ?></p>
            <a href="edit_profile.php" class="btn btn-warning">Edit Profile</a>
        </div>
    </div>
</div>


    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <br>
    <br>
    <br>
    <br>
    <br>
    <?php include "layout/footer.php"; ?>
</body>
</html>

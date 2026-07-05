<?php
include 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE id='$id'");

$user = mysqli_fetch_assoc($query);

if(isset($_POST['update'])) {

    $username = mysqli_real_escape_string($conn,
        $_POST['username']);

    $email = mysqli_real_escape_string($conn,
        $_POST['email']);

    mysqli_query($conn,
        "UPDATE users
        SET username='$username',
            email='$email'
        WHERE id='$id'");

    $_SESSION['username'] = $username;

    echo "
    <script>
        alert('Profile updated successfully');
        window.location='profile.php';
    </script>
    ";
}

if(isset($_POST['change_password'])) {

    $old_password = md5($_POST['old_password']);
    $new_password = md5($_POST['new_password']);

    $check = mysqli_query($conn,
        "SELECT * FROM users
        WHERE id='$id'
        AND password='$old_password'");

    if(mysqli_num_rows($check) > 0) {

        mysqli_query($conn,
            "UPDATE users
            SET password='$new_password'
            WHERE id='$id'");

        echo "
        <script>
            alert('Password changed successfully');
            window.location='profile.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Old password incorrect');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Profile - STREAMFLIX</title>

    <link rel="stylesheet"
          href="assets/css/style.css">
</head>
<body>

<div class="container">

     <!-- SIDEBAR -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- MAIN -->
    <div class="main">

        <!-- NAVBAR -->
        <?php include 'includes/navbar.php'; ?>

        <h1 style="margin-bottom:30px;">
            My Profile
        </h1>

        <div class="profile-box">
            <div style="text-align:center;">

                <img src="assets/img/avatar.jpg"
                     alt="Profile">

                <h2 style="margin-top:15px;">
                    <?= $user['username']; ?>
                </h2>

                <p style="color:#aaa;margin-top:5px;">
                    Premium Member
                </p>

            </div>

            <!-- UPDATE PROFILE -->
            <form method="POST"
                  style="margin-top:40px;">

                <h2 style="margin-bottom:20px;">
                    Update Profile
                </h2>

                <input type="text"
                       name="username"
                       value="<?= $user['username']; ?>"
                       required>

                <input type="email"
                       name="email"
                       value="<?= $user['email']; ?>"
                       required>

                 <button type="submit"
                        name="update">
                        Save Changes
                </button>

            </form>

            <!-- CHANGE PASSWORD -->
            <form method="POST"
                  style="margin-top:40px;">

                <h2 style="margin-bottom:20px;">
                    Change Password
                </h2>

                <input type="password"
                       name="old_password"
                       placeholder="Old Password"
                       required>

                <input type="password"
                       name="new_password"
                       placeholder="New Password"
                       required>

                <button type="submit"
                        name="change_password">
                        Change Password
                </button>

            </form>

        </div>

        <!-- FOOTER -->
        <?php include 'includes/footer.php'; ?>

    </div>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>
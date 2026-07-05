<?php
include '../config/database.php';

if(isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if(isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM admin
        WHERE username='$username'
        AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        $_SESSION['admin'] = $data['username'];
        $_SESSION['admin_id'] = $data['id'];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Username atau Password salah!";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login - STREAMFLIX</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

    <style>

        body{
            background:#07141f;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .admin-login-box{
            width:400px;
            background:#102030;
            padding:40px;
            border-radius:20px;
            box-shadow:0 0 20px rgba(0,0,0,0.5);
        }

        .admin-login-box h1{
            text-align:center;
            margin-bottom:30px;
            color:#ffd700;
        }

        .admin-login-box input{
            width:100%;
            padding:14px;
            margin-bottom:20px;
            border:none;
            border-radius:10px;
            background:#1a3248;
            color:white;
            font-size:15px;
        }

        .admin-login-box button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            background:#ffd700;
            color:black;
            font-weight:bold;
            cursor:pointer;
            font-size:16px;
        }

        .admin-login-box button:hover{
            opacity:0.9;
        }

        .error{
            background:red;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
            text-align:center;
        }

    </style>

</head>
<body>

<div class="admin-login-box">

    <h1>ADMIN LOGIN</h1>

    <?php if($error != "") { ?>

        <div class="error">
            <?= $error; ?>
        </div>

    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit"
                name="login">
                LOGIN
        </button>

    </form>

</div>

</body>
</html>
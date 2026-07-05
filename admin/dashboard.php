<?php
include '../config/database.php';

if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$total_movies = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM movies")
);

$total_users = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

$movies = mysqli_query($conn,
    "SELECT * FROM movies ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - STREAMFLIX</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

    <style>

        body{
            margin:0;
            background:#07141f;
            font-family:Poppins,sans-serif;
            color:white;
        }

        .admin-container{
            display:flex;
        }

        .admin-sidebar{
            width:250px;
            height:100vh;
            background:#091b2b;
            position:fixed;
            padding:20px;
        }

        .admin-sidebar h2{
            color:#ffd700;
            margin-bottom:40px;
        }

        .admin-sidebar ul{
            list-style:none;
            padding:0;
        }

        .admin-sidebar ul li{
            margin:20px 0;
        }

        .admin-sidebar ul li a{
            color:white;
            text-decoration:none;
            font-size:16px;
            transition:0.3s;
        }

        .admin-sidebar ul li a:hover{
            color:#ffd700;
        }

        .admin-main{
            margin-left:250px;
            width:calc(100% - 250px);
            padding:30px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .topbar h1{
            font-size:32px;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:40px;
        }

        .card{
            background:#102030;
            padding:25px;
            border-radius:20px;
        }

        .card h3{
            color:#aaa;
            margin-bottom:15px;
        }

        .card h1{
            font-size:40px;
            color:#ffd700;
        }

        .table-box{
            background:#102030;
            padding:20px;
            border-radius:20px;
            overflow:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#16293b;
            padding:15px;
            text-align:left;
        }

        table td{
            padding:15px;
            border-bottom:1px solid #1e3448;
        }

        table img{
            width:80px;
            height:100px;
            object-fit:cover;
            border-radius:10px;
        }

        .btn{
            padding:10px 18px;
            border:none;
            border-radius:10px;
            text-decoration:none;
            font-weight:bold;
            cursor:pointer;
        }

        .btn-add{
            background:#ffd700;
            color:black;
        }

        .btn-delete{
            background:red;
            color:white;
        }

        .logout{
            color:red !important;
        }

    </style>

</head>
<body>

<div class="admin-container">

    <!-- SIDEBAR -->
    <div class="admin-sidebar">

        <h2>🎬 STREAMFLIX</h2>

        <ul>

            <li>
                <a href="dashboard.php">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="add_movie.php">
                    Add Movie
                </a>
            </li>

            <li>
                <a href="../index.php">
                    User Website
                </a>
            </li>

            <li>
                <a href="../logout.php"
                   class="logout">
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->
    <div class="admin-main">

        <!-- TOPBAR -->
        <div class="topbar">

            <h1>Dashboard Admin</h1>

            <a href="add_movie.php"
               class="btn btn-add">
               + Add Movie
            </a>

        </div>

        <!-- STATS -->
        <div class="stats">

            <div class="card">

                <h3>Total Movies</h3>

                <h1>
                    <?= $total_movies; ?>
                </h1>

            </div>

            <div class="card">

                <h3>Total Users</h3>

                <h1>
                    <?= $total_users; ?>
                </h1>

            </div>

        </div>

        <!-- TABLE -->
        <div class="table-box">

            <table>

                <tr>

                    <th>Poster</th>
                    <th>Title</th>
                    <th>Genre</th>
                    <th>Year</th>
                    <th>Rating</th>
                    <th>Action</th>

                </tr>

                <?php while($movie = mysqli_fetch_assoc($movies)) { ?>

                <tr>

                    <td>
                        <img src="../uploads/<?= $movie['image']; ?>">
                    </td>

                    <td>
                        <?= $movie['title']; ?>
                    </td>

                    <td>
                        <?= $movie['genre']; ?>
                    </td>

                    <td>
                        <?= $movie['year']; ?>
                    </td>

                    <td>
                        ⭐ <?= $movie['rating']; ?>
                    </td>

                    <td>

                        <a href="delete_movie.php?id=<?= $movie['id']; ?>"
                           class="btn btn-delete"
                           onclick="return confirm('Delete this movie?')">
                           Delete
                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>
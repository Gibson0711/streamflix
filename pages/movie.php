<?php
include 'config/database.php';

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$query = mysqli_query(
    $conn,
    "SELECT * FROM movies
    WHERE id='$id'"
);

if(mysqli_num_rows($query) == 0) {
    header("Location: index.php");
    exit;
}

$movie = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= $movie['title']; ?> - STREAMFLIX
    </title>

    <link rel="stylesheet"
          href="assets/css/style.css">

    <style>

        body{
            margin:0;
            background:#07141f;
            color:white;
            font-family:Poppins,sans-serif;
        }

        .container{
            display:flex;
        }

        .main{
            margin-left:250px;
            width:calc(100% - 250px);
            padding:30px;
        }

        .movie-banner{
            width:100%;
            height:500px;
            object-fit:cover;
            border-radius:20px;
            margin-bottom:30px;
        }

        .movie-title{
            font-size:45px;
            margin-bottom:20px;
        }

        .movie-description{
            color:#ccc;
            line-height:30px;
            margin-bottom:25px;
            font-size:17px;
        }

        .movie-info{
            margin-bottom:30px;
        }

        .movie-info p{
            margin:10px 0;
            font-size:16px;
        }

        .video-player{
            width:100%;
            height:650px;
            border-radius:20px;
            background:black;
            margin-top:30px;
        }

        .play-title{
            margin-top:50px;
            margin-bottom:20px;
            color:#ffd700;
            font-size:32px;
        }

        .back-btn{
            display:inline-block;
            margin-bottom:25px;
            background:#ffd700;
            color:black;
            text-decoration:none;
            padding:12px 22px;
            border-radius:10px;
            font-weight:bold;
        }

        @media(max-width:900px){

            .main{
                margin-left:0;
                width:100%;
                padding:20px;
            }

            .movie-banner{
                height:300px;
            }

            .video-player{
                height:300px;
            }

            .movie-title{
                font-size:30px;
            }

        }

    </style>

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- MAIN -->
    <div class="main">

        <a href="index.php"
           class="back-btn">
           ← Back Home
        </a>

        <!-- MOVIE IMAGE -->
        <img src="uploads/<?= $movie['image']; ?>"
             class="movie-banner">

        <!-- MOVIE TITLE -->
        <h1 class="movie-title">
            <?= $movie['title']; ?>
        </h1>

        <!-- DESCRIPTION -->
        <div class="movie-description">

            <?= nl2br($movie['description']); ?>

        </div>

        <!-- INFO -->
        <div class="movie-info">

            <p>
                🎬 Genre:
                <?= $movie['genre']; ?>
            </p>

            <p>
                📅 Year:
                <?= $movie['year']; ?>
            </p>

            <p>
                ⭐ Rating:
                <?= $movie['rating']; ?>
            </p>

        </div>

        <!-- VIDEO PLAYER -->
        <h2 class="play-title">
            ▶ Play Movie
        </h2>

        <?php if($movie['video'] != "") { ?>

            <video controls
                   autoplay
                   class="video-player">

                <source
                    src="uploads/videos/<?= $movie['video']; ?>"
                    type="video/mp4">

                Browser tidak mendukung video.

            </video>

        <?php } else { ?>

            <div style="
                background:red;
                padding:20px;
                border-radius:15px;
            ">

                Video belum tersedia.

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
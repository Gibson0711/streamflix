<?php
include '../config/database.php';

if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

/*
=========================================================
WAJIB JALANKAN SQL INI DI PHPMYADMIN

ALTER TABLE movies
ADD video VARCHAR(255);

=========================================================
BUAT FOLDER:

uploads/
uploads/videos/

=========================================================
*/

if(isset($_POST['add_movie'])) {

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $genre = mysqli_real_escape_string(
        $conn,
        $_POST['genre']
    );

    $year = mysqli_real_escape_string(
        $conn,
        $_POST['year']
    );

    $rating = mysqli_real_escape_string(
        $conn,
        $_POST['rating']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    // CHECK IMAGE
    if(isset($_FILES['image'])) {

        $image =
            $_FILES['image']['name'];

        $image_tmp =
            $_FILES['image']['tmp_name'];

    } else {

        $image = "";
        $image_tmp = "";

    }

    // CHECK VIDEO
    if(isset($_FILES['video'])) {

        $video =
            $_FILES['video']['name'];

        $video_tmp =
            $_FILES['video']['tmp_name'];

    } else {

        $video = "";
        $video_tmp = "";

    }

    // VALIDATION
    if(
        $title != "" &&
        $genre != "" &&
        $year != "" &&
        $rating != "" &&
        $description != "" &&
        $image != "" &&
        $video != ""
    ) {

        // IMAGE EXTENSION
        $image_ext = strtolower(
            pathinfo(
                $image,
                PATHINFO_EXTENSION
            )
        );

        // VIDEO EXTENSION
        $video_ext = strtolower(
            pathinfo(
                $video,
                PATHINFO_EXTENSION
            )
        );

        // ALLOWED FILES
        $allowed_images = [
            'jpg',
            'jpeg',
            'png',
            'webp'
        ];

        $allowed_videos = [
            'mp4',
            'webm',
            'ogg'
        ];

        // CHECK FORMAT
        if(
            in_array($image_ext, $allowed_images)
            &&
            in_array($video_ext, $allowed_videos)
        ) {

            // NEW FILE NAMES
            $new_image =
                time() .
                "_img_" .
                $image;

            $new_video =
                time() .
                "_video_" .
                $video;

            // UPLOAD IMAGE
            move_uploaded_file(
                $image_tmp,
                "../uploads/" .
                $new_image
            );

            // UPLOAD VIDEO
            move_uploaded_file(
                $video_tmp,
                "../uploads/videos/" .
                $new_video
            );

            // INSERT DATABASE
            $insert = mysqli_query(
                $conn,
                "INSERT INTO movies(
                    title,
                    genre,
                    year,
                    rating,
                    description,
                    image,
                    video
                ) VALUES(
                    '$title',
                    '$genre',
                    '$year',
                    '$rating',
                    '$description',
                    '$new_image',
                    '$new_video'
                )"
            );

            if($insert) {

                $message = "
                <div class='success'>
                    Movie berhasil ditambahkan!
                </div>
                ";

            } else {

                $message = "
                <div class='error'>
                    Gagal menambahkan movie ke database!
                </div>
                ";

            }

        } else {

            $message = "
            <div class='error'>
                Format gambar/video tidak didukung!
            </div>
            ";

        }

    } else {

        $message = "
        <div class='error'>
            Semua field wajib diisi!
        </div>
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

    <title>Add Movie - STREAMFLIX</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

    <style>

        body{
            margin:0;
            background:#07141f;
            font-family:Poppins,sans-serif;
            color:white;
        }

        .container{
            display:flex;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#091b2b;
            position:fixed;
            padding:20px;
        }

        .sidebar h2{
            color:#ffd700;
            margin-bottom:40px;
        }

        .sidebar ul{
            list-style:none;
            padding:0;
        }

        .sidebar ul li{
            margin:20px 0;
        }

        .sidebar ul li a{
            color:white;
            text-decoration:none;
        }

        .sidebar ul li a:hover{
            color:#ffd700;
        }

        .logout{
            color:red !important;
        }

        .main{
            margin-left:250px;
            width:calc(100% - 250px);
            padding:40px;
        }

        .form-container{
            max-width:750px;
            background:#102030;
            padding:35px;
            border-radius:20px;
        }

        .form-container h1{
            margin-bottom:30px;
            color:#ffd700;
        }

        .form-group{
            margin-bottom:20px;
        }

        .form-group label{
            display:block;
            margin-bottom:10px;
        }

        .form-group input,
        .form-group textarea{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            background:#1a3248;
            color:white;
            font-size:15px;
        }

        .form-group textarea{
            height:150px;
            resize:none;
        }

        .btn{
            background:#ffd700;
            color:black;
            border:none;
            padding:14px 25px;
            border-radius:10px;
            cursor:pointer;
            font-weight:bold;
            font-size:16px;
        }

        .btn:hover{
            opacity:0.9;
        }

        .success{
            background:green;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .error{
            background:red;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }

    </style>

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">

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
    <div class="main">

        <div class="form-container">

            <h1>Add New Movie</h1>

            <?= $message; ?>

            <form method="POST"
                  enctype="multipart/form-data">

                <div class="form-group">

                    <label>Movie Title</label>

                    <input type="text"
                           name="title"
                           required>

                </div>

                <div class="form-group">

                    <label>Genre</label>

                    <input type="text"
                           name="genre"
                           required>

                </div>

                <div class="form-group">

                    <label>Year</label>

                    <input type="number"
                           name="year"
                           required>

                </div>

                <div class="form-group">

                    <label>Rating</label>

                    <input type="text"
                           name="rating"
                           placeholder="8.5"
                           required>

                </div>

                <div class="form-group">

                    <label>Description</label>

                    <textarea name="description"
                              required></textarea>

                </div>

                <div class="form-group">

                    <label>Movie Poster</label>

                    <input type="file"
                           name="image"
                           accept=".jpg,.jpeg,.png,.webp"
                           required>

                </div>

                <div class="form-group">

                    <label>Movie Video</label>

                    <input type="file"
                           name="video"
                           accept=".mp4,.webm,.ogg"
                           required>

                </div>

                <button type="submit"
                        name="add_movie"
                        class="btn">

                    Add Movie

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
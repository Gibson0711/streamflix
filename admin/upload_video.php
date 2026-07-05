<?php
include '../config/database.php';

if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

if(isset($_POST['upload_video'])) {

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $thumbnail_name =
        $_FILES['thumbnail']['name'];

    $thumbnail_tmp =
        $_FILES['thumbnail']['tmp_name'];

    $video_name =
        $_FILES['video']['name'];

    $video_tmp =
        $_FILES['video']['tmp_name'];

    if(
        $title != "" &&
        $thumbnail_name != "" &&
        $video_name != ""
    ) {

        $thumb_ext = strtolower(
            pathinfo(
                $thumbnail_name,
                PATHINFO_EXTENSION
            )
        );

        $video_ext = strtolower(
            pathinfo(
                $video_name,
                PATHINFO_EXTENSION
            )
        );

        $allowed_image = [
            'jpg',
            'jpeg',
            'png',
            'webp'
        ];

        $allowed_video = [
            'mp4',
            'webm',
            'ogg'
        ];

        if(
            in_array($thumb_ext, $allowed_image)
            &&
            in_array($video_ext, $allowed_video)
        ) {

            $new_thumbnail =
                time() .
                "_thumb_" .
                $thumbnail_name;

            $new_video =
                time() .
                "_video_" .
                $video_name;

            move_uploaded_file(
                $thumbnail_tmp,
                "../uploads/thumbnails/" .
                $new_thumbnail
            );

            move_uploaded_file(
                $video_tmp,
                "../uploads/videos/" .
                $new_video
            );

            $insert = mysqli_query(
                $conn,
                "INSERT INTO movie_videos(
                    title,
                    description,
                    thumbnail,
                    video
                ) VALUES(
                    '$title',
                    '$description',
                    '$new_thumbnail',
                    '$new_video'
                )"
            );

            if($insert) {

                $message = "
                <div class='success'>
                    Video berhasil diupload!
                </div>
                ";

            } else {

                $message = "
                <div class='error'>
                    Gagal upload video!
                </div>
                ";

            }

        } else {

            $message = "
            <div class='error'>
                Format file tidak didukung!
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

    <title>Upload Video - STREAMFLIX</title>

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
            transition:0.3s;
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

        .upload-container{
            max-width:800px;
            background:#102030;
            padding:35px;
            border-radius:20px;
        }

        .upload-container h1{
            margin-bottom:30px;
            color:#ffd700;
        }

        .form-group{
            margin-bottom:25px;
        }

        .form-group label{
            display:block;
            margin-bottom:10px;
            font-size:16px;
        }

        .form-group input,
        .form-group textarea{
            width:100%;
            padding:15px;
            border:none;
            border-radius:10px;
            background:#1a3248;
            color:white;
            font-size:15px;
        }

        .form-group textarea{
            height:180px;
            resize:none;
        }

        .btn{
            background:#ffd700;
            color:black;
            border:none;
            padding:15px 30px;
            border-radius:10px;
            font-weight:bold;
            font-size:16px;
            cursor:pointer;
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
                <a href="upload_video.php">
                    Upload Video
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

        <div class="upload-container">

            <h1>
                Upload Movie Video
            </h1>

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

                    <label>Description</label>

                    <textarea name="description"
                              required></textarea>

                </div>

                <div class="form-group">

                    <label>Thumbnail Image</label>

                    <input type="file"
                           name="thumbnail"
                           required>

                </div>

                <div class="form-group">

                    <label>Movie Video</label>

                    <input type="file"
                           name="video"
                           required>

                </div>

                <button type="submit"
                        name="upload_video"
                        class="btn">

                    Upload Video

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
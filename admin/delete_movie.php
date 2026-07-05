<?php
include '../config/database.php';

if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

if(!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

/*
=========================================================
PASTIKAN TABLE movies MEMILIKI:

image
video

=========================================================
PASTIKAN FOLDER ADA:

uploads/
uploads/videos/

=========================================================
*/

$query = mysqli_query(
    $conn,
    "SELECT * FROM movies
    WHERE id='$id'"
);

if(mysqli_num_rows($query) == 0) {

    header("Location: dashboard.php");
    exit;

}

$movie = mysqli_fetch_assoc($query);

// DELETE IMAGE
if(
    $movie['image'] != ""
    &&
    file_exists(
        "../uploads/" .
        $movie['image']
    )
) {

    unlink(
        "../uploads/" .
        $movie['image']
    );

}

// DELETE VIDEO
if(
    $movie['video'] != ""
    &&
    file_exists(
        "../uploads/videos/" .
        $movie['video']
    )
) {

    unlink(
        "../uploads/videos/" .
        $movie['video']
    );

}

// DELETE DATABASE
$delete = mysqli_query(
    $conn,
    "DELETE FROM movies
    WHERE id='$id'"
);

if($delete) {

    header("Location: dashboard.php");
    exit;

} else {

    echo "
    <div style='
        background:red;
        color:white;
        padding:20px;
        margin:20px;
        border-radius:10px;
        font-family:Poppins,sans-serif;
    '>

        Gagal menghapus movie!

    </div>
    ";

}
?>
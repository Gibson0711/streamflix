<?php
include 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$movies = mysqli_query($conn, "SELECT * FROM movies ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>STREAMFLIX</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<?php include 'includes/navbar.php'; ?>

<div class="banner">
    <img src="assets/img/banner.jpg">

    <div class="banner-content">
        <h1>How To Train Your Dragon</h1>
        <a href="#movies" class="btn">Watch Now</a>
    </div>
</div>

<h2 style="margin-bottom:20px;">Trending Movies</h2>

<div class="movies-grid" id="movies">

<?php while($movie = mysqli_fetch_assoc($movies)) { ?>

<div class="movie-card">
    <img src="uploads/<?= $movie['image']; ?>">

    <div class="movie-info">
        <h3><?= $movie['title']; ?></h3>
        <p><?= $movie['year']; ?></p>

        <a href="movie.php?id=<?= $movie['id']; ?>" class="btn">View</a>
    </div>
</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>

</div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
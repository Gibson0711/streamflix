<?php
include 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$search = "";

if(isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $movies = mysqli_query($conn,
        "SELECT * FROM movies
        WHERE title LIKE '%$search%'
        OR genre LIKE '%$search%'
        ORDER BY id DESC");
} else {
    $movies = mysqli_query($conn,
        "SELECT * FROM movies ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies - STREAMFLIX</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<!-- SIDEBAR -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- MAIN -->
    <div class="main">

        <!-- NAVBAR -->
        <?php include 'includes/navbar.php'; ?>

        <!-- PAGE TITLE -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">
            <h1>All Movies</h1>

             <form method="GET">
                <input type="text"
                       name="search"
                       placeholder="Search movie..."
                       value="<?= $search; ?>"
                       style="
                            padding:12px;
                            width:250px;
                            border:none;
                            border-radius:10px;
                            background:#102030;
                            color:white;
                       ">
            </form>
        </div>

         <!-- MOVIES GRID -->
        <div class="movies-grid">

            <?php if(mysqli_num_rows($movies) > 0) { ?>

                <?php while($movie = mysqli_fetch_assoc($movies)) { ?>

                    <div class="movie-card">

                        <img src="uploads/<?= $movie['image']; ?>"
                             alt="<?= $movie['title']; ?>">

                        <div class="movie-info">

                            <h3><?= $movie['title']; ?></h3>

                            <p style="margin-top:5px;">
                                🎬 <?= $movie['genre']; ?>
                            </p>

                            <p style="margin-top:5px;">
                                📅 <?= $movie['year']; ?>
                            </p>

                            <p style="margin-top:5px;">
                                ⭐ <?= $movie['rating']; ?>
                            </p>

                            <a href="movie.php?id=<?= $movie['id']; ?>"
                               class="btn"
                               style="margin-top:15px;">
                               Watch Now
                            </a>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <h2>No movies found.</h2>

            <?php } ?>

        </div>

        <!-- FOOTER -->
        <?php include 'includes/footer.php'; ?>

    </div>
</div>

<script src="assets/js/script.js"></script>

</body>
</html>
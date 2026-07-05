<div class="navbar">
    <div class="search-box">
        <input type="text" placeholder="Search movies...">
    </div>

    <div>
        <?php if(isset($_SESSION['username'])) { ?>
            Welcome, <?= $_SESSION['username']; ?> |
            <a href="logout.php" style="color:yellow;">Logout</a>
        <?php } ?>
    </div>
</div>
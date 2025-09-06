<!-- <nav class="navbar navbar-expand-sm navbar-light bg-light"> -->
<nav class="navbar sticky-top navbar-expand-sm navbar-dark bg-primary mb-30">
    <div class="container">

        <a class="navbar-brand" href="dashboard.php">BRACU MPW</a>

        <ul class="navbar-nav">
            <li class="nav-item nav-link">Welcome, <?php echo $_SESSION['name'] ?> </li>
        </ul>

        <ul class="navbar-nav">

            <!-- <li class="nav-item">
                    <a class="nav-link" href="review.php">Course Review</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="booking.php">Book MPH</a>
                    </li> -->

            <li class="nav-item">
                <a class="nav-link" href="logout.php">Log out</a>
            </li>
        </ul>

    </div>
</nav>
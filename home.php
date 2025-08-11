<?php
include 'template/php/connect.php';
if (!isset($_SESSION['authenticated']) || !$_SESSION['authenticated']) {
    header("Location: /Home/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Transportation System</title>
    <link rel="stylesheet" href="template/css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <header>
        <div class="logo">
            <img src="template/images/SUT_LOGO.png" alt="SUT Logo">
        </div>
        <nav>
            <ul>
                <?php if (isset($_SESSION['authenticated']) && $_SESSION['authenticated']): ?>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="transportation.php">Transportation</a></li>
                    <li><a href="event.php">Events</a></li>
                    <li><a href="chat.php">Chat</a></li>
                    <?php if (basename($_SERVER['PHP_SELF']) === 'profile.php'): ?>
                        <li><a href="template/php/logout.php">Log Out</a></li>
                    <?php else: ?>
                        <li><a href="profile.php">Profile</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="signup.php">Sign Up</a></li>
                    <li><a href="login.php">Log In</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to the University Transportation System</h1>
            <p>Book your rides and event spots with ease.</p>
            <a href="login.php" class="cta-button">Get Started</a>
        </div>
    </section>

    <section class="features py-5">
        <div class="container text-center">
            <h2 class="mb-4">Explore Our Features</h2>
            <div class="row">
                <!-- Box 1: Top Featured Routes -->
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <h3 class="card-title">Top Featured Routes</h3>
                            <ul id="featured-routes" class="list-unstyled">
                                <!-- Dynamic content from API -->
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Box 2: Upcoming Events -->
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <h3 class="card-title">Upcoming Events</h3>
                            <ul id="upcoming-events" class="list-unstyled">
                                <!-- Dynamic content from API -->
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Box 3: Most Recent Booking -->
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <h3 class="card-title">Your Recent Booking</h3>
                            <p id="recent-booking">
                                <!-- Dynamic content from API -->
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 El Sewedy University of Technology. All rights reserved.</p>
        <div class="social-media">
            <a href="https://www.facebook.com/sutegypt?mibextid=LQQJ4d"><img src="template/images/facebook-logo.png"
                    alt="Facebook logo"></a>
            <a href="https://www.linkedin.com/company/elsewedy-university-of-technology-polytechnic-of-egypt/"><img
                    src="template/images/linkedin-logo.png" alt="LinkedIn logo"></a>
            <a href="https://www.instagram.com/sut.edu.eg"><img src="template/images/instagram.png"
                    alt="Instagram logo"></a>
        </div>
    </footer>
</body>
<script src="template/javascipt/home.js"></script>
</html>
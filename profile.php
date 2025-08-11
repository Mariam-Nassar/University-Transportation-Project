<?php
include 'template/php/connect.php';


if (!isset($_SESSION['authenticated']) || !$_SESSION['authenticated']) {
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="template/css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="template/css/styles.css">
    <script>
        const userId = <?= json_encode($_SESSION['user_id'] ?? null); ?>;
    </script>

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
    <main class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <img src="template/images/default-profile.png" alt="Profile Picture" class="rounded-circle" width="120">
                        </div>
                        <h2 id="userName" class="card-title">Loading...</h2>
                        <p id="userEmail" class="text-muted">Loading...</p>
                        <div class="text-start mt-4">
                            <p><strong>Phone:</strong> <span id="userPhone">Loading...</span></p>
                            <p><strong>Student ID:</strong> <span id="userStudentID">Loading...</span></p>
                            <p><strong>Year:</strong> <span id="userYear">Loading...</span></p>
                        </div>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="card-header">
                        <h4 class="card-title">My Bookings</h4>
                    </div>
                    <div class="card-body" id="bookingsContainer">
                        <p class="text-center">Loading bookings...</p>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="card-header">
                        <h4 class="card-title">My Reservations</h4>
                    </div>
                    <div class="card-body" id="reservationsContainer">
                        <p class="text-center">Loading reservations...</p>
                    </div>
                </div>
            </div>
        </div>
    </main>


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
    <script src="template/javascipt/profile.js"></script>
</body>

</html>
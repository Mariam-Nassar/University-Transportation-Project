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
    <title>Transportation Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="template/css/transport.css">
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
        <h1 class="text-center mb-4">Transportation</h1>
        <div class="mb-4">
            <input type="text" id="transportSearch" class="form-control" placeholder="Search transportation...">
        </div>
        <div id="routesContainer" class="row row-cols-1 row-cols-md-2 g-4">
            <!-- Routes will be dynamically populated here -->
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-4">
        <p>&copy; 2024 El Sewedy University of Technology. All rights reserved.</p>
        <div>
            <a href="https://www.facebook.com/sutegypt" class="me-3"><img src="template/images/facebook-logo.png" alt="Facebook" style="height: 30px;"></a>
            <a href="https://www.linkedin.com/company/elsewedy-university-of-technology" class="me-3"><img src="template/images/linkedin-logo.png" alt="LinkedIn" style="height: 30px;"></a>
            <a href="https://www.instagram.com/sut.edu.eg"><img src="template/images/instagram.png" alt="Instagram" style="height: 30px;"></a>
        </div>
    </footer>
    <script src="template/javascipt/getRoutes.js"></script>
</body>

</html>


<?php $conn->close(); ?>
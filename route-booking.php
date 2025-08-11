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
    <title>Route Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="template/css/reservation.css">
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

    <section class="reservation">
        <h2>Reserve Your Seat</h2>
        <form action="submit_reservation.php" method="POST">
            <div class="form-group">
                <label for="student-id">Student ID:</label>
                <input type="text" id="student-id" name="student_id" placeholder="Enter your student ID" required>
            </div>

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>
            <div class="form-group">
                <label for="pickup-location" class="form-label">Pickup Location</label>
                <select id="pickup-location" name="pickup_location" class="form-select" required>
                    <option value="" disabled selected>Select your pickup location</option>
                    <option value="October">October</option>
                    <option value="New Cairo">New Cairo</option>
                    <option value="Nasr City">Nasr City</option>
                    <option value="El Haram">El Haram</option>
                    <option value="Ring Road">Ring Road</option>
                    <option value="El Shrouk">El Shrouk</option>
                </select>
            </div>
            <div class="form-group">
                <label for="route" class="form-label">Choose Route</label>
                <select id="route" name="route" class="form-select" required>
                    <option value="" disabled selected>Select a route</option>
                    <option value="October">October</option>
                    <option value="New Cairo">New Cairo</option>
                    <option value="Nasr City">Nasr City</option>
                    <option value="El Haram">El Haram</option>
                    <option value="Ring Road">Ring Road</option>
                    <option value="El Shrouk">El Shrouk</option>
                </select>
            </div>
            <button type="submit" class="reserve-button">Submit</button>
        </form>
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
</body>

</html>
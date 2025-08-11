<?php
include 'template/php/connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="template/css/reservation.css">
    <style>
        body {
            background-color: #f7f7f7;
            font-family: Arial, sans-serif;
        }

        .signup-container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .form-label {
            font-weight: bold;
        }

        .btn-primary {
            background-color: #ff6952;
            border: none;
        }

        .btn-primary:hover {
            background-color: #e55a45;
        }

        .form-control:focus {
            border-color: #ff6952;
            box-shadow: 0px 0px 5px rgba(255, 105, 82, 0.5);
        }

        .error-message {
            font-size: 0.9rem;
            color: #ff6952;
        }

        .text-center a {
            color: #ff6952;
            text-decoration: none;
        }

        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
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

    <div class="signup-container">
        <h2 class="text-center mb-4">Create Your Account</h2>
        <form id="signupForm">
            <div class="mb-3">
                <label for="name" class="form-label">Full Name:</label>
                <input type="text" id="name" class="form-control" placeholder="Enter your full name" required>
                <small class="text-danger error-message"></small>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="student-id" class="form-label">Student ID:</label>
                <input type="text" id="student-id" class="form-control" placeholder="Enter your student ID (up to 7 digits)">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number:</label>
                <input type="tel" id="phone" class="form-control" placeholder="Enter your phone number" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <div class="mb-3">
                <label for="confirm-password" class="form-label">Confirm Password:</label>
                <input type="password" id="confirm-password" class="form-control" placeholder="Confirm your password" required>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Gender:</label>
                <select id="gender" class="form-select" required>
                    <option value="" disabled selected>Select your gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="dob" class="form-label">Date of Birth:</label>
                <input type="date" id="dob" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="year" class="form-label">Year:</label>
                <select id="year" class="form-select" required>
                    <option value="" disabled selected>Select your year</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <div class="text-center mt-3">
            <p>Already have an account? <a href="login.php">Log In</a></p>
        </div>
    </div>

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

    <script src="template/javascipt/signup.js"></script>
</body>

</html>
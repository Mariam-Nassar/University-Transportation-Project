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
    <title>Driver Communication</title>
    <link rel="stylesheet" href="template/css/styles-event.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <div class="card">
            <div class="card-header bg-primary text-white" style="background-color:#583a83 !important">
                Messages with Driver
            </div>
            <div class="card-body">
                <div id="message-area" class="mb-3" style="height: 300px; overflow-y: scroll; border: 1px solid #ddd;"></div>
                <form id="message-form">
                    <div class="input-group">
                        <input type="text" class="form-control" id="message-input" placeholder="Type your message">
                        <button type="submit" class="btn btn-primary" style="background-color:#583a83 !important">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="template/javascipt/chat-valdition.js"></script>
</body>

</html>
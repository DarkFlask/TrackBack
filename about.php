<?php 

    session_start();
    include("php/config.php");

    
    if (!isset($_SESSION['valid'])) {
        header("Location: index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>About Us</title>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="nav">
        <div class="logo">
            <a href="about.php">
                <img src="APPDEV LOGO.png" alt="Lost and Found Logo" class="logo-img">
            </a>
        </div>
        <div class="right-links">
            <a href="home.php">Profile</a>
            <a href="php/logout.php"> <button class="btn">Log Out</button> </a>
        </div>
    </div>

    <!-- Main Content Section -->
    <main>
        <div class="main-box about-page">
            <div class="box">
                <h1>About Us</h1>
                <p>Welcome to the Lost and Found website! Our goal is to help users find lost items and return them to their rightful owners. Whether you've lost something valuable or found an item, our platform helps you reconnect with others in a simple and efficient way.</p>
                <p>If you have any questions or need assistance, feel free to contact us through the contact page.</p>
            </div>
        </div>
    </main>

</body>
</html>

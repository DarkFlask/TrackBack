<?php 
// Start the session to maintain user login state
session_start();
include("php/config.php");

// If the user is not logged in, redirect them to the login page
if (!isset($_SESSION['valid'])) {
    header("Location: index.php");
    exit();
}

// Fetch and filter lost items based on search query
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
$query = "SELECT * FROM lost_items WHERE status != 'pending'";
if (!empty($search)) {
    $query .= " AND name LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Main Menu</title>
    <style>
        /* Ensure the footer stays at the bottom */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            padding: 20px;
        }

        footer {
            text-align: center;
            color: black;
            padding: 20px;
            background-color: white;
            border-top: 2px solid #333;
        }

        .nav {
            background-color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #333;
        }

        .nav .logo-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .title-container h2 {
            font-size: 40px;
            margin: 0;
        }

        .right-links a, .right-links button {
            text-decoration: none;
            color: white;
            background-color: #8a2be2;
            padding: 10px 15px;
            border-radius: 10px;
            margin-left: 10px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .right-links button:hover, .right-links a:hover {
            background-color: #5c1580;
        }

        .top-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-form input {
            height: 35px;
            padding: 0 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
            outline: none;
        }

        .search-form button {
            background-color: #4c44b6ce;
            border: none;
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-form button:hover {
            opacity: 0.82;
        }

        .item-container .item-box img.item-img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="nav">
        <a href="Menu.php">
            <img src="APPDEV LOGO.png" alt="Lost and Found" class="logo-img">
        </a>
        <!-- Centered Title -->
        <div class="title-container">
            <h2>TrackBack: A Lost and Found Management System</h2>
        </div>
        <div class="right-links">
            <a href="home.php">Profile</a>
            <!-- About Us Button -->
            <a href="about_us.php">
                <button class="btn">About Us</button>
            </a>
            <a href="php/logout.php"><button class="btn">Log Out</button></a>
        </div>
    </div>

    <!-- Main Content Section -->
    <main>
        <div class="main-box menu-page">
            <div class="top-section">
                <h1>Lost Items</h1>
                <!-- Search Bar -->
                <form action="" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search items..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>

            <!-- Button to report a lost item -->
            <a href="report-item.php" class="btn report-btn">Report Lost Item</a>

            <!-- Lost Items Section -->
            <div class="item-container">
                <!-- Dynamically display lost items (items that are not pending) -->
                <?php while ($item = mysqli_fetch_assoc($result)): ?>
                    <div class="item-box">
                        <a href="item-details.php?id=<?php echo $item['id']; ?>">
                            <img src="images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="item-img">
                        </a>
                        <p><?php echo $item['name']; ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer>
        <p>© 2024 TrackBack. All rights reserved.</p>
    </footer>
</body>
</html>

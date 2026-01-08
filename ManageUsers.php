<?php
include("php/config.php");

// Initialize search term variable
$searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';

// Modify the query to include search functionality
$query = "SELECT id, Username, Email, Age FROM users";
if ($searchTerm != '') {
    $query .= " WHERE Username LIKE '%$searchTerm%' OR Email LIKE '%$searchTerm%' OR Age LIKE '%$searchTerm%'";
}
$query .= " ORDER BY id DESC"; // Ordering by ID in descending order

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Manage Users</title>
    <style>
        /* Navigation bar styles */
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: white; /* Change background color to white */
            color: black; /* Change text color to black for contrast */
        }

        .nav .logo-img {
            width: 50px;
            height: auto;
        }

        .nav .admin-dashboard-text {
            font-size: 27px;
            font-weight: bold;
            color: black; /* Text color of heading */
        }

        .nav .right-links {
            display: flex;
            align-items: center;
        }

        /* Home button container styles */
        .home-button-container {
            margin-right: 10px; /* Add space between Home and Log Out buttons */
        }

        /* Button styles */
        .btn {
            padding: 8px 15px;
            margin-left: 10px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #555;
        }

        /* Home button specific styles */
        .home-button-container .btn {
            background-color: #4CAF50; /* Green background for Home button */
        }

        .home-button-container .btn:hover {
            background-color: #45a049; /* Darker green on hover */
        }

        /* Table styles */
        .user-table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .user-table th, .user-table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .user-table th {
            background-color: #4CAF50;
            color: white;
        }

        .user-table td {
            background-color: #f9f9f9;
        }

        .user-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .user-table tr:hover {
            background-color: #ddd;
        }

        /* Button styles for Delete */
        .btn.delete {
            background-color: #DC3545;
        }

        .btn:hover {
            opacity: 0.8;
        }

        /* Center heading */
        .center-text {
            text-align: center;
            margin-top: 20px;
            font-size: 24px;
            font-weight: bold;
        }

        /* Search container style */
        .search-container {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .search-container input[type="text"] {
            padding: 8px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .search-container button {
            padding: 8px 15px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #555;
        }

        /* General container and layout styles */
.container {
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
    margin-top: -260px; /* Move the table 3 lines upward (adjust this value if necessary) */
}
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="nav">
        <a href="AdminMenu.php">
            <img src="APPDEV LOGO.png" alt="TrackBack Logo" class="logo-img">
        </a>
        <span class="admin-dashboard-text">TrackBack: Manage Registered Users</span>
        <div class="right-links">
            <!-- Home Button Container -->
            <div class="home-button-container">
                <a href="AdminMenu.php"><button class="btn">Home</button></a>
            </div>

            <!-- Log Out Button -->
            <a href="php/logout.php"><button class="btn">Log Out</button></a>
        </div>
    </div>

    <!-- Search Form - Positioned below the navigation bar -->
    <div class="search-container">
        <form method="get" action="">
            <input type="text" name="search" placeholder="Search by Username, Email, or Age" value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- User Table -->
    <div class="container">
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Display user details in table rows
                    while ($user = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$user['Username']}</td>
                                <td>{$user['Email']}</td>
                                <td>{$user['Age']}</td>
                                <td>
                                    <a href='delete_user.php?id={$user['id']}' class='btn delete' onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="center-text">No users found.</p>
        <?php } ?>
    </div>

</body>
</html>

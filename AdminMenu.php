<?php 
session_start();

// Check if the user is logged in as admin
if ($_SESSION['valid'] != "TrackBackADMIN@gmail.com") {
    header("Location: index.php"); // Redirect to login page if not admin
    exit();
}

// Include database connection
include("php/config.php");

// Handle item deletion
if (isset($_GET['delete_id'])) {
    $item_id = $_GET['delete_id'];
    $query = "DELETE FROM lost_items WHERE id = $item_id";
    
    if (mysqli_query($con, $query)) {
        header("Location: AdminMenu.php"); // Redirect back to the Admin Menu
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
}

// Check if the form is submitted to update the status and claimed info
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = $_POST['item_id'];
    $status = $_POST['status'];
    $claimed_name = isset($_POST['claimed_name']) ? $_POST['claimed_name'] : null;
    $claimed_contact = isset($_POST['claimed_contact']) ? $_POST['claimed_contact'] : null;

    if ($status == 'claimed') {
        $query = "UPDATE lost_items SET status = 'claimed', claimed_name = '$claimed_name', claimed_contact = '$claimed_contact' WHERE id = $item_id";
    } else {
        $query = "UPDATE lost_items SET status = 'unclaimed', claimed_name = NULL, claimed_contact = NULL WHERE id = $item_id";
    }

    if (mysqli_query($con, $query)) {
        header("Location: AdminMenu.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}

// Search functionality
$search_term = "";
if (isset($_GET['search'])) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
}

// Modify the query to include the search term and ensure the latest item is at the top
$query = "SELECT * FROM lost_items WHERE name LIKE '%$search_term%' OR description LIKE '%$search_term%' OR location LIKE '%$search_term%' ORDER BY found_date DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Admin Menu</title>
    <style>
        .styled-table { /* styling for table */ }
        .nav { /* styling for navigation */ }
        .admin-dashboard-text { /* styling for dashboard title */ }
        .claimed-fields { display: none; }
        .center-text {
            text-align: center;
            margin-top: 20px; /* Adjust as needed */
        }

        .styled-table { /* styling for table */ }
        .nav { /* styling for navigation */ }
        .admin-dashboard-text {
            font-size: 27px;
            font-weight: bold;
            margin-top: 1em;
        }
        .claimed-fields { display: none; }
        .center-text {
            text-align: center;
            margin-top: 20px; /* Adjust as needed */
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
<div class="nav">
    <a href="AdminMenu.php">
        <img src="APPDEV LOGO.png" alt="Lost and Found" class="logo-img">
    </a>
    <span class="admin-dashboard-text">TrackBack: A Lost and Found Management System</span>
    <div class="right-links">
        <a href="ManageUsers.php"><button class="btn">Manage Users</button></a>
        <a href="php/logout.php"><button class="btn">Log Out</button></a>
    </div>
</div>

    <!-- Search Form -->
    <div class="center-text">
        <form method="GET" action="AdminMenu.php">
            <input type="text" name="search" placeholder="Search by item name or description" value="<?php echo $search_term; ?>">
            <button type="submit" class="btn">Search</button>
        </form>
    </div>

    <!-- Manage Lost Items Table -->
    <h2 class="center-text">Admin Dashboard</h2>
    <table class="styled-table">
        <thead>
            <tr>
                <th>Item ID</th>
                <th>Item Image</th>
                <th>Item Name</th>
                <th>Description</th>
                <th>Location</th>
                <th>Date Found</th>
                <th>Contact Number of Founder</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><img src="<?php echo 'images/' . $row['image']; ?>" alt="Item Image" width="150" height="150"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><?php echo $row['found_date']; ?></td>
                    <td><?php echo $row['contact_info']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <form action="AdminMenu.php" method="POST">
                            <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                            <select name="status" id="status_<?php echo $row['id']; ?>" onchange="showClaimedFields(<?php echo $row['id']; ?>)">
                                <option value="unclaimed" <?php if ($row['status'] != 'claimed') echo 'selected'; ?>>Unclaimed</option>
                                <option value="claimed" <?php if ($row['status'] == 'claimed') echo 'selected'; ?>>Claimed</option>
                            </select>
                            <div id="claimed-fields-<?php echo $row['id']; ?>" class="claimed-fields">
                                <br>
                                <label for="name_<?php echo $row['id']; ?>">Your Name:</label>
                                <input type="text" name="claimed_name" id="name_<?php echo $row['id']; ?>" placeholder="Enter your name"><br>
                                <label for="contact_<?php echo $row['id']; ?>">Contact Number:</label>
                                <input type="text" name="claimed_contact" id="contact_<?php echo $row['id']; ?>" placeholder="Enter your contact number">
                            </div>
                            <input type="submit" name="update" value="Update Status" class="btn">
                        </form>
                        <!-- Delete Button -->
                        <a href="AdminMenu.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this item?')">
                            <button class="btn" style="background-color: red;">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <script>
        function showClaimedFields(itemId) {
            var status = document.getElementById('status_' + itemId).value;
            var claimedFields = document.getElementById('claimed-fields-' + itemId);
            if (status === 'claimed') {
                claimedFields.style.display = 'block';
            } else {
                claimedFields.style.display = 'none';
            }
        }
    </script>

</body>
</html>

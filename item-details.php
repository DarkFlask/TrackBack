<?php
// Include database connection
include("php/config.php");

// Fetch item details based on the ID passed in the URL
$item_id = $_GET['id']; // Get the item ID from the URL

$query = "SELECT * FROM lost_items WHERE id = $item_id";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Item not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Item Details</title>
    <style>
        /* Center the content */
        body {
            text-align: center;
        }

        /* Style for the Item Details table */
        .styled-table {
            margin: 0 auto;
            width: 80%; /* Adjust the width as needed */
            border-collapse: collapse;
            background-color: white;
        }

        .styled-table th, .styled-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .styled-table tr:hover {
            background-color: #f1f1f1;
        }

        /* Style for the Back to Menu button */
        .btn {
            background-color: #8a2be2; /* Green (same as logout button color) */
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 20px;
        }

        .btn:hover {
            background-color: #8a2be2;
        }

        /* Center the button */
        .back-button-container {
            text-align: center;
            margin-top: 20px;
        }

        /* Style for dynamic status color */
        .status-unclaimed {
            color: red;
        }

        .status-claimed {
            color: green;
        }
    </style>
</head>
<body>

    <!-- Display item details -->
    <h2>Item Details</h2>
    <table class="styled-table">
        <tr>
            <td>Item ID</td>
            <td><?php echo $row['id']; ?></td>
        </tr>
        <tr>
            <td>Item Image</td>
            <td><img src="<?php echo 'images/' . $row['image']; ?>" alt="Item Image" width="100" height="100"></td>
        </tr>
        <tr>
            <td>Item Name</td>
            <td><?php echo $row['name']; ?></td>
        </tr>
        <tr>
            <td>Description</td>
            <td><?php echo $row['description']; ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <!-- Dynamically change the font color based on status -->
            <td class="<?php echo ($row['status'] == 'claimed') ? 'status-claimed' : 'status-unclaimed'; ?>">
                <?php echo $row['status']; ?>
            </td>
        </tr>
        <!-- Display Date Found -->
        <tr>
            <td>Date Found</td>
            <td><?php echo $row['found_date']; ?></td>
        </tr>
        <!-- Display Location Lost -->
        <tr>
            <td>Location Lost</td>
            <td><?php echo $row['location']; ?></td>
        </tr>
        <!-- Display Contact Info -->
        <tr>
            <td>Contact Number of Founder</td>
            <td><?php echo $row['contact_info']; ?></td>
        </tr>

        <?php if ($row['status'] == 'claimed'): ?>
            <tr>
                <td>Claimed By</td>
                <td><?php echo $row['claimed_name']; ?></td>
            </tr>
            <tr>
                <td>Contact Number Claimant</td>
                <td><?php echo $row['claimed_contact']; ?></td>
            </tr>
        <?php endif; ?>
        
    </table>

    <!-- Centered button -->
    <div class="back-button-container">
        <a href="Menu.php"><button class="btn">Back to Menu</button></a>
    </div>

</body>
</html>
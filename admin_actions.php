<?php
session_start();

// Check if the user is logged in as admin
if ($_SESSION['valid'] != "TrackBackADMIN@gmail.com") {
    header("Location: index.php"); // Redirect to login page if not admin
    exit();
}

// Include database connection
include("php/config.php");

// Check if the form was submitted to update the status
if (isset($_POST['update'])) {
    // Get the item ID and the new status
    $item_id = $_POST['item_id'];
    $new_status = $_POST['status'];

    // Validate inputs
    if (!empty($item_id) && !empty($new_status)) {
        // Update the item's status in the database
        $query = "UPDATE lost_items SET status='$new_status' WHERE id='$item_id'";

        // Execute the query
        if (mysqli_query($con, $query)) {
            // Successfully updated the status, no redirect here
            // We will not redirect to another page, to keep the item in the table
            // Just set a success message or whatever you want to show
            echo "Status updated successfully!";
        } else {
            // If there's an error, show a message
            echo "Error updating status: " . mysqli_error($con);
        }
    } else {
        echo "Error: Missing item ID or status!";
    }
}
?>

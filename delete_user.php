<?php
include("php/config.php");

// Check if the 'id' parameter is passed in the URL
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Perform the delete operation
    $query = "DELETE FROM users WHERE id = ?";
    if ($stmt = mysqli_prepare($con, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        if (mysqli_stmt_execute($stmt)) {
            // Redirect back to ManageUsers.php after successful deletion
            header("Location: ManageUsers.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($con);
        }
    } else {
        echo "Error preparing the SQL statement: " . mysqli_error($con);
    }
} else {
    echo "No user ID provided.";
}

// Close the connection
mysqli_close($con);
?>

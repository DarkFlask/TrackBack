<?php
session_start();
include("php/config.php");

// If the user is not logged in, redirect them to the login page
if (!isset($_SESSION['valid'])) {
    header("Location: index.php");
    exit();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = mysqli_real_escape_string($con, $_POST['item_name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $contact_info = mysqli_real_escape_string($con, $_POST['contact_info']);
    $found_date = mysqli_real_escape_string($con, $_POST['found_date']); // Get the found date from the form

    // Handle image upload
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_error = $_FILES['image']['error'];
    $image_size = $_FILES['image']['size'];
    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

    if ($image_error === 0 && in_array($image_ext, $allowed_ext) && $image_size <= 5000000) {
        $image_new_name = uniqid('', true) . '.' . $image_ext;
        $image_destination = 'images/' . $image_new_name;

        // Move the uploaded file to the images folder
        move_uploaded_file($image_tmp, $image_destination);

        // Insert the new item into the database, including the found_date
        $query = "INSERT INTO lost_items (name, description, location, contact_info, image, found_date) 
                  VALUES ('$item_name', '$description', '$location', '$contact_info', '$image_new_name', '$found_date')";

        if (mysqli_query($con, $query)) {
            echo "<script>alert('Lost item reported successfully!'); window.location.href = 'menu.php';</script>";
        } else {
            echo "<script>alert('Error submitting lost item. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Invalid image or file too large. Please upload a valid image (max 5MB).');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Report Lost Item</title>

    <!-- Add JavaScript for image preview -->
    <script>
        function previewImage() {
            var file = document.getElementById("image").files[0];
            var reader = new FileReader();

            reader.onloadend = function() {
                var previewContainer = document.getElementById("imagePreview");
                var imgElement = document.createElement("img");
                imgElement.src = reader.result;
                imgElement.alt = "Image Preview";
                imgElement.style.maxWidth = "100%";
                imgElement.style.maxHeight = "300px";  // Limit the size of the preview image
                previewContainer.innerHTML = '';  // Clear previous preview
                previewContainer.appendChild(imgElement);
            };

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</head>

    <style>
        /* General reset */
    body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #e9edff; /* Light pastel blue */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}


        .nav {
            position: absolute;
            top: 0;
            width: 100%;
            background-color: #fff;
            padding: 10px 20px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-img {
            height: 50px;
        }

        .right-links a {
            margin-left: 15px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .btn {
            background-color: #8a2be2;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #8a2be2;
        }

        /* Main container for the form */
        .main-box {
            background: #fff;
            border-radius: 15px;
            padding: 20px 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        .field {
            margin-bottom: 15px;
            text-align: left;
        }

        .field label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .field input,
        .field textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .field input[type="file"] {
            padding: 5px;
        }

        /* Image preview */
        #imagePreview {
            margin-top: 10px;
            max-width: 100%;
            text-align: center;
        }

        #imagePreview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        /* Buttons container */
        .button-container {
            margin-top: 20px;
            display: flex;
            justify-content: space-around;
        }

        .cancel-btn {
            background-color: #ddd;
            color: #333;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
        }

        .cancel-btn:hover {
            background-color: #8a2be2;
        }
    </style>

    <script>
        function previewImage() {
            var file = document.getElementById("image").files[0];
            var reader = new FileReader();

            reader.onloadend = function() {
                var previewContainer = document.getElementById("imagePreview");
                var imgElement = document.createElement("img");
                imgElement.src = reader.result;
                imgElement.alt = "Image Preview";
                previewContainer.innerHTML = '';  // Clear previous preview
                previewContainer.appendChild(imgElement);
            };

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</head>
<body>
    <!-- Header -->
    <div class="nav">
        <a href="Menu.php">
            <img src="APPDEV LOGO.png" alt="Lost and Found" class="logo-img">
        </a>
        <div class="right-links">
            <a href="home.php">Home</a>
            <a href="php/logout.php"><button class="btn">Log Out</button></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-box">
        <h1>Report Lost Item</h1>
        <form action="report-item.php" method="POST" enctype="multipart/form-data">
            <div class="field">
                <label for="item_name">Item Name</label>
                <input type="text" id="item_name" name="item_name" required>
            </div>
            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="field">
                <label for="location">Location Lost</label>
                <input type="text" id="location" name="location" required>
            </div>
            <div class="field">
                <label for="contact_info">Contact Information</label>
                <input type="text" id="contact_info" name="contact_info" required>
            </div>
            <div class="field">
                <label for="found_date">Date Found</label>
                <input type="date" id="found_date" name="found_date" required>
            </div>
            <div class="field">
                <label for="image">Upload Image</label>
                <input type="file" id="image" name="image" accept="image/*" onchange="previewImage()" required>
            </div>

            <!-- Image Preview -->
            <div id="imagePreview"></div>

            <!-- Buttons -->
            <div class="button-container">
                <button type="submit" class="btn">Submit Lost Item</button>
                <a href="menu.php" class="cancel-btn">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>

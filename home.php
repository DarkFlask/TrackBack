<?php 
   session_start();
   include("php/config.php");
   if(!isset($_SESSION['valid'])){
    header("Location: index.php");
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fff;
            padding: 10px 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .nav .logo-img {
            height: 50px;
        }
        .nav .right-links a,
        .nav .right-links button {
            margin-left: 10px;
            text-decoration: none;
            font-weight: bold;
            color: #4b0082;
        }
        .nav .right-links button {
            border: none;
            background-color: #8a2be2;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .nav .right-links button:hover {
            background-color: #4500b5; /* Darker purple on hover */
        }
        .center-button-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center; /* Centers the button */
        }
        .btn {
            background-color: #8a2be2; /* Matches About Us button */
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }
        .btn:hover {
            background-color: #4500b5; /* Darker purple on hover */
        }
        footer {
            text-align: center;
            color: black;
            padding: 20px;
            background-color: white;
            border-top: 2px solid #333; /* Optional border for distinction */
        }
    </style>
    <title>Home</title>
</head>
<body>
    <div class="nav">
        <a href="Menu.php">
            <img src="APPDEV LOGO.png" alt="Lost and Found Logo" class="logo-img">
        </a>

        <div class="right-links">
            <?php 
                $id = $_SESSION['id'];
                $query = mysqli_query($con,"SELECT * FROM users WHERE Id=$id");

                while($result = mysqli_fetch_assoc($query)){
                    $res_Uname = $result['Username'];
                    $res_Email = $result['Email'];
                    $res_Age = $result['Age'];
                    $res_id = $result['Id'];
                }

                echo "<a href='edit.php?Id=$res_id'>Edit Profile</a>";
            ?>
            <a href="about_us.php">
                <button class="btn">About Us</button>
            </a>
            <a href="php/logout.php">
                <button class="btn">Log Out</button>
            </a>
        </div>
    </div>

    <main>
       <div class="main-box top">
          <div class="top">
            <div class="box">
                <p>Hello <b><?php echo $res_Uname ?></b>, Welcome</p>
            </div>
            <div class="box">
                <p>Your email is <b><?php echo $res_Email ?></b>.</p>
            </div>
          </div>
          <div class="bottom">
            <div class="box">
                <p>And you are <b><?php echo $res_Age ?> years old</b>.</p> 
            </div>
          </div>
       </div>
    </main>

    <!-- Center-Middle Button -->
    <div class="center-button-container">
        <a href="Menu.php">
            <button class="btn">Go to Menu</button>
        </a>
    </div>

</body>
</html>

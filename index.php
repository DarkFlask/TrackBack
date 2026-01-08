<?php 
   session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Login</title>
</head>
<body>
      <!-- Logo and TrackBack above the login form -->
      <div class="nav">
          <div class="logo-container">
              <img src="APPDEV LOGO.png" alt="Logo" class="logo-img">
              <span class="site-name" style="font-size: 3rem; font-weight: 700;">TrackBack</span> 
          </div>
      </div>

      <div class="container">
        <div class="box form-box">
            <?php 
              include("php/config.php");
              if(isset($_POST['submit'])){
                $email = mysqli_real_escape_string($con,$_POST['email']);
                $password = mysqli_real_escape_string($con,$_POST['password']);

                // Check if email and password match admin credentials
                if ($email == "TrackBackADMIN@gmail.com" && $password == "admin") {
                    // Set session variables for admin
                    $_SESSION['valid'] = $email;
                    $_SESSION['username'] = "Admin"; // You can customize the username here
                    header("Location: AdminMenu.php"); // Redirect to admin menu page
                    exit();
                } else {
                    // Check for user credentials in the database
                    $result = mysqli_query($con, "SELECT * FROM users WHERE Email='$email' AND Password='$password'") or die("Select Error");
                    $row = mysqli_fetch_assoc($result);

                    if(is_array($row) && !empty($row)){
                        // Set session variables for normal user
                        $_SESSION['valid'] = $row['Email'];
                        $_SESSION['username'] = $row['Username'];
                        $_SESSION['age'] = $row['Age'];
                        $_SESSION['id'] = $row['Id'];
                        header("Location: Menu.php"); // Redirect to user menu page
                        exit();
                    } else {
                        echo "<div class='message'>
                                <p>Wrong Username or Password</p>
                              </div> <br>";
                        echo "<a href='index.php'><button class='btn'>Go Back</button>";
                    }
                }
              } else {
            ?>
            <header>Login</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login" required>
                </div>
                <div class="links">
                    Don't have an account? <a href="register.php">Sign Up Now</a>
                </div>
            </form>
        </div>
        <?php } ?>
      </div>
</body>
</html>

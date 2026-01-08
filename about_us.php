<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - TrackBack</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        html, body {
            height: 100%; /* Ensure the body and HTML occupy full height */
            margin: 0;
            display: flex;
            flex-direction: column; /* Flexbox layout for stacking elements */
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #e4e9f7; /* Light violet background */
            color: #333;
        }

        .header {
            position: relative;
            padding: 20px 20px 20px 80px;
            background-color: white;
            color: black;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid #333; /* Optional border for distinction */
        }

        .header img {
            position: absolute;
            top: 50%;
            left: 20px;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .header-content {
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 2.5rem;
        }

        .header p {
            margin-top: 10px;
            font-size: 1.2rem;
        }

        .buttons {
            position: absolute;
            top: 20px;
            right: 25px;
            display: flex;
            gap: 10px;
        }

        .buttons a,
        .buttons button {
            text-decoration: none;
            color: white;
            font-weight: bold;
            background-color: #8a2be2; /* Button purple */
            padding: 10px 15px;
            height: 40px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
        }

        .buttons button:hover,
        .buttons a:hover {
            background-color: #5c1580; /* Darker hover effect */
        }

        .about-project {
            padding: 40px 20px;
            background-color: white;
            text-align: center;
            margin: 20px auto;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 1200px;
        }

        .about-project h1 {
            color: black;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .about-project p {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #333;
        }

        .team-section {
            text-align: center;
            background: white;
            padding: 40px 20px;
            margin: 20px auto;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 1200px;
        }
        .team-section h2 {
            font-size: 2rem;
            margin-bottom: 30px;
            color: black;
        }
        .team-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        .team-member {
            max-width: 200px;
            text-align: center;
        }
        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .team-member h3 {
            margin-top: 10px;
            font-size: 1.2rem;
            color: #333;
        }

        footer {
            text-align: center;
            color: black;
            padding: 20px;
            background-color: white;
            border-top: 2px solid #333;
            margin-top: auto; /* Ensures footer stays at the bottom */
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="header">
        <img src="APPDEV LOGO.png" alt="Lost and Found" class="logo-img">
        <div class="header-content">
            <h1>TrackBack</h1>
            
        </div>
        <!-- Buttons -->
        <div class="buttons">
            <a href="Menu.php">Home</a>
            <a href="home.php">Profile</a>
            <a href="php/logout.php"><button>Log Out</button></a>
        </div>
    </div>

    <!-- About Us Section -->
    <div class="about-project">
        <h1>About Us</h1>
        <p>
            The Lost and Found Management System is designed to simplify and improve the management of misplaced items. 
            By replacing outdated methods, our system provides a user-friendly, cloud-based solution to ensure faster item 
            retrieval and improved customer satisfaction. This innovative approach reduces inefficiencies, enhances 
            operational control, and minimizes losses, creating a seamless experience for both personnel and clients.
        </p>
    </div>

    <!-- Team Section -->
    <div class="team-section">
        <h2>Developers</h2>
        <div class="team-container">
            <div class="team-member">
                <img src="kiele.PNG" alt="Kiele Manuele Hernandez">
                <h3>Kiele Manuele Hernandez</h3>
            </div>
            <div class="team-member">
                <img src="migs.png" alt="Miguel Rivera">
                <h3>Miguel Rivera</h3>
            </div>
            <div class="team-member">
                <img src="charles.png" alt="Charles Joey Suazon">
                <h3>Charles Joey Suazon</h3>
            </div>
            <div class="team-member">
                <img src="renz.png" alt="Charlon Renz Ramos">
                <h3>Charlon Renz Ramos</h3>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer>
        <p>© 2024 TrackBack. All rights reserved.</p>
    </footer>
</body>
</html>

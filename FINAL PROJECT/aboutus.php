<?php
// About Us Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SnapZone Football Photography</title>
    <link rel="stylesheet" href="stylesheet.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

    
    <style>
        .about-header {
            background: url('Photos/photo3.jpeg') center/cover no-repeat;
            height: 50vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            backdrop-filter: brightness(0.7);
        }

        .about-header h1 {
            font-size: 3rem;
            text-shadow: 0 0 10px black;
        }

        .about-section {
            width: 80%;
            margin: 40px auto;
            line-height: 1.6;
            text-align: center;
        }

        .profile {
            margin-top: 50px;
        }

        .profile img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1e90ff;
        }

        .profile h3 {
            margin-top: 15px;
            font-size: 22px;
        }

        .profile p {
            max-width: 600px;
            margin: auto;
            margin-top: 10px;
            color: #ccc;
        }

        .mission-box {
            background-color: #1a1a1a;
            padding: 30px;
            border-radius: 12px;
            margin: 40px auto;
            width: 70%;
        }

    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">snapzone</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="clientlist.php">Client List</a></li>

                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                
            </ul>
        </div>
    </div>
</nav>

    <!-- Header Banner -->
    <div class="about-header">
        <h1>About SnapZone</h1>
    </div>

    <!-- About Section -->
    <div class="about-section">
        <h2>Who We Are</h2>
        <p>
            SnapZone is a football-focused photography service dedicated to capturing every 
            emotion, tackle, goal, and moment of glory on the pitch.  
            We aim to transform fast-paced football action into high-quality, unforgettable visuals.
        </p>

        <div class="mission-box">
            <h2>Our Mission</h2>
            <p>
                To provide football teams, athletes, and fans with professional-grade action 
                photography that highlights passion, intensity, and the beauty of the game.  
                Every photo tells a story — and our mission is to capture yours.
            </p>
        </div>

        <!-- Photographer Profile -->
        <div class="profile">
            <img src="Photos/photo7.jpeg" alt="Photographer">
            <h3>Darren Alexander</h3>
            <p>
                A passionate football photographer with years of experience capturing matches from 
                local Sunday leagues to competitive club games. Dedicated to delivering sharp, dynamic, 
                and impactful images for players and teams.
            </p>
        </div>
    </div>

    <footer>
        &copy; <span id="year"></span> SnapZone Football. All rights reserved.
    </footer>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>
</html>

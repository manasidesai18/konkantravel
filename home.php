<?php
session_start();
$username = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Konkan Travel Explorer</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Fullscreen video */
        #bg-video {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            z-index: -1; /* Push video behind content */
            object-fit: cover;
            filter: brightness(70%); /* Dark overlay effect */
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: white; /* Text color visible over video */
        }

        header {
            background: rgba(0,0,0,0.5); /* Transparent background */
            padding: 15px;
        }

        header h1 {
            margin: 0;
            color: #fff;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 12px;
            font-weight: bold;
        }

        nav a:hover {
            color: #ffdd57;
        }

        main {
            padding: 100px 20px;
            text-align: center;
        }

        main h1 {
            font-size: 3em;
            margin-bottom: 10px;
        }

        main p {
            font-size: 1.2em;
        }
    </style>
</head>
<body>

<!-- Background Travel Video -->
<video autoplay muted loop id="bg-video">
    <source src="images\travel.mp4" type="video/mp4">
    Your browser does not support the video tag.
</video>

<header>
    <h1>Konkan Travel Explorer</h1>
    <nav>
        <a href="home.php">Home</a>
        <a href="destinations.php">Destinations</a>
        <a href="packages.php">Packages</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact</a>
        <a href="admin_login.php">Admin login</a>
        <?php if ($username): ?>
            <a href="logout.php">Logout (<?php echo htmlspecialchars($username); ?>)</a>
        <?php else: ?>
            <a href="register.php"> Register</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <h1>Welcome to Konkan Travel!</h1>
    <p>Explore our top destinations and book your trip instantly.</p>
</main>

</body>
</html>

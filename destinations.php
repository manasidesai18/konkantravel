<?php
include 'db.php';

// Fetch all destinations from DB
$result = $conn->query("SELECT * FROM destinations_1 ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Destinations - Konkan Travel Explorer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f9f9f9;
        }
        header {
            background: #2b6777;
            padding: 15px;
            color: white;
        }
        nav {
            background: #9af8ebff;
            padding: 10px;
        }
        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            padding: 20px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .destination-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: auto;
        }
        .destination-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .destination-card:hover {
            transform: scale(1.05);
        }
        .destination-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .destination-card h3 {
            margin: 10px 0 5px;
        }
        .destination-card p {
            color: #555;
            padding: 0 10px;
            font-size: 14px;
        }
        .btn {
            display: block;
            margin: 10px auto 15px;
            background: #2b6777;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background: #1f4d5c;
        }
    </style>
</head>
<body>

<header>
    <h1>Konkan Travel Explorer</h1>
</header>

<nav>
    <a href="home.php">Home</a>
    <a href="destinations.php" class="active">Destinations</a>
    <a href="packages.php">Packages</a>
    <a href="about.php">About Us</a>
    <a href="contact.php">Contact</a>
    <a href="register.php">Register</a>
    <a href="admin_login.php">Admin Login</a>
    
</nav>

<main>
    <h2>Explore Our Destinations</h2>
    <div class="destination-grid">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="destination-card">
                <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <p><?php echo $row['description']; ?></p>
                <p><b>Location:</b> <?php echo $row['location']; ?></p>
                <a href="book.php?destination=<?php echo urlencode($row['name']); ?>" class="btn">Book Now</a>
            </div>
        <?php endwhile; ?>
    </div>
</main>

</body>
</html>

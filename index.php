<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php"); // Redirect if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{font-family:Arial,sans-serif;}
        nav ul{list-style:none; padding:0; margin:0; display:flex; background:#333;}
        nav ul li{margin:0;}
        nav ul li a{display:block; padding:10px 20px; color:#fff; text-decoration:none;}
        nav ul li a:hover{background:#555;}
        .dashboard{padding:20px;}
        .card{background:#f4f4f4; padding:20px; margin-bottom:10px; border-radius:5px;}
    </style>
</head>
<body>
    <h1>Welcome, <?= $_SESSION['admin_username'] ?></h1>
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="destinations.php">Destinations</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard">
        <div class="card">
            <h2>Manage Destinations</h2>
            <p><a href="destinations.php">Go to Destinations CRUD</a></p>
        </div>
        <div class="card">
            <h2>Manage Packages</h2>
            <p><a href="packages.php">Go to Packages CRUD</a></p>
        </div>
    </div>
</body>
</html>

<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Destinations - Konkan Travel Explorer</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin:0; padding:0; }
        header { background: #2b6777; padding: 15px; color: white; }
        nav { background: #9af8ebff; padding: 10px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; font-weight: bold; }
        main { padding: 20px; text-align: center; }
        .destination-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; max-width: 1200px; margin: auto; }
        .destination-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s ease; position: relative; }
        .destination-card:hover { transform: scale(1.05); }
        .destination-card img { width: 100%; height: 180px; object-fit: cover; }
        .destination-card h3 { margin: 10px 0 5px; }
        .destination-card p { color: #555; padding: 0 10px; font-size: 14px; }
        .btn { display: block; margin: 10px auto 15px; background: #2b6777; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; width: 80%; text-align:center; }
        .btn:hover { background: #1f4d5c; }
        .crud-buttons { display:flex; justify-content: space-around; margin-bottom:10px; }
        .crud-buttons a { width: 30%; padding:5px 0; font-size: 12px; }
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
    <a href="login_register.php">Login / Register</a>
</nav>

<main>
    <h2>Our Beautiful Destinations</h2>
    <a href="add_destination.php" class="btn">Add New Destination</a>
    
    <div class="destination-grid">
        <?php
        $sql = "SELECT * FROM destinations ORDER BY id ASC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo '<div class="destination-card">';
                echo '<img src="'.$row['image'].'" alt="'.$row['name'].'">';
                echo '<h3>'.$row['name'].'</h3>';
                echo '<p>'.$row['description'].'</p>';
                echo '<p>Price: ₹'.$row['price'].'</p>';
                
                echo '<div class="crud-buttons">';
                echo '<a href="edit_destination.php?id='.$row['id'].'" class="btn">Edit</a>';
                echo '<a href="delete_destination.php?id='.$row['id'].'" class="btn" onclick="return confirm(\'Are you sure?\')">Delete</a>';
                echo '</div>';

                echo '</div>';
            }
        } else {
            echo "<p>No destinations found.</p>";
        }
        ?>
    </div>
</main>
</body>
</html>

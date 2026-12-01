<?php
include 'db.php';

// Get package ID from URL
if(isset($_GET['package_id'])){
    $package_id = $_GET['package_id'];

    // Fetch package details
    $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $package = $result->fetch_assoc();
}

// Handle booking form submission
if(isset($_POST['book'])){
    $user_name = $_POST['name'];
    $user_email = $_POST['email'];

    // Insert booking info into existing booking table
    $stmt = $conn->prepare("INSERT INTO booking (package_id, user_name, user_email) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $package_id, $user_name, $user_email);
    
    if($stmt->execute()){
        echo "<h3>Booking successful for ".$package['name']."!</h3>";
    } else {
        echo "Error: ".$stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Package</title>
</head>
<body>
<h1>Book Package: <?php echo $package['name']; ?></h1>
<p><?php echo $package['description']; ?></p>
<p>Price: ₹<?php echo $package['price']; ?></p>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>
    <input type="submit" name="book" value="Book Now">
</form>

</body>
</html>

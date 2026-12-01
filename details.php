<?php
session_start();
include 'db.php'; // DB connection

if (!isset($_GET['id'])) {
    echo "No destination selected!";
    exit;
}

$destination_id = intval($_GET['id']);
$query = "SELECT * FROM destinations WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $destination_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Destination not found!";
    exit;
}

$destination = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $destination['name']; ?> - Details</title>
</head>
<body>
    <h1><?php echo $destination['name']; ?></h1>
    <p><strong>District:</strong> <?php echo $destination['district']; ?></p>
    <img src="<?php echo $destination['image']; ?>" alt="<?php echo $destination['name']; ?>" style="max-width:400px;">
    <p><?php echo $destination['description']; ?></p>
    <a href="book.php?id=<?php echo $destination['id']; ?>">Book Now</a>
</body>
</html>

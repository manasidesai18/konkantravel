<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    echo "No destination selected.";
    exit;
}

$id = intval($_GET['id']); // sanitize input

$sql = "SELECT * FROM destinations_1 WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Destination not found.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $row['name']; ?></title>
    <style>
        body { font-family: Arial; background: #f2f2f2; margin: 0; padding: 0; }
        .container { width: 80%; margin: 50px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); text-align: center; }
        img { width: 100%; max-height: 400px; object-fit: cover; border-radius: 8px; }
        h1 { margin: 20px 0; }
        p { color: #555; font-size: 16px; }
    </style>
</head>
<body>

<div class="container">
    <img src="<?php echo $row['ganpatipule.jpg']; ?>" alt="<?php echo $row['1']; ?>">
    <h1><?php echo $row['name']; ?></h1>
    <p><?php echo $row['Ganpatipule']; ?></p>
</div>

</body>
</html>

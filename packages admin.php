<?php
session_start();
include 'db.php';

// Redirect if admin not logged in
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// ----------------------
// Handle Packages CRUD
// ----------------------

// Add Package
if(isset($_POST['add'])) {
    $name = $_POST['name'];
    $details = $_POST['details'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $target = "uploads/".$image;

    if(move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO packages (name, details, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $details, $price, $image);
        $stmt->execute();
        $stmt->close();
        $message = "Package added successfully!";
    } else {
        $message = "Failed to upload image.";
    }
}

// Update Package
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $details = $_POST['details'];
    $price = $_POST['price'];

    if($_FILES['image']['name'] != "") {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
        $conn->query("UPDATE packages SET name='$name', details='$details', price='$price', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE packages SET name='$name', details='$details', price='$price' WHERE id=$id");
    }
    $message = "Package updated successfully!";
}

// Delete Package
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM packages WHERE id=$id");
    $message = "Package deleted successfully!";
}

// Fetch all packages
$result = $conn->query("SELECT * FROM packages");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Packages</title>
    <style>
        body { font-family: Arial, sans-serif; }
        nav ul { list-style: none; padding: 0; margin: 0; display: flex; background: #333; }
        nav ul li { margin: 0; }
        nav ul li a { display: block; padding: 10px 20px; color: #fff; text-decoration: none; }
        nav ul li a:hover { background: #555; }
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 10px; }
        img { width: 100px; }
        form { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Admin Dashboard - Manage Packages</h1>

    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="destinations.php">Destinations</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <?php if(isset($message)) echo "<p>$message</p>"; ?>

    <!-- Add Package Form -->
    <h2>Add Package</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Package Name" required><br><br>
        <textarea name="details" placeholder="Package Details" required></textarea><br><br>
        <input type="text" name="price" placeholder="Price" required><br><br>
        <input type="file" name="image" accept="image/*" required><br><br>
        <input type="submit" name="add" value="Add Package">
    </form>

    <!-- Existing Packages -->
    <h2>All Packages</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Details</th>
            <th>Price</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['details'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><img src="uploads/<?= $row['image'] ?>"></td>
            <td>
                <!-- Inline Edit Form -->
                <form method="POST" enctype="multipart/form-data" style="display:inline-block;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="text" name="name" value="<?= $row['name'] ?>" required>
                    <input type="text" name="details" value="<?= $row['details'] ?>" required>
                    <input type="text" name="price" value="<?= $row['price'] ?>" required>
                    <input type="file" name="image" accept="image/*">
                    <input type="submit" name="update" value="Update">
                </form>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

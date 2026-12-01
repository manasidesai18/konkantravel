<?php
include 'db.php';

// --- ADD NEW DESTINATION ---
if (isset($_POST['add'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $location = $conn->real_escape_string($_POST['location']);

    $image = $_FILES['image']['name'];
    $target = "images/" . basename($image);

    if (!empty($image)) {
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $sql = "INSERT INTO destinations_1 (name, description, location, image) 
            VALUES ('$name', '$description', '$location', '$image')";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// --- DELETE DESTINATION ---
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $sql = "DELETE FROM destinations_1 WHERE id=$id";
    $conn->query($sql);
    header("Location: admin_dashboard.php");
    exit();
}

// --- UPDATE DESTINATION ---
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $location = $conn->real_escape_string($_POST['location']);

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "images/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        $sql = "UPDATE destinations_1 
                SET name='$name', description='$description', location='$location', image='$image'
                WHERE id=$id";
    } else {
        $sql = "UPDATE destinations_1 
                SET name='$name', description='$description', location='$location'
                WHERE id=$id";
    }

    $conn->query($sql);
    header("Location: admin_dashboard.php");
    exit();
}

// --- FETCH DATA ---
$result = $conn->query("SELECT * FROM destinations_1 ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Manage Destinations</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        h1 { text-align: center; color:#2b6777; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: center; }
        form { margin: 0; }
        input, textarea { width: 90%; padding: 6px; margin: 5px 0; }
        button { padding: 6px 12px; cursor: pointer; background: #007bff; color: #fff; border: none; border-radius: 4px; }
        button:hover { background: #0056b3; }
        .delete-btn { background: #dc3545; color: #fff; padding: 5px 10px; text-decoration: none; border-radius:4px; }
        .delete-btn:hover { background: #a71d2a; }
        .edit-btn { background: #28a745; color: #fff; padding: 5px 10px; text-decoration: none; border-radius:4px; }
        .edit-btn:hover { background: #1c7c31; }
        img { width: 100px; height: auto; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>🛠 Admin Dashboard - Manage Destinations</h1>

    <!-- ADD NEW DESTINATION FORM -->
    <h2>Add New Destination</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Destination Name" required><br>
        <textarea name="description" placeholder="Description" required></textarea><br>
        <input type="text" name="location" placeholder="Location" required><br>
        <input type="file" name="image" required><br>
        <button type="submit" name="add">Add Destination</button>
    </form>

    <!-- DESTINATIONS TABLE -->
    <h2>All Destinations</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Destination Name</th>
            <th>Description</th>
            <th>Location</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $row['id']): ?>
                    <!-- EDIT MODE -->
                    <form method="POST" enctype="multipart/form-data">
                        <td><?php echo $row['id']; ?><input type="hidden" name="id" value="<?php echo $row['id']; ?>"></td>
                        <td><input type="text" name="name" value="<?php echo $row['name']; ?>"></td>
                        <td><textarea name="description"><?php echo $row['description']; ?></textarea></td>
                        <td><input type="text" name="location" value="<?php echo $row['location']; ?>"></td>
                        <td>
                            <img src="images/<?php echo $row['image']; ?>" alt="">
                            <input type="file" name="image">
                        </td>
                        <td>
                            <button type="submit" name="update">Update</button>
                            <a href="admin_dashboard.php">Cancel</a>
                        </td>
                    </form>
                <?php else: ?>
                    <!-- NORMAL VIEW -->
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><img src="images/<?php echo $row['image']; ?>" alt=""></td>
                    <td>
                        <a href="admin_dashboard.php?edit=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="admin_dashboard.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

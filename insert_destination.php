<?php
include 'db.php'; // Database connection

if(isset($_POST['submit'])) {
    $name = "Alibaug";
$description = "Beautiful coastal town";
$image = "alibaug.jpg";


        $stmt = $conn->prepare("INSERT INTO destinations_1(name, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $description, $image);

        if($stmt->execute()) {
            echo "Destination added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Failed to upload image.";
    }

    $conn->close();
}
?>

<?php
session_start();
include 'db.php';

// --- Check admin login ---
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// --- Fetch bookings and users ---
$bookings = $conn->query("SELECT * FROM booking ORDER BY id DESC");
$users = $conn->query("SELECT * FROM users ORDER BY id ASC");

// --- Handle booking deletion ---
if (isset($_GET['delete_booking'])) {
    $id = (int)$_GET['delete_booking'];
    $conn->query("DELETE FROM booking WHERE id=$id");
    header("Location: admin_dashboard.php?section=bookings");
    exit();
}

// --- Handle user deletion ---
if (isset($_GET['delete_user'])) {
    $id = (int)$_GET['delete_user'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_dashboard.php?section=users");
    exit();
}

// --- Determine section ---
$section = $_GET['section'] ?? 'destinations';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin:0;
    background: #f4f4f4;
}

/* Top navigation bar */
.navbar {
    display: flex;
    background: #2b6777;
    justify-content: flex-start;
    align-items: center;
    padding: 0 20px;
}
.navbar a {
    color: #fff;
    text-decoration: none;
    padding: 15px 20px;
    display: inline-block;
}
.navbar a:hover {
    background: #1c4f5f;
    border-radius: 4px;
}

/* Highlight active section */
.navbar a.active {
    background: #52ab98;
    border-radius: 4px;
}

/* Main content */
.main {
    padding: 20px;
}

/* Table styling */
table { width:100%; border-collapse: collapse; margin-top:20px; background:#fff; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:center; }
button { padding:6px 12px; cursor:pointer; border:none; border-radius:4px; }
.delete-btn { background:#dc3545; color:#fff; }
.edit-btn { background:#28a745; color:#fff; }
.delete-btn:hover { background:#a71d2a; }
.edit-btn:hover { background:#1c7c31; }
h1 { color:#2b6777; }
</style>
</head>
<body>

<!-- Horizontal Navbar -->
<div class="navbar">
    <a href="?section=destinations" class="<?php if($section=='destinations') echo 'active'; ?>">Manage Destinations</a>
    <a href="?section=bookings" class="<?php if($section=='bookings') echo 'active'; ?>">View Bookings</a>
    <a href="?section=users" class="<?php if($section=='users') echo 'active'; ?>">Manage Users</a>
    <a href="admin_logout.php" style="margin-left:auto;">Logout</a>
</div>

<div class="main">
<?php
if ($section == 'destinations') {
    include 'manage_destinations.php';
}
elseif ($section == 'bookings') {
    echo "<h1>All Bookings</h1>";
    echo "<table>
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Destination</th>
                <th>Amount (₹)</th>
                <th>Booking Date</th>
                <th>Payment Mode</th>
                <th>Payment Status</th>
                <th>Actions</th>
            </tr>";
    while($row = $bookings->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['user_name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['destination']}</td>
                <td>{$row['amount']}</td>
                <td>{$row['booking_date']}</td>
                <td>{$row['payment_mode']}</td>
                <td>{$row['payment_status']}</td>
                <td>
                    <a href='admin_dashboard.php?section=bookings&delete_booking={$row['id']}' class='delete-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
    }
    echo "</table>";
}
elseif ($section == 'users') {
    echo "<h1>Manage Users</h1>";
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Actions</th>
            </tr>";
    while($row = $users->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['email']}</td>
                <td>{$row['password']}</td>
                <td>
                    <a href='admin_dashboard.php?section=users&delete_user={$row['id']}' class='delete-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
    }
    echo "</table>";
}
?>
</div>

</body>
</html>

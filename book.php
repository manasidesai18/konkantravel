<?php
session_start();
include 'db.php'; // DB connection

// ✅ If user not logged in, redirect to register
if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true){
    $_SESSION['redirect_after_login'] = "book.php";
    header("Location: register.php");
    exit();
}

$username = $_SESSION['username'];
$email = isset($_SESSION['email']) ? $_SESSION['email'] : "";

// ✅ Get destination & price from packages.php (if clicked there)
$selected_destination = isset($_GET['destination']) ? $_GET['destination'] : "";
$selected_price = isset($_GET['price']) ? $_GET['price'] : "";

// ✅ Fetch destinations from database
$destinations = [];
$result = $conn->query("SELECT name FROM destinations_1");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()){
        $destinations[] = $row['name'];
    }
}

// ✅ Define preset amounts (you can adjust values)
$amount_options = [1000, 2000, 3000, 4000, 5000, 3999, 4999, 2999, 4000, 5999];

// ✅ If booking form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['destination'])) {
    $user_name = $_POST['user_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $destination = $_POST['destination'];
    $amount = $_POST['amount'];
    $booking_date = $_POST['booking_date'];
    $payment_mode = $_POST['payment_mode'];

    // ✅ Payment status logic
    $payment_status = ($payment_mode === "Cash on Delivery") ? "pending" : "paid";

    $sql = "INSERT INTO booking (user_name, email, phone, destination, amount, booking_date, payment_mode, payment_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssisss", $user_name, $email, $phone, $destination, $amount, $booking_date, $payment_mode, $payment_status);

    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;

        // ✅ If online payment, go to payment.php
        if ($payment_mode !== "Cash on Delivery") {
            header("Location: payment.php?id=" . $booking_id);
            exit();
        }

        // ✅ COD Success Page
        echo "<div style='max-width:500px;margin:50px auto;text-align:center;
                font-family:Arial;background:#fff;padding:20px;border-radius:10px;
                box-shadow:0 4px 10px rgba(0,0,0,0.2);'>
                <h2 style='color:#2b6777;'>Booking Successful!</h2>
                <p>Thank you, <b>" . htmlspecialchars($user_name) . "</b>.</p>
                <p>Your booking for <b>" . htmlspecialchars($destination) . "</b> 
                on <b>" . htmlspecialchars($booking_date) . "</b> has been confirmed.</p>
                <p>Payment Mode: <b>" . htmlspecialchars($payment_mode) . "</b></p>
                <p>Payment Status: <b>" . htmlspecialchars($payment_status) . "</b></p>
                <p>Amount: <b>₹" . htmlspecialchars($amount) . "</b></p>
                <a href='home.php' style='display:inline-block;margin-top:15px;
                padding:10px 20px;background:#2b6777;color:#fff;text-decoration:none;
                border-radius:5px;'>Go Back to Home</a>
              </div>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Now - Konkan Travel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg,#2b6777,#52ab98);
            padding: 20px;
            min-height: 100vh;
        }
        h2 {
            text-align:center;
            margin-bottom:20px;
            color:#fff;
        }
        form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 420px;
            margin: 20px auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        label { font-weight:bold; }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #2b6777;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #52ab98; }
    </style>
</head>
<body>

<h2>📝 Book Your Trip</h2>
<form method="POST" action="">
    <label>Full Name:</label>
    <input type="text" name="user_name" value="<?php echo htmlspecialchars($username); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

    <label>Phone:</label>
    <input type="text" name="phone" placeholder="Enter 10-digit phone number" 
           required pattern="\d{10}" maxlength="10" minlength="10" 
           title="Please enter a valid 10-digit phone number">

    <label>Select Destination:</label>
    <select name="destination" required>
        <option value="">-- Select Destination --</option>
        <?php foreach($destinations as $dest): ?>
            <option value="<?php echo htmlspecialchars($dest); ?>"
                <?php if($selected_destination == $dest) echo "selected"; ?>>
                <?php echo htmlspecialchars($dest); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Amount (₹):</label>
    <!-- Editable input with datalist for selection -->
    <input list="amounts" name="amount" value="<?php echo htmlspecialchars($selected_price); ?>" placeholder="Enter amount or select" required>
    <datalist id="amounts">
        <?php foreach($amount_options as $amt): ?>
            <option value="<?php echo $amt; ?>">₹<?php echo $amt; ?></option>
        <?php endforeach; ?>
    </datalist>

    <label>Booking Date:</label>
    <input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>

    <label>Payment Mode:</label>
    <select name="payment_mode" required>
        <option value="">-- Select Payment --</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="UPI">UPI</option>
        <option value="Credit Card">Credit Card</option>
    </select>

    <button type="submit">Confirm Booking</button>
</form>

</body>
</html>

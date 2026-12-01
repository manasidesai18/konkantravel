<?php
session_start();
include 'db.php';

// ✅ Check if booking ID is provided
if (!isset($_GET['id'])) {
    die("Invalid request");
}

$booking_id = intval($_GET['id']);

// ✅ Fetch booking details
$sql = "SELECT * FROM booking WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Booking not found!");
}

$booking = $result->fetch_assoc();

// ✅ If payment confirmation submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $update = $conn->prepare("UPDATE booking SET payment_status='paid' WHERE id=?");
    $update->bind_param("i", $booking_id);

    if ($update->execute()) {
        echo "<div style='max-width:500px;margin:50px auto;text-align:center;
                font-family:Arial;background:#fff;padding:20px;border-radius:10px;
                box-shadow:0 4px 10px rgba(0,0,0,0.2);'>
                <h2 style='color:green;'>✅ Payment Successful!</h2>
                <p>Your payment for <b>" . htmlspecialchars($booking['destination']) . "</b> has been confirmed.</p>
                <p>Amount: <b>₹" . htmlspecialchars($booking['amount']) . "</b></p>
                <a href='home.php' style='display:inline-block;margin-top:15px;
                padding:10px 20px;background:#2b6777;color:#fff;text-decoration:none;
                border-radius:5px;'>Go Back to Home</a>
              </div>";
    } else {
        echo "<p>Error: " . $update->error . "</p>";
    }

    $update->close();
    $conn->close();
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment - Konkan Travel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg,#2b6777,#52ab98);
            padding: 20px;
            min-height: 100vh;
        }
        .payment-box {
            background: white;
            max-width: 420px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            text-align:center;
        }
        input[readonly] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border:1px solid #ccc;
            background:#f0f0f0;
        }
        button {
            background:#27ae60;
            color:#fff;
            border:none;
            padding:10px 20px;
            font-size:16px;
            border-radius:6px;
            cursor:pointer;
            margin-top:10px;
        }
        button:hover { background:#2ecc71; }
    </style>
</head>
<body>
<div class="payment-box">
    <h2>💳 Complete Payment</h2>
    <p><b>Destination:</b> <?php echo htmlspecialchars($booking['destination']); ?></p>
    <p><b>Payment Mode:</b> <?php echo htmlspecialchars($booking['payment_mode']); ?></p>
    <p><b>Payment Status:</b> <?php echo htmlspecialchars($booking['payment_status']); ?></p>

    <?php if ($booking['payment_status'] === "pending") { ?>
        <form method="POST">
            <!-- Prefilled readonly amount -->
            <label><b>Amount (₹)</b></label>
            <input type="text" name="amount" value="<?php echo htmlspecialchars($booking['amount']); ?>" readonly>
            <button type="submit">Confirm Payment</button>
        </form>
    <?php } else { ?>
        <p style="color:green;">✅ Already Paid</p>
    <?php } ?>
</div>
</body>
</html>

<?php
session_start();
include 'db.php';

// Redirect logged-in users
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true && basename($_SERVER['PHP_SELF'])=="auth.php") {
    header("Location: destinations.php");
    exit();
}

$success_msg = "";
$error_msg = "";

// ------------------ LOGIN ------------------
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        // Compare plain text password
        if ($password === $row['password']) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];

            header("Location: destinations.php");
            exit();
        } else {
            $error_msg = "Invalid password!";
        }
    } else {
        $error_msg = "User not found!";
    }
}

// ------------------ REGISTER ------------------
if (isset($_POST['register'])) {
    $username = trim($_POST['reg_username']);
    $email = trim($_POST['reg_email']);
    $password = $_POST['reg_password']; // store plain text

    // Check if username/email exists
    $check = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error_msg = "Username or Email already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
            $success_msg = "Registration successful! Please login.";
        } else {
            $error_msg = "Something went wrong. Try again!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login/Register - Konkan Travel</title>
    <style>
        body { font-family: Arial; background: linear-gradient(120deg,#2b6777,#52ab98); margin:0; height:100vh; }
        .navbar { background:#2b6777; color:white; padding:10px 20px; display:flex; justify-content:space-between; align-items:center; }
        .navbar a { color:white; text-decoration:none; margin-left:15px; }
        .container { background:#fff; width:400px; padding:30px; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.2); margin:50px auto; }
        h2 { text-align:center; margin-bottom:15px; color:#2b6777; }
        input { width:100%; padding:12px; margin:10px 0; border-radius:8px; border:1px solid #ccc; }
        input[type="submit"] { background:#2b6777; color:white; border:none; font-size:16px; cursor:pointer; transition:0.3s; }
        input[type="submit"]:hover { background:#1f4d5c; }
        .error { color:red; text-align:center; margin-bottom:10px; }
        .success { color:green; text-align:center; margin-bottom:10px; }
        .toggle-link { text-align:center; margin-top:15px; cursor:pointer; color:#2b6777; text-decoration:underline; }
    </style>
    <script>
        function showForm(type) {
            document.getElementById("loginForm").style.display = (type === "login") ? "block" : "none";
            document.getElementById("registerForm").style.display = (type === "register") ? "block" : "none";
        }
    </script>
</head>
<body>

<div class="navbar">
    <div>Konkan Travel</div>
    <div>
        <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']===true): ?>
            Hello, <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="auth.php">Login/Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?php 
        if ($error_msg) echo "<div class='error'>$error_msg</div>"; 
        if ($success_msg) echo "<div class='success'>$success_msg</div>"; 
    ?>
    <div id="loginForm" style="display:block;">
        <h2>Login</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username or Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="login" value="Login">
        </form>
        <div class="toggle-link" onclick="showForm('register')">Don't have an account? Register here</div>
    </div>

    <div id="registerForm" style="display:none;">
        <h2>Register</h2>
        <form method="post">
            <input type="text" name="reg_username" placeholder="Username" required>
            <input type="email" name="reg_email" placeholder="Email" required>
            <input type="password" name="reg_password" placeholder="Password" required>
            <input type="submit" name="register" value="Register">
        </form>
        <div class="toggle-link" onclick="showForm('login')">Already have an account? Login here</div>
    </div>
</div>

</body>
</html>

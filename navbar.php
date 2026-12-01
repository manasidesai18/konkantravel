<!-- navbar.php -->
<header>
    <h1>Konkan Travel Explorer</h1>
</header>

<nav>
    <a href="home.php">Home</a>
    <a href="destinations.php">Destinations</a>
    <a href="packages.php">Packages</a>
    <a href="about.php">About Us</a>
    <a href="contact.php">Contact</a>
    <a href="register.php"> Register</a>
    <a href="admin_login.php">Admin Login</a>
</nav>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #f9f9f9;
    }
    header {
        background: #2b6777;
        padding: 15px;
        color: white;
        text-align: center;
    }
    nav {
        background: #9af8ebff;
        padding: 10px;
        text-align: center;
    }
    nav a {
        color: white;
        margin: 0 12px;
        text-decoration: none;
        font-weight: bold;
        padding: 6px 10px;
        border-radius: 5px;
        transition: background 0.3s;
    }
    nav a:hover, nav a.active {
        background: #2b6777;
    }
</style>

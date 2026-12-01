<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Konkan Travel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #2c3e50;
        }
        h2 {
            text-align: center;
            font-size: 34px;
            font-weight: bold;
            margin: 30px 0 20px;
            color: #1e3d59;
        }
        .contact-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }
        .contact-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            max-width: 600px;
            width: 100%;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .contact-card p {
            font-size: 18px;
            margin: 12px 0;
            line-height: 1.6;
        }
        .highlight {
            color: #3498db;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>📞 Contact Us 📞</h2>

<div class="contact-container">
    <div class="contact-card">
        <p><span class="highlight">📍 Address:</span> Konkan Travel Explorer, Alibag, Maharashtra</p>
        <p><span class="highlight">📧 Email:</span> info@konkantravel.com</p>
        <p><span class="highlight">📞 Phone:</span> +91 98765 43210</p>
        <p><span class="highlight">🕒 Timings:</span> Mon - Sat (9 AM - 7 PM)</p>
    </div>
</div>

</body>
</html>

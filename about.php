<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Konkan Travel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;

            /* 🌴 Background Image */
            background: url('images\konkan-beaches-cover-image.jpg') no-repeat center center fixed;
            background-size: cover;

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
        .about-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 40px 20px;
        }
        .about-card {
            background: rgba(255, 255, 255, 0.9); /* semi-transparent box for readability */
            border-radius: 15px;
            padding: 30px;
            max-width: 800px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .about-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .about-card p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        .highlight {
            color: #3498db;
            font-weight: bold;
        }
        .team {
            margin-top: 25px;
        }
        .team h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #217dbb;
        }
        .team-members {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }
        .member {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 12px;
            width: 200px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .member img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
            object-fit: cover;
        }
        .member h4 {
            font-size: 18px;
            margin: 8px 0 5px;
            color: #2c3e50;
        }
        .member p {
            font-size: 14px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>🌴 About Konkan Travel 🌴</h2>

<div class="about-container">
    <div class="about-card">
        <p>
            Welcome to <span class="highlight">Konkan Travel Explorer</span>!  
            We are passionate about helping travelers discover the hidden gems of the 
            <span class="highlight">Konkan coast</span>. From serene beaches to historic forts 
            and cultural experiences, we aim to provide unforgettable memories.  
        </p>
        <p>
            Our team is dedicated to offering <span class="highlight">affordable, reliable, 
            and customized tour packages</span> that bring you closer to nature, heritage, 
            and authentic Konkan hospitality.
        </p>
    </div>
</div>

</body>
</html>

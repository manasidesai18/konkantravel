<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Packages - Konkan Travel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            margin: 30px 0;
            color: #2c3e50;
        }
        .packages {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            list-style: none;
            padding: 0;
        }
        .packages li {
            background: #ffffff;
            padding: 15px 25px;
            border-radius: 12px;
            width: 50%;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #34495e;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .packages li:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>✨ Tour Packages ✨</h2>
<ul class="packages">
    <li>3 Days Tarkarli Tour - ₹4000</li>
    <li>4 Days Alibag Tour - ₹5000</li>
    <li>2 Days Murud Beach Tour - ₹3999</li>
    <li>3 Days Ganpatipule Tour - ₹4999</li>
    <li>3 Days Aarey Beach Tour - ₹5000</li>
    <li>2 Days Harihareshwar Beach Tour - ₹3000</li>
    <li>4 Days Sindhudurg Fort Tour - ₹4999</li>
    <li>2 Days Shrivardhan Beach Tour - ₹3000</li>
    <li>3 Days Malvan Tour-₹4999</li>
    <li>4 Days Calangute Beach Tour - ₹5999</li>
    <li>2 Days Baga Beach Tour - ₹4999</li>
    <li>3 Days Devagad Tour - ₹2999</li>
    <li>3 Days Kunkeshwar Temple Tour - ₹3000</li>
    <li>2 Days Mangeshi Temple Tour - ₹4000</li>
    <li>4 Days Miramar Beach Tour - ₹5999</li>
    <li>2 Days Ratnagiri Tour - ₹3000</li>
    <li>4 Days Devgad Beach Tour - ₹4999</li>
    <li>2 Days Morjim Beach Tour - ₹4999</li>
    <li>3 Days Palolem Tour - 5999</li>
    <li>3 Days Tarkarli Tour - ₹3000</li>
    <li>2 Days Ratnagiri Fort Tour - ₹4000</li>
    <li>4 Days Kolaba Fort Tour - ₹3000</li>
    <li>2 Days Basillica Tour - ₹4000</li>
    <li>3 Days Diveaga Tour - ₹3900</li>
    <li>2 Days Anjuna Beach Tour - ₹4000</li>
    


</ul>

</body>
</html>

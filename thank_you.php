<?php
session_start();
require_once 'auth.php';
require_role('customer');
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Thank You 💖</title>
<style>
body {
    font-family:'Arial',sans-serif;
    background: linear-gradient(135deg,#ffe6f0,#fff0f5);
    padding:50px 20px;
    text-align:center;
}
.kawaii-card {
    background:#fff0f5;
    padding:50px 30px;
    border-radius:25px;
    max-width:600px;
    margin:0 auto;
    box-shadow:0 12px 30px rgba(255,92,138,0.2);
}
h1 {
    color:#ff5c8a;
    font-size:40px;
    margin-bottom:20px;
}
p {
    font-size:18px;
    color:#ff1e62;
    margin:12px 0;
    line-height:1.6;
}
.kawaii-btn {
    display:inline-block;
    padding:14px 26px;
    background:#ff5c8a;
    color:#fff;
    border:none;
    border-radius:20px;
    font-weight:bold;
    text-decoration:none;
    margin-top:25px;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 6px 18px rgba(255,92,138,0.4);
}
.kawaii-btn:hover {
    background:#ff1e62;
    transform:scale(1.1) rotate(-2deg);
    box-shadow:0 10px 25px rgba(255,92,138,0.6);
}
</style>
</head>
<body>

<div class="kawaii-card">
    <h1>Thank You! 💖</h1>
    <p>Dear valued customer,</p>
    <p>We sincerely appreciate you choosing <strong>APPLE'S KITCHEN</strong> for your delicious treats today! 🍓✨</p>
    <p>Your trust and support mean the world to us, and we are so grateful for your order. We promise to continue bringing you kawaii, tasty, and heartwarming drinks and snacks every single time you visit us.</p>
    <p>Thank you for being a part of our sweet little community. We hope your experience with us brightens your day and fills it with happiness, smiles, and a lot of yummy moments! 💖🥤🍰</p>
    <p>We can’t wait to see you again soon. Stay sweet and keep enjoying the magic of <strong>APPLE'S KITCHEN</strong>!</p>

    <a href="customer.php" class="kawaii-btn">Back to Shop 🍓</a>
</div>

</body>
</html>
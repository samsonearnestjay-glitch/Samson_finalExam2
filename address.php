<?php
session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Address - APPLE'S KITCHEN</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap');
body { font-family:'Comic Neue', cursive, sans-serif; margin:0; padding:0; background: linear-gradient(135deg,#ffe6f0,#fff0f5); color:#333; }
.nav { display:flex; justify-content:space-between; align-items:center; padding:16px 24px; background:#ffdee8; border-bottom-left-radius:24px; border-bottom-right-radius:24px; box-shadow:0 6px 12px rgba(255,92,138,0.15); position:relative; z-index:10; flex-wrap:wrap; }
.brand { font-weight:700; font-size:2rem; color:#ff5c8a; display:flex; align-items:center; gap:6px; }
.toggle-btn { font-size:2rem; cursor:pointer; color:#ff5c8a; display:none; padding:5px 10px; }
.top-actions { display:flex; gap:8px; flex-wrap:wrap; transition:0.3s; }
.top-actions a { padding:8px 16px; border-radius:16px; font-weight:600; background:#ffb3d1; color:white; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:0.3s; animation: nav-bounce 1s infinite alternate; }
.top-actions a:hover { background:#ff5c8a; transform:scale(1.1) translateY(-3px); }
@keyframes nav-bounce { 0%{transform:translateY(0);}100%{transform:translateY(-3px);} }
@media(max-width:768px){
  .toggle-btn { display:block; }
  .top-actions { display:none; flex-direction:column; width:100%; padding:10px 0; background:#ffe6f0; border-radius:20px; box-shadow:0 6px 12px rgba(255,92,138,0.15); animation:fadeDown 0.25s ease-out; }
  .top-actions.show { display:flex; }
}
@keyframes fadeDown { 0% { opacity:0; transform:translateY(-10px); } 100% { opacity:1; transform:translateY(0); } }
.container { max-width:900px; margin:30px auto; background:#fff0f5; border-radius:24px; padding:28px; box-shadow:0 12px 30px rgba(255,92,138,0.15); text-align:center; }
h1 { text-align:center; color:#ff5c8a; font-size:2.2rem; margin-bottom:20px; }
p { font-size:1.1rem; line-height:1.7rem; color:#444; margin:6px 0; }
</style>
</head>
<body>

<div class="nav">
  <div class="brand"> APPLE'S KITCHEN </div>
  <div class="toggle-btn" onclick="document.querySelector('.top-actions').classList.toggle('show')">☰</div>
   <div class="top-actions">
    <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
    <a href="about.php"><i class="fa-solid fa-circle-info"></i> About</a>
    <a href="customer.php"><i class="fa-solid fa-utensils"></i> Order</a>
    <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
    <a href="address.php"><i class="fa-solid fa-location-dot"></i> Address</a>
    <?php if(isset($_SESSION['user'])): ?>
      <a href="logout.php"><i class="fa-solid fa-door-open"></i> Log Out</a>
    <?php else: ?>
      <a href="login.php"><i class="fa-solid fa-key"></i> Log In</a>
    <?php endif; ?>
</div>
</div>

<div class="container">
  <h1>Our Address</h1>
  <p>Come visit us for your favorite milk tea! 🍹</p>
  <p>Store Address: <strong>Kasuga Magsaysay Davao del Sur, Philippines</strong></p>
  <p>Open Hours: <strong>Mon-Sun, 9:00 AM - 9:00 PM</strong></p>
  <p>Landmark: <strong>In front of Kasuga Magsaysay Elementary School</strong></p>
</div>

</body>
</html>
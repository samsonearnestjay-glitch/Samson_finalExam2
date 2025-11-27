<?php
session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>About - APPLE'S KITCHEN</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap');

body {
  font-family: 'Comic Neue', cursive;
  background: linear-gradient(135deg, #ffe6f0, #fff0f5);
  margin: 0;
  padding: 0;
  color: #333;
}

.nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 14px 24px;
  background: #ffdee8;
  border-bottom-left-radius: 24px;
  border-bottom-right-radius: 24px;
  box-shadow: 0 6px 12px rgba(255,92,138,0.15);
  flex-wrap: wrap;
}

.brand {
  font-weight: 700;
  font-size: 2rem;
  color: #ff5c8a;
  display: flex;
  align-items: center;
  gap: 8px;
}

.top-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.top-actions a, .top-actions span {
  text-decoration: none;
  border-radius: 30px;
  padding: 8px 18px;
  font-weight: 600;
  background: #ffb3d1;
  color: white;
  transition: 0.3s;
  box-shadow: 0 6px 12px rgba(255,92,138,0.15);
  display: flex;
  align-items: center;
  gap: 6px;
}

.top-actions a:hover {
  background: #ff5c8a;
  transform: scale(1.05);
}

.toggle-btn {
  display: none;
  font-size: 1.8rem;
  cursor: pointer;
  color: #ff5c8a;
  margin-left: auto;
}

.container {
  max-width: 900px;
  margin: 30px auto;
  background: #fff0f5;
  border-radius: 24px;
  padding: 28px;
  box-shadow: 0 12px 30px rgba(255,92,138,0.15);
  text-align: center;
}

.owner-photo {
  width: 180px;
  height: 180px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 20px;
  box-shadow: 0 8px 20px rgba(255,92,138,0.2);
}

h1 { color: #ff5c8a; font-size: 2.2rem; margin-bottom: 20px; }
h2 { color: #ff5c8a; margin-bottom: 10px; }
p { line-height: 1.7rem; color: #444; margin-bottom: 12px; }

@media(max-width: 768px) {
  .top-actions {
    display: none;
    flex-direction: column;
    width: 100%;
    margin-top: 10px;
  }
  .top-actions.show {
    display: flex;
  }
  .toggle-btn {
    display: block;
  }
}
</style>
</head>
<body>

<div class="nav">
  <div class="brand">
    <i class="fa-solid fa-strawberry"></i> APPLE'S KITCHEN <i class="fa-solid fa-peach"></i>
  </div>

  <div class="toggle-btn" onclick="document.querySelector('.top-actions').classList.toggle('show')">
    <i class="fa-solid fa-bars"></i>
  </div>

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
  <h1>About the Owner 🍵</h1>
  <img src="8f2f4928-a2d2-4825-bf27-d89435b61900.jfif" class="owner-photo">
  <h2>Apple Mar Tabay</h2>
  <p>Apple Mar Tabay is the passionate founder of APPLE'S KITCHEN...</p>
  <p>At APPLE'S KITCHEN, every cup is made with care...</p>
</div>

</body>
</html>
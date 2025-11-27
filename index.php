<?php 
session_start();
require_once 'db.php';

$stmt = $mysqli->prepare("SELECT id, name, flavor, price, image FROM products ORDER BY created_at DESC");
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);

/* --------------------------------------
   SEARCH BAR FILTER (added)
---------------------------------------*/
$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';

if (!empty($search)) {
    $products = array_filter($products, function($p) use ($search) {
        return strpos(strtolower($p['name']), $search) !== false ||
               strpos(strtolower($p['flavor']), $search) !== false ||
               strpos('drinks food desserts', $search) !== false;
    });
    $products = array_values($products); // re-index
}

/* --------------------------------------
   CATEGORY SORTING (your original code)
---------------------------------------*/
$drink_keywords = ['tea','milk','shake','smoothie','drink','soda','float','halo','coffee','juice','iced','fruity','coke'];
$dessert_keywords = ['ordinary','special','coke float'];
$drinks = [];
$foods = [];
$desserts = [];

foreach ($products as $p) {
    $name = strtolower($p['name']);
    $is_dessert = false;
    foreach ($dessert_keywords as $key) {
        if (strpos($name, strtolower($key)) !== false) {
            $is_dessert = true;
            break;
        }
    }
    if ($is_dessert) {
        $desserts[] = $p;
        continue;
    }
    $is_drink = false;
    foreach ($drink_keywords as $key) {
        if (strpos($name, $key) !== false) {
            $is_drink = true;
            break;
        }
    }
    if ($is_drink) $drinks[] = $p;
    else $foods[] = $p;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title> APPLE'S KITCHEN </title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap');
body { font-family:'Comic Neue', cursive, sans-serif; margin:0; padding:0; background: linear-gradient(135deg,#ffe6f0,#fff0f5); color:#333; }
.nav { display:flex; justify-content:space-between; align-items:center; padding:16px 24px; background:#ffdee8; border-bottom-left-radius:24px; border-bottom-right-radius:24px; box-shadow:0 6px 12px rgba(255,92,138,0.15); flex-wrap:wrap; position:relative; z-index:10; }
.brand { font-weight:700; font-size:2rem; color:#ff5c8a; }
.toggle-btn { font-size:2rem; cursor:pointer; color:#ff5c8a; display:none; padding:5px 10px; }
.top-actions { display:flex; gap:8px; flex-wrap:wrap; transition:0.3s; }
.top-actions a { padding:8px 16px; border-radius:16px; font-weight:600; background:#ffb3d1; color:white; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:0.3s; animation: nav-bounce 1s infinite alternate; }
.top-actions a:hover { background:#ff5c8a; transform:scale(1.1) translateY(-3px); }
@keyframes nav-bounce { 0%{transform:translateY(0);}100%{transform:translateY(-3px);} }
@media(max-width:768px){
  .toggle-btn { display:block; order:1; margin-left:auto; }
  .top-actions { display:none; flex-direction:column; width:100%; padding:10px 0; background:#ffe6f0; border-radius:20px; box-shadow:0 6px 12px rgba(255,92,138,0.15); animation:fadeDown 0.25s ease-out; }
  .top-actions.show { display:flex; }
}
@keyframes fadeDown { 0% { opacity:0; transform:translateY(-10px); } 100% { opacity:1; transform:translateY(0); } }
.container { max-width:1000px; margin:20px auto; background:#fff0f5; border-radius:24px; padding:28px; box-shadow:0 12px 30px rgba(255,92,138,0.15); text-align:center; }
.hero { display:flex; gap:24px; flex-wrap:wrap; align-items:center; justify-content:center; text-align:center; margin-bottom:30px; padding:40px; border-radius:24px; background: linear-gradient(135deg,#ffe6f0,#ffd6e8); }
.hero .text h1 { font-size:2.2rem; margin-bottom:12px; color:#ff5c8a; }
.btn { padding:10px 18px; border-radius:20px; background:#ffb3d1; color:white; font-weight:600; border:none; cursor:pointer; transition:0.3s; animation: button-bounce 1s infinite alternate; }
.btn:hover { background:#ff5c8a; transform:scale(1.1) translateY(-3px); }
@keyframes button-bounce { 0%{transform:translateY(0);}100%{transform:translateY(-3px);} }
.products { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; justify-content:center; }
.card { border-radius:20px; background:#ffe6f0; padding:16px; box-shadow:0 8px 20px rgba(255,92,138,0.15); text-align:center; transition:0.3s; }
.card:hover { transform:translateY(-6px) scale(1.02); box-shadow:0 12px 30px rgba(255,92,138,0.25); }
.card img { width:100%; height:150px; object-fit:cover; border-radius:16px; margin-bottom:10px; }
.card h3 { margin:6px 0; color:#ff5c8a; }
.card p { margin:4px 0; }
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
          <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
      <?php else: ?>
          <a href="login.php"><i class="fa-solid fa-key"></i> Log In</a>
      <?php endif; ?>
  </div>
</div>

<div class="container">
  <div class="hero">
    <div class="text">
      <h1>Order Now! 🥤</h1>
      <p>APPLE'S KITCHEN offers thoughtfully crafted beverages and meals designed to satisfy any craving. 🌸</p>
      <a href="customer.php" class="btn"><i class="fa-solid fa-utensils"></i> Go to Order</a>
    </div>
  </div>

  <!-- SEARCH BAR (added) -->
  <form method="GET" style="margin-bottom:20px; text-align:center;">
      <input type="text" name="search" placeholder="Search products or categories..."
             value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
             style="padding:10px 15px; width:70%; max-width:350px; border-radius:20px; border:2px solid #ffb3d1; font-size:1rem;">
      <button type="submit"
              style="padding:10px 16px; border-radius:20px; background:#ff5c8a; color:white; border:none; cursor:pointer; font-weight:600;">
          <i class="fa fa-search"></i> Search
      </button>
  </form>

  <?php if(count($drinks) > 0): ?>
    <h2>🍹 Drinks</h2>
    <div class="products">
      <?php foreach($drinks as $p): ?>
        <div class="card">
          <img src="<?= $p['image'] ? htmlspecialchars($p['image']) : 'https://via.placeholder.com/400x300?text=Drink' ?>">
          <h3><?=htmlspecialchars($p['name'])?></h3>
          <p><?=htmlspecialchars($p['flavor'])?></p>
          <p><strong>₱ <?=number_format($p['price'],2)?></strong></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if(count($desserts) > 0): ?>
    <h2>🍨 Desserts</h2>
    <div class="products">
      <?php foreach($desserts as $p): ?>
        <div class="card">
          <img src="<?= $p['image'] ? htmlspecialchars($p['image']) : 'https://via.placeholder.com/400x300?text=Dessert' ?>">
          <h3><?=htmlspecialchars($p['name'])?></h3>
          <p><?=htmlspecialchars($p['flavor'])?></p>
          <p><strong>₱ <?=number_format($p['price'],2)?></strong></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if(count($foods) > 0): ?>
    <h2>🍱 Foods</h2>
    <div class="products">
      <?php foreach($foods as $p): ?>
        <div class="card">
          <img src="<?= $p['image'] ? htmlspecialchars($p['image']) : 'https://via.placeholder.com/400x300?text=Food' ?>">
          <h3><?=htmlspecialchars($p['name'])?></h3>
          <p><?=htmlspecialchars($p['flavor'])?></p>
          <p><strong>₱ <?=number_format($p['price'],2)?></strong></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>

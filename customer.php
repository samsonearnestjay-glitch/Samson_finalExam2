<?php
session_start();
require_once 'db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer'){
    header('Location: login.php');
    exit;
}

$stmt = $mysqli->prepare("SELECT id, name, flavor, price, image FROM products ORDER BY created_at DESC");
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);

if(isset($_POST['product_id'], $_POST['qty'])){
    $pid = (int)$_POST['product_id'];
    $qty = max(1, (int)$_POST['qty']); 
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if(isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] += $qty;
    else $_SESSION['cart'][$pid] = $qty;
    header('Location: customer.php');
    exit;
}

$cart_count = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $qty){
        $cart_count += $qty;
    }
}

$drink_keywords = ['tea','milk','shake','smoothie','drink','soda','halo','coffee','juice','iced','fruity'];
$dessert_keywords = ['ordinary','special','coke float','dessert','cake','ice cream','pudding','pastry'];
$drinks = [];
$desserts = [];
$foods = [];

foreach($products as $p){
    $name = strtolower($p['name']);
    $is_drink = false;
    $is_dessert = false;

    foreach($dessert_keywords as $key){
        if(strpos($name, $key) !== false){
            $is_dessert = true;
            break;
        }
    }

    if(!$is_dessert){
        foreach($drink_keywords as $key){
            if(strpos($name, $key) !== false){
                $is_drink = true;
                break;
            }
        }
    }

    if($is_dessert) $desserts[] = $p;
    else if($is_drink) $drinks[] = $p;
    else $foods[] = $p;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title> Order Page - APPLE'S KITCHEN </title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap');
body { font-family:'Comic Neue', cursive, sans-serif; margin:0; padding:0; background: linear-gradient(135deg,#ffe6f0,#fff0f5); color:#333; }

.nav { display:flex; justify-content:space-between; align-items:center; padding:16px 24px; background:#ffdee8; border-bottom-left-radius:24px; border-bottom-right-radius:24px; box-shadow:0 6px 12px rgba(255,92,138,0.15); flex-wrap:wrap; }
.brand { font-weight:700; font-size:2rem; color:#ff5c8a; display:flex; align-items:center; gap:6px; }
.toggle-btn { font-size:2rem; cursor:pointer; color:#ff5c8a; display:none; }
.top-actions { display:flex; gap:8px; flex-wrap:wrap; transition:0.3s; }
.top-actions a { padding:8px 16px; border-radius:16px; font-weight:600; background:#ffb3d1; color:white; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:0.3s; animation: nav-bounce 1s infinite alternate; }
.top-actions a:hover { background:#ff5c8a; transform:scale(1.1) translateY(-3px); }
@keyframes nav-bounce { 0%{transform:translateY(0);}100%{transform:translateY(-3px);} }
@media(max-width:768px){
    .toggle-btn { display:block; order:1; margin-left:auto; }
    .top-actions { display:none; flex-direction:column; width:100%; margin-top:10px; }
    .top-actions.show { display:flex; }
}

.container{ max-width:1000px; margin:20px auto; background:#fff0f5; border-radius:24px; padding:28px; }
.header-line { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; }
.header-line h1 { font-size:1.8rem; color:#ff5c8a; margin:0; }
.header-line a { padding:8px 16px; border-radius:16px; font-weight:600; background:#ffb3d1; color:white; text-decoration:none; transition:0.3s; }
.header-line a:hover { background:#ff5c8a; }

.products{ display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:18px; margin-top:10px; }
.card{ border-radius:20px; background:#ffe6f0; padding:16px; text-align:center; box-shadow:0 8px 20px rgba(255,92,138,0.15); transition: transform 0.3s; }
.card:hover{ transform:translateY(-6px); box-shadow:0 12px 30px rgba(255,92,138,0.25);}
.card img{ width:100%; height:150px; object-fit:cover; border-radius:16px; margin-bottom:10px; transition: transform 0.3s;}
.card img:hover{ transform:scale(1.05);}
.card h3{ margin:6px 0; }
.card p{ margin:4px 0; }
.card button, .card input[type=number]{ margin-top:8px;}
.card button{ padding:8px 16px; border-radius:14px; border:none; background:#ffb3d1; color:#fff; font-weight:600; transition:0.3s;}
.card button:hover{ background:#ff5c8a; transform:scale(1.05);}
input[type=number]{ width:60px; padding:4px 6px; border-radius:12px; border:1px solid #ffb3c6;}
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
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
    </div>
</div>

<div class="container">
    <div class="header-line">
        <h1>Order Your Favorite Milk Tea & Foods 🥤</h1>
        <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart <?php if($cart_count>0): ?><span class="badge"><?= $cart_count ?></span><?php endif; ?></a>
    </div>

    <?php if(count($drinks) > 0): ?>
        <h2>🍹 Drinks</h2>
        <div class="products">
        <?php foreach($drinks as $p): ?>
            <div class="card">
                <img src="<?= $p['image'] ? htmlspecialchars($p['image']) : 'https://via.placeholder.com/400x300?text=Drink' ?>" alt="">
                <h3><?=htmlspecialchars($p['name'])?></h3>
                <p>Flavor: <?=htmlspecialchars($p['flavor'])?></p>
                <p><strong>₱ <?=number_format($p['price'],2)?></strong></p>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <label>Qty: <input type="number" name="qty" value="1" min="1"></label>
                    <button type="submit">Add & Buy 💖</button>
                </form>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if(count($desserts) > 0): ?>
        <h2>🍨 Desserts</h2>
        <div class="products">
        <?php foreach($desserts as $p): ?>
            <div class="card">
                <img src="<?= $p['image'] ? htmlspecialchars($p['image']) : 'https://via.placeholder.com/400x300?text=Dessert' ?>" alt="">
                <h3><?=htmlspecialchars($p['name'])?></h3>
                <p>Flavor: <?=htmlspecialchars($p['flavor'])?></p>
                <p><strong>₱ <?=number_format($p['price'],2)?></strong></p>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <label>Qty: <input type="number" name="qty" value="1" min="1"></label>
                    <button type="submit">Add & Buy 💖</button>
                </form>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if(count($foods) > 0): ?>
        <h2>🍱 Foods</h2>
        <div class="products">
        <?php foreach($foods as $p): ?>
            <div class="card">
                <img src="<?= $p['image'] ? htmlspecialchars($p['image']) : 'https://via.placeholder.com/400x300?text=Food' ?>" alt="">
                <h3><?=htmlspecialchars($p['name'])?></h3>
                <p>Flavor: <?=htmlspecialchars($p['flavor'])?></p>
                <p><strong>₱ <?=number_format($p['price'],2)?></strong></p>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <label>Qty: <input type="number" name="qty" value="1" min="1"></label>
                    <button type="submit">Add & Buy 💖</button>
                </form>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
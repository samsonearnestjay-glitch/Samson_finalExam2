<?php
session_start();
require_once 'auth.php';
require_role('customer');
require_once 'db.php';

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cart = $_SESSION['cart'];
$products = [];
$total = 0;

if($cart){
    $ids = implode(',', array_keys($cart));
    $res = $mysqli->query("SELECT id,name,flavor,price,image FROM products WHERE id IN ($ids)");
    while($row = $res->fetch_assoc()){
        $row['qty'] = $cart[$row['id']];
        $row['subtotal'] = $row['price'] * $row['qty'];
        $total += $row['subtotal'];
        $products[] = $row;
    }
}

if(isset($_POST['remove'])){
    $rid = intval($_POST['remove']);
    unset($_SESSION['cart'][$rid]);
    header("Location: cart.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Your Cart 🛒</title>
<style>
body {
    font-family:'Arial',sans-serif;
    background: linear-gradient(135deg,#ffe6f0,#fff0f5);
    padding:20px;
}
h1 {
    color:#ff5c8a;
    text-align:center;
    margin-bottom:25px;
    text-shadow:1px 1px 5px #fff0f5;
}
.cart-table {
    width:100%;
    border-collapse:collapse;
    margin-bottom:20px;
    background:#fff0f5;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 8px 15px rgba(255,92,138,0.1);
}
.cart-table th, .cart-table td {
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ffc0cb;
}
.cart-table th {
    background:#ffb6c1;
    color:#fff;
}
.cart-table img {
    border-radius:8px;
}
button, .kawaii-btn {
    padding:8px 16px;
    background:#ff5c8a;
    color:#fff;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(255,92,138,0.3);
}
button:hover, .kawaii-btn:hover {
    background:#ff1e62;
    transform:scale(1.05) rotate(-1deg);
    box-shadow:0 8px 20px rgba(255,92,138,0.5);
}
.kawaii-btn {
    display:inline-block;
    margin-bottom:20px;
}
.empty-msg {
    text-align:center;
    font-size:18px;
    color:#ff5c8a;
}
</style>
</head>
<body>

<h1>Your Cart 🛒</h1>

<a href="customer.php" class="kawaii-btn">← Continue Shopping 🍓</a>

<?php if($products): ?>
<form method="post">
<table class="cart-table">
<tr>
<th>Image</th><th>Name</th><th>Flavor</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th>
</tr>

<?php foreach($products as $p): ?>
<tr>
<td><img src="<?= $p['image'] ?: 'https://via.placeholder.com/80x60' ?>" width="80"></td>
<td><?= htmlspecialchars($p['name']) ?></td>
<td><?= htmlspecialchars($p['flavor']) ?></td>
<td>₱ <?= number_format($p['price'], 2) ?></td>
<td><?= $p['qty'] ?></td>
<td>₱ <?= number_format($p['subtotal'], 2) ?></td>
<td>
<button type="submit" name="remove" value="<?= $p['id'] ?>">Remove ❌</button>
</td>
</tr>
<?php endforeach; ?>

<tr>
<td colspan="5" style="text-align:right"><strong>Total:</strong></td>
<td colspan="2"><strong>₱ <?= number_format($total, 2) ?></strong></td>
</tr>
</table>
</form>

<a href="checkout.php" class="kawaii-btn" style="font-size:18px;">Checkout 🛍️</a>

<?php else: ?>
<p class="empty-msg">Your cart is empty! 💖 <a href="customer.php" class="kawaii-btn">Go shop 🍓</a></p>
<?php endif; ?>

</body>
</html>
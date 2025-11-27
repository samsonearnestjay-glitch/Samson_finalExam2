<?php
require_once 'auth.php';
require_role('customer');
require_once 'db.php';

$uid = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $qty = max(1, intval($_POST['qty'] ?? 1));

    $stmt = $mysqli->prepare("SELECT id, name, price FROM products WHERE id=?");
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();
    if (!$prod) {
        die('Product not found');
    }
    $total = $prod['price'] * $qty;
    $items = json_encode([['product_id'=>(int)$prod['id'],'name'=>$prod['name'],'qty'=>$qty,'price'=>$prod['price']]]);

    $stmt = $mysqli->prepare("INSERT INTO orders (customer_id, total, items) VALUES (?, ?, ?)");
    $stmt->bind_param('ids', $uid, $total, $items);
    $stmt->execute();

    header('Location: index.php?ordered=1'); exit;
}
header('Location: index.php');
exit;
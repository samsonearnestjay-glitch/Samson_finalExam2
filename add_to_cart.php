<?php
session_start();
require_once 'auth.php';
require_role('customer');

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $pid = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['qty']));

    if(isset($_SESSION['cart'][$pid])){
        $_SESSION['cart'][$pid] += $qty;
    } else {
        $_SESSION['cart'][$pid] = $qty;
    }

    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'cart_count' => array_sum($_SESSION['cart'])
    ]);
    exit;
}

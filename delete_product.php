<?php
require_once 'auth.php';
require_role('admin');
require_once 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $mysqli->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: admin.php');
exit;
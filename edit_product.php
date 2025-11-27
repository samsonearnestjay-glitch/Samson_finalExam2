<?php
require_once 'auth.php';
require_role('admin');
require_once 'db.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: admin.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $flavor = trim($_POST['flavor']);
    $price = floatval($_POST['price']);
    $image_path = null;

    if (!empty($_FILES['image']['tmp_name'])) {
        $uploaddir = __DIR__ . '/uploads/';
        if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
        $fname = uniqid() . '_' . basename($_FILES['image']['name']);
        $target = $uploaddir . $fname;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_path = 'uploads/' . $fname;
        }
    }

    if ($image_path) {
        $stmt = $mysqli->prepare("UPDATE products SET name=?, flavor=?, price=?, image=? WHERE id=?");
        $stmt->bind_param('ssdsi', $name, $flavor, $price, $image_path, $id);
    } else {
        $stmt = $mysqli->prepare("UPDATE products SET name=?, flavor=?, price=? WHERE id=?");
        $stmt->bind_param('ssdi', $name, $flavor, $price, $id);
    }
    $stmt->execute();
    header('Location: admin.php'); exit;
}

$stmt = $mysqli->prepare("SELECT id, name, flavor, price, image FROM products WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header('Location: admin.php'); exit; }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Product - APPLE'S KITCHEN</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    font-family: 'Arial', sans-serif;
    background: #ffeef8;
    padding: 20px;
}
h2 {
    color: #ff5c8a;
}
form {
    background: #fff0f7;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    max-width: 500px;
}
form label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
    color: #ff5c8a;
}
form input {
    padding: 8px;
    border-radius: 8px;
    border: 1px solid #ffb6c1;
    width: 100%;
    box-sizing: border-box;
}
.kawaii-btn {
    display: inline-block;
    padding: 10px 16px;
    margin: 6px 2px;
    border-radius: 14px;
    background: linear-gradient(135deg, #ffb6c1, #ff5c8a);
    color: #fff;
    font-weight: bold;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.kawaii-btn:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 6px 10px rgba(0,0,0,0.15);
}
.kawaii-btn::after {
    content: "✨";
    position: absolute;
    opacity: 0;
    right: -20px;
    top: 50%;
    transform: translateY(-50%) scale(0);
    transition: all 0.3s ease;
}
.kawaii-btn:hover::after {
    opacity: 1;
    transform: translateY(-50%) scale(1);
}

.heart {
    position: absolute;
    font-size: 16px;
    color: #ff69b4;
    animation: floatHeart 3s infinite;
}
@keyframes floatHeart {
    0% { transform: translateY(0) rotate(0deg); opacity:1; }
    50% { transform: translateY(-20px) rotate(15deg); opacity:0.7; }
    100% { transform: translateY(-40px) rotate(-10deg); opacity:0; }
}
</style>
</head>
<body>

<h2>Edit Product #<?= (int)$p['id'] ?> 🌸</h2>

<form method="post" enctype="multipart/form-data">
    <label>Name<br><input name="name" value="<?=htmlspecialchars($p['name'])?>" required></label>
    <label>Flavor<br><input name="flavor" value="<?=htmlspecialchars($p['flavor'])?>" required></label>
    <label>Price (₱)<br><input name="price" type="number" step="0.01" value="<?=htmlspecialchars($p['price'])?>" required></label>
    <label>Change Image<br><input name="image" type="file" accept="image/*"></label><br>
    <button type="submit" class="kawaii-btn">💖 Save Changes</button>
</form>

<a href="admin.php" class="kawaii-btn" style="margin-top:12px; display:inline-block;">🏠 Back</a>

<script>
document.querySelectorAll('.kawaii-btn').forEach(btn=>{
    const heart = document.createElement('span');
    heart.textContent = '💖';
    heart.style.position = 'absolute';
    heart.style.left = '5px';
    heart.style.top = '50%';
    heart.style.transform = 'translateY(-50%) scale(0)';
    heart.style.opacity = '0';
    heart.style.transition = 'all 0.3s ease';
    btn.style.position = 'relative';
    btn.appendChild(heart);
    btn.addEventListener('mouseenter', ()=>{
        heart.style.opacity = '1';
        heart.style.transform = 'translateY(-50%) scale(1)';
    });
    btn.addEventListener('mouseleave', ()=>{
        heart.style.opacity = '0';
        heart.style.transform = 'translateY(-50%) scale(0)';
    });
});
</script>

</body>
</html>

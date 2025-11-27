<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'customer';

    if ($username === '' || $password === '') {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $error = "Username already exists!";
        } else {
            $stmt = $mysqli->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
            $stmt->bind_param('sss', $username, $password, $role);
            $stmt->execute();
            $stmt->close();
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Create Account 🌸</title>
<style>
body { font-family:'Arial',sans-serif; background: linear-gradient(135deg,#ffe6f0,#fff0f5); display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
.card { background:#fff0f5; padding:30px; border-radius:20px; box-shadow:0 8px 20px rgba(255,92,138,0.2); width:100%; max-width:400px; text-align:center; }
input, select { width:100%; padding:10px; margin-bottom:12px; border-radius:10px; border:1px solid #ffb6c1; }
button { width:100%; padding:10px; border:none; background:#ff5c8a; color:#fff; border-radius:10px; font-weight:bold; cursor:pointer; transition:0.3s; }
button:hover { background:#ff1e62; transform:scale(1.03); }
.error { color:#ff1e62; font-weight:bold; margin-bottom:12px; }
.back-link { display:inline-block; width:100%; padding:10px; margin-top:12px; border:none; background:#ff5c8a; color:#fff; border-radius:10px; font-weight:bold; cursor:pointer; transition:0.3s; text-decoration:none; }
.back-link:hover { background:#ff1e62; transform:scale(1.03); }
</style>
</head>
<body>
<div class="card">
    <h2>Create Account 🌸</h2>
    <?php if(!empty($error)): ?>
        <div class="error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Create Account 💖</button>
    </form>
    <a href="login.php" class="back-link">Back to Login</a>
</div>
</body>
</html>
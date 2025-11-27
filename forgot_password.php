<?php
session_start();
require_once 'db.php';

$passwordToShow = '';
$error = '';
$usernameEntered = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameEntered = trim($_POST['username'] ?? '');

    if ($usernameEntered === '') {
        $error = "Please enter your username.";
    } else {
        $stmt = $mysqli->prepare("SELECT password FROM users WHERE username=?");
        $stmt->bind_param('s', $usernameEntered);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();

        if ($user) {
            $passwordToShow = $user['password'];
        } else {
            $error = "Username not found.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Forgot Password 🌸</title>
<style>
body { 
    font-family:'Arial',sans-serif; 
    background: linear-gradient(135deg,#ffe6f0,#fff0f5); 
    display:flex; justify-content:center; align-items:center; 
    min-height:100vh; margin:0; 
}
.card { 
    background:#fff0f5; 
    padding:30px; border-radius:20px; 
    box-shadow:0 8px 20px rgba(255,92,138,0.2); 
    width:100%; max-width:400px; text-align:center; 
}
h2 { color:#ff5c8a; margin-bottom:20px; }

input { 
    width:100%; padding:10px; margin-bottom:12px; 
    border-radius:10px; border:1px solid #ffb6c1; 
    font-size:1rem; 
}
button { 
    width:100%; padding:10px; border:none; 
    background:#ff5c8a; color:#fff; border-radius:10px; 
    font-weight:bold; cursor:pointer; transition:0.3s; 
}
button:hover { 
    background:#ff1e62; transform:scale(1.05); 
}
.error { color:#ff1e62; font-weight:bold; margin-bottom:12px; }

.show-password { 
    background:#ffb6c1; color:#fff; padding:20px; 
    border-radius:12px; font-weight:bold; font-size:1.1rem;
    display:block; margin:20px auto;
}
a.back { 
    display:inline-block; margin-top:16px; 
    text-decoration:none; color:#ff5c8a; font-weight:bold; 
    transition:0.3s; padding:10px 20px; border-radius:12px; background:#ffe6f0;
}
a.back:hover { 
    background:#ff9dc4; color:#fff; transform:scale(1.05); 
}
</style>
</head>
<body>
<div class="card">
    <h2>Forgot Password 🌸</h2>

    <?php if($passwordToShow): ?>
        <div class="show-password">Your password is: <strong><?=htmlspecialchars($passwordToShow)?></strong></div>
        <a href="login.php" class="back">← Back to Login</a>
    <?php else: ?>
        <?php if(!empty($error)): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Enter your username" required>
            <button type="submit">Show Password 💖</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
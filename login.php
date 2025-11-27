<?php
session_start();
require_once 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = strtolower(trim($_POST['role'] ?? 'customer'));

    if ($username === '' || $password === '') {
        $error = "Enter username and password.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, username, password, role FROM users WHERE username = ? AND role = ?");
        $stmt->bind_param('ss', $username, $role);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();

        if ($user) {
            if ($password === $user['password']) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ];

                if ($role === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Account not found OR wrong role.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - APPLE'S KITCHEN 🌸</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
@import url('https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap');

body {
  font-family: 'Comic Neue', cursive, sans-serif;
  margin:0; padding:0;
  display:flex; justify-content:center; align-items:center;
  min-height:100vh;
  background: linear-gradient(135deg,#ffe6f0,#fff0f5);
}

.login-card {
  background: #fff0f5;
  padding: 36px 32px;
  border-radius: 24px;
  box-shadow: 0 12px 30px rgba(255,92,138,0.2);
  width:100%;
  max-width:400px;
  text-align:center;
  border: 2px dashed #ffb3c6;
}

.login-card h2 {
  color:#ff5c8a;
  margin-bottom:20px;
  font-size:2rem;
}

label { display:block; text-align:left; color:#ff5c8a; font-weight:600; margin-top:12px; }
input, select {
  width:100%;
  padding:10px;
  border-radius:16px;
  border:1px solid #ffb6c1;
  margin-bottom:14px;
  box-sizing:border-box;
  font-size:1rem;
}

button {
  width:100%;
  padding:12px;
  border:none;
  background:#ff9dc4;
  color:white;
  font-size:1.1rem;
  border-radius:16px;
  cursor:pointer;
  font-weight:bold;
  transition:0.3s;
}
button:hover { background:#ff5c8a; transform:scale(1.05); }

.error {
  color:#ff1e62;
  margin:12px 0;
  font-weight:bold;
  font-size:0.95rem;
}

.create-container {
  text-align:center;
  margin-top:16px;
}
.create-container a {
  display:inline-block;
  padding:10px 20px;
  background:#ffb3d1;
  color:white;
  font-weight:600;
  border-radius:20px;
  text-decoration:none;
  transition:0.3s;
}
.create-container a:hover { background:#ff5c8a; transform:scale(1.05); }

.forgot-password {
  text-align:center;
  margin:12px 0;
}
.forgot-password a {
  color:#ff5c8a;
  font-weight:600;
  text-decoration:underline;
  transition:0.3s;
}
.forgot-password a:hover { color:#ff1e62; }

.password-container { position:relative; width:100%; }
.password-container input { padding-right:40px; }
.password-container .toggle-eye {
  position:absolute;
  right:12px;
  top:50%;
  transform:translateY(-50%);
  cursor:pointer;
  font-size:1.2rem;
  color:#ff5c8a;
  transition:0.3s;
}
.toggle-eye:hover { transform:translateY(-50%) scale(1.2); }

</style>
</head>
<body>
<div class="login-card">
    <h2>🌸 Login 🌸</h2>
    <?php if(!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Username</label>
        <input name="username" required>

        <label>Password</label>
        <div class="password-container">
            <input type="password" name="password" id="password" required>
            <span class="toggle-eye" id="togglePassword">🙈</span>
        </div>

        <label>Role</label>
        <select name="role">
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Login 🌟</button>
    </form>

    <div class="forgot-password">
        <a href="forgot_password.php">Forgot Password? 🐾</a>
    </div>

    <div class="create-container">
        <a href="create_account.php">Create Account 💖</a> 
    </div>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const passwordField = document.getElementById('password');

togglePassword.addEventListener('click', () => {
    if(passwordField.type === 'password'){
        passwordField.type = 'text';
        togglePassword.textContent = '🐵'; // eye open
    } else {
        passwordField.type = 'password';
        togglePassword.textContent = '🙈'; // eye closed
    }
});
</script>
</body>
</html>
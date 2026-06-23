<?php
require_once 'auth.php';
require_once 'config.php';


if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['uname'] ?? '');
    $password = $_POST['psw'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        // prepared statement instead of string concatenation
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password_hash'])) {
            // correct login
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            header('Location: index.php');
            exit;
        } else {
            
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {font-family: Arial, Helvetica, sans-serif; background-color:#f4f4f4;}

.login-box {
  max-width: 350px;
  margin: 80px auto;
  background: #fff;
  padding: 24px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

input[type=text], input[type=password] {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

button {
  background-color: #04AA6D;
  color: white;
  padding: 12px;
  border: none;
  cursor: pointer;
  width: 100%;
  margin-top: 8px;
}

button:hover { opacity: 0.8; }

.error-box {
  background-color: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
  padding: 10px;
  border-radius: 4px;
  margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="login-box">
  <h2>Login</h2>

  <?php if ($error): ?>
    <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="post" action="login.php">
    <label for="uname"><b>Username</b></label>
    <input type="text" name="uname" placeholder="Enter Username" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" name="psw" placeholder="Enter Password" required>

    <button type="submit">Login</button>
  </form>

  <p style="text-align:center;">No account? <a href="register.php">Register here</a></p>
</div>

</body>
</html>
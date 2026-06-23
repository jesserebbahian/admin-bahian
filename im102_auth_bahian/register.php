<?php
require_once 'config.php'; 

$errors = [];
$old = ['uname' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['uname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['psw'] ?? '';
    $confirm  = $_POST['psw_confirm'] ?? '';

  
    $old['uname'] = htmlspecialchars($username);
    $old['email'] = htmlspecialchars($email);


    if ($username === '') {
        $errors[] = "Username is required.";
    }
    if ($email === '') {
        $errors[] = "Email is required.";
    }
    if ($password === '') {
        $errors[] = "Password is required.";
    }
    if ($confirm === '') {
        $errors[] = "Please confirm your password.";
    }

  
    if ($username !== '' && (strlen($username) < 5 || strlen($username) > 40)) {
        $errors[] = "Username must be between 5 and 40 characters.";
    }   

 
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

   
    if ($password !== '' && strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }


    if ($password !== '' && $confirm !== '' && $password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

  
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "That username or email is already registered.";
        }
        $stmt->close();
    }

   
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'staff')");
        $stmt->bind_param("sss", $username, $email, $hashed);

        if ($stmt->execute()) {
            $success = "Account created successfully! You can now log in.";
            $old = ['uname' => '', 'email' => '']; 
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <style>
        *{
            margin: 0;
            padding: 0;
            background-color: #ffff;

        }
body {font-family: Arial, Helvetica, sans-serif;}

input[type=text], input[type=password] {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

button {
  background-color: #04AA6D;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
}

button:hover { opacity: 0.8; }

.cancelbtn {
  width: auto;
  padding: 10px 18px;
  background-color: #f44336;
}

.imgcontainer {
  text-align: center;
  margin: 24px 0 12px 0;
  position: relative;
}


.container { padding: 16px; }

span.psw { float: right; padding-top: 16px; }

.modal {
  display: block; /* visible by default on this page */
  position: fixed;
  z-index: 1;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.4);
  padding-top: 60px;
}

.modal-content {
  background-color: #fefefe;
  margin: 5% auto 15% auto;
  border: 1px solid #888;
  width: 80%;
  max-width: 420px;
}

.close {
  position: absolute;
  right: 25px;
  top: 0;
  color: #000;
  font-size: 35px;
  font-weight: bold;
}

.close:hover, .close:focus { color: red; cursor: pointer; }



.error-box {
  background-color: #f8d7da;
  color: #721c24;
  border: 1px solid #721c24;
  padding: 12px;
  margin: 12px 16px 0 16px;
  border-radius: 4px;
}

.error-box ul { margin: 0; padding-left: 20px; }

.success-box {
  background-color: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
  padding: 12px;
  margin: 12px 16px 0 16px;
  border-radius: 4px;
}
</style>


<div id="id01" class="modal">

 
 

  <form class="modal-content animate" action="register.php" method="post">


    <div class="container">
         <?php if (!empty($success)): ?>
    <div class="success-box" style="margin: 16px auto; max-width: 420px;">
      <?php echo htmlspecialchars($success); ?>
    </div>
    <a href="login.php" style="display:block; text-align:center; background-color:#04AA6D; color:white; padding:12px; margin:12px 16px 0 16px; border-radius:4px; text-decoration:none;">Go to Login</a>
  <?php endif; ?>
         <?php if (!empty($errors)): ?>
    <div class="error-box" style="margin: 16px auto; max-width: 420px;">
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
      <label for="uname"><b>Username</b></label>
      <input type="text" placeholder="Enter Username" name="uname" value="<?php echo $old['uname']; ?>" required>

      <label for="email"><b>Email</b></label>
      <input type="text" placeholder="Enter email" name="email" value="<?php echo $old['email']; ?>" required>

      <label for="psw"><b>Password</b></label>
      <input type="password" placeholder="Enter Password" name="psw" required>

      <label for="psw_confirm"><b>Confirm Password</b></label>
      <input type="password" placeholder="Confirm Password" name="psw_confirm" required>

      <button type="submit">Register</button>
    </div>


  </form>
</div>

</body>
</html>
<?php
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
*{
    margin: 0;
    padding: 0;
    background-color: #fff;
}
body {
  font-family: Arial, Helvetica, sans-serif;
  background-color: #fff;
  margin: 0;
  padding: 0;
}

.page-box {
  max-width: 500px;
  margin: 80px auto;
  background: #ffffff;
  padding: 24px;
  border: 1px solid #ccc;
  border-radius: 4px;
  text-align: center;
}

a.logout-link {
  display: inline-block;
  margin-top: 16px;
  background-color: #f44336;
  color: white;
  padding: 10px 18px;
  text-decoration: none;
  border-radius: 4px;
}

a.logout-link:hover { opacity: 0.8; }
</style>
</head>
<body>

<div class="page-box">
  <h2>Welcome, <?php echo htmlspecialchars(getUsername()); ?>!</h2>
  <p>You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></p>

  <?php if (isAdmin()): ?>
    <p>You have admin access. <a href="report.php">View Report</a></p>
  <?php endif; ?>

  <a href="logout.php" class="logout-link">Logout</a>
</div>

</body>
</html>
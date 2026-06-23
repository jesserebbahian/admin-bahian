<?php
require_once 'auth.php';
requireLogin();-
requireAdmin();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
  background-color: #f4f4f4;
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

a.back-link {
  display: inline-block;
  margin-top: 16px;
  text-decoration: none;
  color: #04AA6D;
}
</style>
</head>
<body>

<div class="page-box">
  <h2>Admin Report</h2>
  <p>This page is only visible to admins.</p>
  <p>Logged in as: <strong><?php echo htmlspecialchars(getUsername()); ?></strong></p>

  <a href="index.php" class="back-link">&larr; Back to home</a>
</div>

</body>
</html>
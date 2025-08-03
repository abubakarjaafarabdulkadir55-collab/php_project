<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Manifest System</title>
  <link rel="stylesheet" href="style1.css">
</head>
<body>
  <h2>Admin Login</h2>
  <form method="POST" action="login.php">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
  </form>
</body>
</html>

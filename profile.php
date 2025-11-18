<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Profile</title>
</head>
<body>
  <h2>User Profile</h2>
  <p>Username: <?php echo $_SESSION['username']; ?></p>
  <p>Email: <?php echo $_SESSION['email']; ?></p>
  <a href="homepage.php">Back to Home</a>
</body>
</html>

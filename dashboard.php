<?php
session_start();
if (!isset($_SESSION['email'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
    <p>You are logged in as a student developer.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
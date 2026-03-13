<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
} //
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: white;">
    <div class="box">
        <h1>Welcome, <span><?php echo $_SESSION['name']; ?></span></h1>
        <p>This is the User Page</p>
        <button onclick="location.href='logout.php'">Logout</button>
    </div>
</body>
</html>
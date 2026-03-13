<?php
session_start();
require_once 'config.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $_SESSION['errors']['register'] = "Email already exists!";
        $_SESSION['active_form'] = 'register';
    } else {
        $ins = $con->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $ins->execute([$name, $email, $pass, $role]);
    }
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        header("Location: dashboard.php");
        exit();
    }
    $_SESSION['errors']['login'] = "Invalid credentials!";
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}
?>
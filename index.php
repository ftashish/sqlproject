<?php
session_start(); //
$errors = $_SESSION['errors'] ?? ['', '']; //
$active_form = $_SESSION['active_form'] ?? 'login'; //
session_unset(); //

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : "";
} //

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
} //
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login & Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-box <?php echo isActiveForm('login', $active_form); ?>" id="login-form">
            <form action="login_register.php" method="POST">
                <h2>Login</h2>
                <?php echo showError($errors['login'] ?? ''); ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

        <div class="form-box <?php echo isActiveForm('register', $active_form); ?>" id="register-form">
            <form action="login_register.php" method="POST">
                <h2>Register</h2>
                <?php echo showError($errors['register'] ?? ''); ?>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
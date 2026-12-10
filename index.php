<?php
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: marketplace.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = "Enter a valid email and password.";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, password FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: marketplace.php");
            exit;
        }

        $error = "Incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VandalSwap - Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>VandalSwap</h1>
    <p>Student Secondhand Marketplace</p>
</header>

<div class="container">

    <h2>Login</h2>

    <?php if (isset($_GET['registered'])): ?>
        <p>Account created! Please log in.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="message"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="button" class="toggle-password"
                onclick="togglePassword('password', this)">
            Show Password
        </button>

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</div>

<script src="script.js"></script>

</body>
</html>
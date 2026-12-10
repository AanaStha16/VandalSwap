<?php
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 2) {
        $error = "Please enter your name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = "That email is already registered.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sss", $name, $email, $hash);
            $stmt->execute();

            header("Location: index.php?registered=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VandalSwap - Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>VandalSwap</h1>
        <p>Student Secondhand Marketplace</p>
    </header>

    <div class="container">

        <h2>Create an Account</h2>

        <?php if ($error): ?>
            <p class="message"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="POST">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                value="<?= e($name ?? '') ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                value="<?= e($email ?? '') ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password"
                name="password" minlength="8" required>

            <button type="button" class="toggle-password"
                    onclick="togglePassword('password', this)">
                Show Password
            </button>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password"
                name="confirm_password" required>

            <button type="button" class="toggle-password"
                    onclick="togglePassword('confirm_password', this)">
                Show Password
            </button>

            <button type="submit">Register</button>

        </form>

        <p>
            Already have an account?
            <a href="index.php">Login here</a>
        </p>

    </div>

    <script src="script.js"></script>

</body>
</html>
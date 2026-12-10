<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare(
    'SELECT name, email, password FROM users WHERE id = ?'
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header('Location: logout.php');
    exit;
}

$name = $user['name'];
$email = $user['email'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $current = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = 'Invalid form submission. Reload the page.';
    } elseif (
        strlen($name) < 2 ||
        strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {
        $error = 'Enter a valid name and email address.';
    } elseif (!password_verify($current, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif ($newPassword !== '' && strlen($newPassword) < 8) {
        $error = 'New password must have at least 8 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'New passwords do not match.';
    } else {
        $check = $conn->prepare(
            'SELECT id FROM users WHERE email = ? AND id <> ?'
        );
        $check->bind_param('si', $email, $userId);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = 'Email is already registered.';
        } else {
            if ($newPassword !== '') {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);

                $update = $conn->prepare(
                    'UPDATE users
                     SET name = ?, email = ?, password = ?
                     WHERE id = ?'
                );
                $update->bind_param(
                    'sssi', $name, $email, $hash, $userId
                );
            } else {
                $update = $conn->prepare(
                    'UPDATE users
                     SET name = ?, email = ?
                     WHERE id = ?'
                );
                $update->bind_param(
                    'ssi', $name, $email, $userId
                );
            }

            $update->execute();
            $_SESSION['user_name'] = $name;
            session_regenerate_id(true);

            header('Location: profile.php?updated=1');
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
    <title>VandalSwap - My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>VandalSwap</h1>
    <nav>
        <a href="marketplace.php">Marketplace</a>
        <a href="requests.php">Requests</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h2>My Profile</h2>

    <?php if (isset($_GET['updated'])): ?>
        <p class="success">Profile updated successfully.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="message"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf"
               value="<?= e($_SESSION['csrf']) ?>">

        <label for="name">Full Name</label>
        <input type="text" name="name" id="name"
               value="<?= e($name) ?>"
               required maxlength="100">

        <label for="email">Email</label>
        <input type="email" name="email" id="email"
               value="<?= e($email) ?>"
               required maxlength="150">

        <label for="current_password">
            Current Password (required to save)
        </label>
        <input type="password" name="current_password"
               id="current_password" required>

        <button type="button" class="toggle-password"
                onclick="togglePassword('current_password', this)">
            Show Password
        </button>

        <label for="new_password">New Password (optional)</label>
        <input type="password" name="new_password"
               id="new_password" minlength="8">

        <button type="button" class="toggle-password"
                onclick="togglePassword('new_password', this)">
            Show Password
        </button>

        <label for="confirm_password">Confirm New Password</label>
        <input type="password" name="confirm_password"
               id="confirm_password">

        <button type="button" class="toggle-password"
                onclick="togglePassword('confirm_password', this)">
            Show Password
        </button>

        <button type="submit">Save Changes</button>
    </form>

    <p>
        Leave the new-password fields blank
        to keep your current password.
    </p>
</main>

<footer>VandalSwap | Student Secondhand Marketplace</footer>

<script src="script.js"></script>
</body>
</html>

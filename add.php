<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$error = '';

$categories = ['Books', 'Electronics', 'Furniture', 'Other'];
$conditions = ['Like New', 'Good', 'Fair'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? '';
    $condition = $_POST['item_condition'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $imagePath = null;

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = 'Invalid form submission.';
    } elseif (
        $name === '' ||
        strlen($name) > 150 ||
        !in_array($category, $categories, true) ||
        !in_array($condition, $conditions, true) ||
        !is_numeric($price) ||
        (float) $price <= 0 ||
        (float) $price > 9999999 ||
        strlen($description) > 2000
    ) {
        $error = 'Check the product name, price, category and condition.';
    }

    $photo = $_FILES['photo'] ?? null;
    $uploadError = $photo['error'] ?? UPLOAD_ERR_NO_FILE;

    if (!$error && $uploadError !== UPLOAD_ERR_NO_FILE) {
        if (
            $uploadError !== UPLOAD_ERR_OK ||
            !is_uploaded_file($photo['tmp_name']) ||
            $photo['size'] > 2 * 1024 * 1024
        ) {
            $error = 'Image upload failed or exceeds 2 MB.';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))
                ->file($photo['tmp_name']);

            $types = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                !isset($types[$mime]) ||
                @getimagesize($photo['tmp_name']) === false
            ) {
                $error = 'Upload a valid JPG, PNG or WebP image.';
            } else {
                $directory = __DIR__ . '/uploads';

                if (
                    !is_dir($directory) &&
                    !mkdir($directory, 0755, true)
                ) {
                    $error = 'Could not create the uploads folder.';
                } else {
                    $filename = bin2hex(random_bytes(16))
                        . '.' . $types[$mime];

                    $imagePath = 'uploads/' . $filename;

                    if (!move_uploaded_file(
                        $photo['tmp_name'],
                        $directory . '/' . $filename
                    )) {
                        $error = 'Could not save the image.';
                        $imagePath = null;
                    }
                }
            }
        }
    }

    if (!$error) {
        try {
            $userId = (int) $_SESSION['user_id'];
            $amount = (float) $price;

            $stmt = $conn->prepare(
                'INSERT INTO products
                 (user_id, product_name, category, price,
                  item_condition, description, image_path)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            $stmt->bind_param(
                'issdsss',
                $userId, $name, $category, $amount,
                $condition, $description, $imagePath
            );

            $stmt->execute();

            header('Location: marketplace.php');
            exit;
        } catch (Throwable $exception) {
            if ($imagePath) {
                @unlink(__DIR__ . '/' . $imagePath);
            }
            error_log($exception->getMessage());
            $error = 'Could not post the item. Check the database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VandalSwap - Sell an Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>VandalSwap</h1>
    <nav>
        <a href="marketplace.php">Marketplace</a>
        <a href="requests.php">Requests</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h2>Sell an Item</h2>

    <?php if ($error): ?>
        <p class="message"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf"
               value="<?= e($_SESSION['csrf']) ?>">

        <label for="product_name">Product Name</label>
        <input type="text" id="product_name"
               name="product_name" maxlength="150"
               value="<?= e($_POST['product_name'] ?? '') ?>"
               required>

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <?php foreach ($categories as $value): ?>
                <option value="<?= e($value) ?>"
                    <?= ($_POST['category'] ?? '') === $value
                        ? 'selected' : '' ?>>
                    <?= e($value) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="price">Price ($)</label>
        <input type="number" id="price" name="price"
               min="0.01" step="0.01"
               value="<?= e($_POST['price'] ?? '') ?>"
               required>

        <label for="item_condition">Condition</label>
        <select id="item_condition" name="item_condition" required>
            <?php foreach ($conditions as $value): ?>
                <option value="<?= e($value) ?>"
                    <?= ($_POST['item_condition'] ?? '') === $value
                        ? 'selected' : '' ?>>
                    <?= e($value) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description"
                  rows="4" maxlength="2000"><?= e(
                      $_POST['description'] ?? ''
                  ) ?></textarea>

        <label for="photo">Product Photo (optional, maximum 2 MB)</label>
        <input type="file" id="photo" name="photo"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Post Item</button>
    </form>

    <p><a href="marketplace.php">Back to Marketplace</a></p>
</main>

<footer>VandalSwap | Student Secondhand Marketplace</footer>
</body>
</html>

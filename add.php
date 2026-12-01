<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

$categories = ['Books', 'Electronics', 'Furniture', 'Other'];
$conditions = ['Like New', 'Good', 'Fair'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['product_name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? '';
    $condition = $_POST['item_condition'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (
        $name === '' ||
        !in_array($category, $categories, true) ||
        !in_array($condition, $conditions, true) ||
        !is_numeric($price) ||
        (float) $price <= 0
    ) {
        $error = "Please enter valid product details and a price greater than zero.";
    } else {

        $userId = (int) $_SESSION['user_id'];
        $amount = (float) $price;

        $stmt = $conn->prepare(
            "INSERT INTO products
            (user_id, product_name, category, price, item_condition, description)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "issdss",
            $userId,
            $name,
            $category,
            $amount,
            $condition,
            $description
        );

        $stmt->execute();

        header("Location: marketplace.php");
        exit;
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
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>Sell an Item</h2>

    <?php if ($error): ?>
        <p class="message"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="product_name">Product Name</label>
        <input type="text" id="product_name"
               name="product_name" required>

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <?php foreach ($categories as $option): ?>
                <option value="<?= e($option) ?>">
                    <?= e($option) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="price">Price ($)</label>
        <input type="number" id="price" name="price"
               step="0.01" min="0.01" required>

        <label for="item_condition">Condition</label>
        <select id="item_condition" name="item_condition" required>
            <?php foreach ($conditions as $option): ?>
                <option value="<?= e($option) ?>">
                    <?= e($option) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description"
                  rows="4"></textarea>

        <button type="submit">Post Item</button>

    </form>

    <p><a href="marketplace.php">Back to Marketplace</a></p>

</div>

</body>
</html>
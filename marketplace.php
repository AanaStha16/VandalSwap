
<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$userId = (int) $_SESSION['user_id'];

$result = $conn->query(
    "SELECT p.*, u.name AS seller,
            EXISTS(
                SELECT 1 FROM inquiries i
                WHERE i.product_id = p.id
                AND i.status = 'Accepted'
            ) AS has_accepted
     FROM products p
     JOIN users u ON u.id = p.user_id
     ORDER BY p.created_at DESC, p.id DESC"
);

$requested = [];

$myQuery = $conn->prepare(
    'SELECT product_id, status
     FROM inquiries WHERE buyer_id = ?'
);
$myQuery->bind_param('i', $userId);
$myQuery->execute();

$myResult = $myQuery->get_result();

while ($row = $myResult->fetch_assoc()) {
    $requested[(int) $row['product_id']] = $row['status'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VandalSwap - Marketplace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>VandalSwap</h1>
    <p>Buy and Sell Secondhand Items</p>

    <nav>
        <a href="marketplace.php">Home</a>
        <a href="add.php">Sell an Item</a>
        <a href="requests.php">Requests</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="market-container">
    <h2>Welcome to VandalSwap!</h2>

    <p>
        Hello, <?= e($_SESSION['user_name']) ?>!
        Browse available items below.
    </p>

    <h2>Available Items</h2>

    <div class="search-section">
        <input type="search" id="searchInput"
               placeholder="Search products...">

        <select id="categoryFilter">
            <option value="All">All Categories</option>
            <option value="Books">Books</option>
            <option value="Electronics">Electronics</option>
            <option value="Furniture">Furniture</option>
            <option value="Other">Other</option>
        </select>
    </div>

    <div class="product-list">
        <?php while ($product = $result->fetch_assoc()): ?>

            <div class="product"
                 data-category="<?= e($product['category']) ?>">

                <?php if ($product['image_path']): ?>
                    <img class="product-photo"
                         src="<?= e($product['image_path']) ?>"
                         alt="Photo of <?= e($product['product_name']) ?>">
                <?php endif; ?>

                <h3><?= e($product['product_name']) ?></h3>

                <p>Category: <?= e($product['category']) ?></p>
                <p>Condition: <?= e($product['item_condition']) ?></p>
                <p>Seller: <?= e($product['seller']) ?></p>

                <p>
                    Status:
                    <?php if (
                        $product['status'] === 'Available' &&
                        (int) $product['has_accepted'] === 1
                    ): ?>
                        Reserved
                    <?php else: ?>
                        <?= e($product['status']) ?>
                    <?php endif; ?>
                </p>

                <h3>
                    $<?= number_format(
                        (float) $product['price'], 2
                    ) ?>
                </h3>

                <?php if ((int) $product['user_id'] === $userId): ?>

                    <div class="market-actions">
                        <form method="POST" action="update.php">
                            <input type="hidden" name="csrf"
                                   value="<?= e($_SESSION['csrf']) ?>">

                            <input type="hidden" name="id"
                                   value="<?= (int) $product['id'] ?>">

                            <input type="hidden" name="status"
                                   value="<?= $product['status'] === 'Sold'
                                       ? 'Available' : 'Sold' ?>">

                            <button type="submit">
                                <?= $product['status'] === 'Sold'
                                    ? 'Mark Available' : 'Mark Sold' ?>
                            </button>
                        </form>

                        <form method="POST" action="delete.php"
                              onsubmit="return confirm('Delete this listing?')">

                            <input type="hidden" name="csrf"
                                   value="<?= e($_SESSION['csrf']) ?>">

                            <input type="hidden" name="id"
                                   value="<?= (int) $product['id'] ?>">

                            <button type="submit">Delete</button>
                        </form>
                    </div>

                <?php elseif (
                    $product['status'] === 'Available' &&
                    !(int) $product['has_accepted']
                ): ?>

                    <?php if (isset(
                        $requested[(int) $product['id']]
                    )): ?>

                        <p>
                            Request:
                            <?= e($requested[(int) $product['id']]) ?>
                        </p>
                        <a href="requests.php">View My Requests</a>

                    <?php else: ?>

                        <form method="POST" action="request_action.php">
                            <input type="hidden" name="csrf"
                                   value="<?= e($_SESSION['csrf']) ?>">

                            <input type="hidden" name="action"
                                   value="create">

                            <input type="hidden" name="product_id"
                                   value="<?= (int) $product['id'] ?>">

                            <button type="submit">I'm Interested</button>
                        </form>

                    <?php endif; ?>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>
    </div>

    <p id="noResults" hidden>No matching products found.</p>

    <p><a href="add.php">Post a new listing</a></p>
</main>

<footer>VandalSwap | Student Secondhand Marketplace</footer>

<script src="script.js"></script>
</body>
</html>

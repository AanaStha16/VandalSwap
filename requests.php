
<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$userId = (int) $_SESSION['user_id'];

$sellerQuery = $conn->prepare(
    'SELECT i.id, i.status, p.product_name,
            p.status AS product_status,
            u.name AS buyer_name
     FROM inquiries i
     JOIN products p ON p.id = i.product_id
     JOIN users u ON u.id = i.buyer_id
     WHERE p.user_id = ?
     ORDER BY i.created_at DESC'
);

$sellerQuery->bind_param('i', $userId);
$sellerQuery->execute();
$sellerRequests = $sellerQuery->get_result();

$buyerQuery = $conn->prepare(
    'SELECT i.id, i.status, p.product_name,
            u.name AS seller_name
     FROM inquiries i
     JOIN products p ON p.id = i.product_id
     JOIN users u ON u.id = p.user_id
     WHERE i.buyer_id = ?
     ORDER BY i.created_at DESC'
);

$buyerQuery->bind_param('i', $userId);
$buyerQuery->execute();
$buyerRequests = $buyerQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VandalSwap - Requests</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>VandalSwap</h1>

    <nav>
        <a href="marketplace.php">Marketplace</a>
        <a href="add.php">Sell an Item</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="market-container">

    <h2>Buyer Requests for My Products</h2>

    <?php if ($sellerRequests->num_rows === 0): ?>
        <p>No one has requested your items yet.</p>
    <?php endif; ?>

    <div class="request-list">

        <?php while ($item = $sellerRequests->fetch_assoc()): ?>

            <div class="request-card">
                <h3><?= e($item['product_name']) ?></h3>

                <p>Buyer: <?= e($item['buyer_name']) ?></p>
                <p>Status: <?= e($item['status']) ?></p>

                <?php if (
                    $item['status'] === 'Pending' &&
                    $item['product_status'] === 'Available'
                ): ?>

                    <form method="POST" action="request_action.php">
                        <input type="hidden" name="csrf"
                               value="<?= e($_SESSION['csrf']) ?>">

                        <input type="hidden" name="action"
                               value="respond">

                        <input type="hidden" name="request_id"
                               value="<?= (int) $item['id'] ?>">

                        <button type="submit" name="status"
                                value="Accepted">
                            Accept
                        </button>

                        <button type="submit" name="status"
                                value="Declined">
                            Decline
                        </button>
                    </form>

                <?php elseif ($item['status'] === 'Accepted'): ?>

                    <a href="conversation.php?id=<?= (int) $item['id'] ?>">
                        Open Conversation
                    </a>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    </div>

    <h2>My Requests as a Buyer</h2>

    <?php if ($buyerRequests->num_rows === 0): ?>
        <p>You haven't requested any items yet.</p>
    <?php endif; ?>

    <div class="request-list">

        <?php while ($item = $buyerRequests->fetch_assoc()): ?>

            <div class="request-card">
                <h3><?= e($item['product_name']) ?></h3>

                <p>Seller: <?= e($item['seller_name']) ?></p>
                <p>Status: <?= e($item['status']) ?></p>

                <?php if ($item['status'] === 'Accepted'): ?>

                    <a href="conversation.php?id=<?= (int) $item['id'] ?>">
                        Open Conversation
                    </a>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    </div>

</main>

<footer>VandalSwap | Student Secondhand Marketplace</footer>
</body>
</html>

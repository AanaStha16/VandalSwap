<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$userId = (int) $_SESSION['user_id'];
$inquiryId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $conn->prepare(
    'SELECT i.id, i.status, i.buyer_id,
            p.user_id AS seller_id, p.product_name
     FROM inquiries i
     JOIN products p ON p.id = i.product_id
     WHERE i.id = ?'
);

$stmt->bind_param('i', $inquiryId);
$stmt->execute();
$inquiry = $stmt->get_result()->fetch_assoc();

if (
    !$inquiry ||
    !in_array(
        $userId,
        [(int) $inquiry['buyer_id'], (int) $inquiry['seller_id']],
        true
    )
) {
    http_response_code(403);
    exit('You do not have access to this conversation.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = 'Invalid form submission.';
    } elseif ($inquiry['status'] !== 'Accepted') {
        $error = 'The request must be accepted before messaging.';
    } elseif ($message === '' || strlen($message) > 2000) {
        $error = 'Write a message of up to 2000 characters.';
    } else {
        $insert = $conn->prepare(
            'INSERT INTO inquiry_messages
             (inquiry_id, sender_id, body)
             VALUES (?, ?, ?)'
        );

        $insert->bind_param(
            'iis', $inquiryId, $userId, $message
        );
        $insert->execute();

        header('Location: conversation.php?id=' . $inquiryId);
        exit;
    }
}

$messages = $conn->prepare(
    'SELECT m.body, m.created_at, m.sender_id,
            u.name AS sender_name
     FROM inquiry_messages m
     JOIN users u ON u.id = m.sender_id
     WHERE m.inquiry_id = ?
     ORDER BY m.id ASC'
);

$messages->bind_param('i', $inquiryId);
$messages->execute();
$history = $messages->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VandalSwap - Conversation</title>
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

<main class="conversation-container">

    <h2>Conversation: <?= e($inquiry['product_name']) ?></h2>

    <p>Request status: <?= e($inquiry['status']) ?></p>

    <?php if ($error): ?>
        <p class="message"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="conversation-history">

        <?php if ($history->num_rows === 0): ?>
            <p>No messages yet.</p>
        <?php endif; ?>

        <?php while ($row = $history->fetch_assoc()): ?>

            <div class="chat-message <?= (int) $row['sender_id'] === $userId
                ? 'mine' : '' ?>">

                <strong><?= e($row['sender_name']) ?></strong>

                <small><?= e($row['created_at']) ?></small>

                <p><?= e($row['body']) ?></p>

            </div>

        <?php endwhile; ?>

    </div>

    <?php if ($inquiry['status'] === 'Accepted'): ?>

        <form method="POST">

            <input type="hidden" name="csrf"
                   value="<?= e($_SESSION['csrf']) ?>">

            <input type="hidden" name="id"
                   value="<?= $inquiryId ?>">

            <label for="message">New Message</label>

            <textarea id="message" name="message"
                      rows="4" maxlength="2000" required
                      placeholder="Discuss pickup time and a public meeting place."></textarea>

            <button type="submit">Send Message</button>

        </form>

        <p>
            Messages are saved in VandalSwap.
            Refresh the page to see new replies.
            Payment and pickup happen outside the website.
        </p>

    <?php else: ?>

        <p>
            Messages become available after
            the seller accepts the request.
        </p>

    <?php endif; ?>

    <p><a href="requests.php">Back to Requests</a></p>

</main>

<footer>VandalSwap | Student Secondhand Marketplace</footer>
</body>
</html>


<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !isset($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')
) {
    http_response_code(403);
    exit('Invalid request.');
}

$id = (int) ($_POST['id'] ?? 0);
$userId = (int) $_SESSION['user_id'];

if ($id > 0) {
    $find = $conn->prepare(
        'SELECT image_path
         FROM products
         WHERE id = ? AND user_id = ?'
    );

    $find->bind_param('ii', $id, $userId);
    $find->execute();
    $product = $find->get_result()->fetch_assoc();

    if ($product) {
        $stmt = $conn->prepare(
            'DELETE FROM products
             WHERE id = ? AND user_id = ?'
        );

        $stmt->bind_param('ii', $id, $userId);
        $stmt->execute();

        $path = $product['image_path'];

        if (
            $stmt->affected_rows > 0 &&
            $path &&
            preg_match(
                '#^uploads/[a-f0-9]{32}\.(jpg|png|webp)$#',
                $path
            )
        ) {
            @unlink(__DIR__ . '/' . $path);
        }
    }
}

header('Location: marketplace.php');
exit;

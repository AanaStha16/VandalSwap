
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

$userId = (int) $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $productId = (int) ($_POST['product_id'] ?? 0);

    if ($productId > 0) {
        $check = $conn->prepare(
            "SELECT p.user_id, p.status
             FROM products p
             WHERE p.id = ?
             AND NOT EXISTS (
                 SELECT 1 FROM inquiries i
                 WHERE i.product_id = p.id
                 AND i.status = 'Accepted'
             )"
        );

        $check->bind_param('i', $productId);
        $check->execute();
        $product = $check->get_result()->fetch_assoc();

        if (
            $product &&
            (int) $product['user_id'] !== $userId &&
            $product['status'] === 'Available'
        ) {
            $insert = $conn->prepare(
                'INSERT IGNORE INTO inquiries
                 (product_id, buyer_id)
                 VALUES (?, ?)'
            );

            $insert->bind_param(
                'ii', $productId, $userId
            );
            $insert->execute();
        }
    }

} elseif ($action === 'respond') {
    $requestId = (int) ($_POST['request_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (
        $requestId > 0 &&
        in_array($status, ['Accepted', 'Declined'], true)
    ) {
        $conn->begin_transaction();

        try {
            $check = $conn->prepare(
                'SELECT i.id, i.product_id
                 FROM inquiries i
                 JOIN products p ON p.id = i.product_id
                 WHERE i.id = ?
                   AND p.user_id = ?
                   AND i.status = ?
                   AND p.status = ?
                 FOR UPDATE'
            );

            $pending = 'Pending';
            $available = 'Available';

            $check->bind_param(
                'iiss',
                $requestId, $userId, $pending, $available
            );

            $check->execute();
            $item = $check->get_result()->fetch_assoc();

            if ($item) {
                $canRespond = true;

                if ($status === 'Accepted') {
                    $already = $conn->prepare(
                        'SELECT COUNT(*) AS count_accepted
                         FROM inquiries
                         WHERE product_id = ?
                           AND status = ?'
                    );

                    $productId = (int) $item['product_id'];
                    $accepted = 'Accepted';

                    $already->bind_param(
                        'is', $productId, $accepted
                    );
                    $already->execute();

                    $count = $already->get_result()->fetch_assoc();

                    $canRespond =
                        (int) $count['count_accepted'] === 0;
                }

                if ($canRespond) {
                    $update = $conn->prepare(
                        'UPDATE inquiries
                         SET status = ?
                         WHERE id = ?'
                    );

                    $update->bind_param(
                        'si', $status, $requestId
                    );
                    $update->execute();
                }
            }

            $conn->commit();

        } catch (Throwable $exception) {
            $conn->rollback();
            error_log($exception->getMessage());

            http_response_code(500);
            exit('Could not update the request.');
        }
    }
}

header('Location: requests.php');
exit;

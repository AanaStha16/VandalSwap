<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($id > 0 && in_array($status, ['Available', 'Sold'], true)) {

        $userId = (int) $_SESSION['user_id'];

        $stmt = $conn->prepare(
            "UPDATE products
             SET status = ?
             WHERE id = ? AND user_id = ?"
        );

        $stmt->bind_param("sii", $status, $id, $userId);
        $stmt->execute();
    }
}

header("Location: marketplace.php");
exit;
<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {

        $userId = (int) $_SESSION['user_id'];

        $stmt = $conn->prepare(
            "DELETE FROM products
             WHERE id = ? AND user_id = ?"
        );

        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
    }
}

header("Location: marketplace.php");
exit;
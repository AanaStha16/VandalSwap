<?php
session_start();

try {
    $conn = new mysqli("localhost", "root", "", "vandalswap");
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed. Check MySQL and the vandalswap database.");
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
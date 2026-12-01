<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

$pdo = new PDO('pgsql:host=postgres_db;port=5432;dbname=mydb', 'user', 'pass');

$stmt = $pdo->prepare("SELECT p.name, p.prise, up.amount FROM user_products up JOIN products p ON p.id = up.product_id WHERE up.user_id = :user_id");
$stmt->execute(['user_id' => $_SESSION['user_id']]);

$cartItems = $stmt->fetchAll();

require_once './cart/cart_page.php';
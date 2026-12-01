<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

$userId = $_SESSION['user_id'];
// Берем данные из формы и на всякий случай убираем лишние пробелы по краям
$productId = trim($_POST['product_id'] ?? '');
$amount = trim($_POST['amount'] ?? '');

// Проверка: если пришла не цифра или количество меньше/равно нулю
if (!is_numeric($productId) || !is_numeric($amount) || $amount <= 0) {
    // Выводим ошибку И показываем, что именно пришло (для отладки)
    echo "Ошибка: ID товара и количество должны быть числами больше нуля.<br>";
    echo "Вы ввели ID: [" . htmlspecialchars($productId) . "]<br>";
    echo "Вы ввели Количество: [" . htmlspecialchars($amount) . "]";
    exit;
}

// Если проверка прошла, превращаем строки в числа
$productId = (int)$productId;
$amount = (int)$amount;

$pdo = new PDO('pgsql:host=postgres_db;port=5432;dbname=mydb', 'user', 'pass');

// Ищем, есть ли уже этот товар у юзера
$stmt = $pdo->prepare("SELECT id, amount FROM user_products WHERE user_id = :user_id AND product_id = :product_id");
$stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
$cartItem = $stmt->fetch();

if ($cartItem) {
    // Повторное добавление (UPDATE)
    $newAmount = $cartItem['amount'] + $amount;
    $updateStmt = $pdo->prepare("UPDATE user_products SET amount = :amount WHERE id = :id");
    $updateStmt->execute(['amount' => $newAmount, 'id' => $cartItem['id']]);
} else {
    // Первое добавление (INSERT)
    $insertStmt = $pdo->prepare("INSERT INTO user_products (user_id, product_id, amount) VALUES (:user_id, :product_id, :amount)");
    $insertStmt->execute(['user_id' => $userId, 'product_id' => $productId, 'amount' => $amount]);
}

// Возвращаем в каталог
header('Location: /catalog');
exit;
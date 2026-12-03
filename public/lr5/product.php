<?php
require_once 'db.php';
$product = null;

if (isset($_GET['id'])) {
    // Получаем идентификатор товара из GET-запроса.
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT id, title, price FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карточка товара</title>
</head>
<body>
    <a href="catalog.php">Назад в каталог</a>
    <hr>
    <?php if ($product): ?>
        <h1>Карточка товара</h1>
        <p><b>ID:</b> <?php echo (int)$product['id']; ?></p>
        <p><b>Название:</b> <?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><b>Цена:</b> <?php echo htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8'); ?> руб.</p>
    <?php else: ?>
        <p>Товар не найден!</p>
    <?php endif; ?>
</body>
</html>

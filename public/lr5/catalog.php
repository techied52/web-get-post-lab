<?php
require_once 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и проверяем данные из формы.
    $title = trim($_POST['prod_title'] ?? '');
    $price = trim($_POST['prod_price'] ?? '');

    if ($title !== '' && mb_strlen($title, 'UTF-8') <= 100 &&
        $price !== '' && is_numeric($price) && (float)$price >= 0) {
        // Добавляем товар безопасным подготовленным запросом.
        $stmt = $conn->prepare("INSERT INTO products (title, price) VALUES (?, ?)");
        $priceValue = (float)$price;
        $stmt->bind_param("sd", $title, $priceValue);

        if ($stmt->execute()) {
            header('Location: catalog.php');
            exit;
        } else {
            $message = 'Ошибка при добавлении товара.';
        }
    } else {
        $message = 'Проверьте название и цену товара.';
    }
}

// Получаем список товаров из базы данных.
$result = $conn->query("SELECT id, title, price FROM products ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог товаров</title>
</head>
<body>
    <h1>Каталог товаров</h1>
    <p><a href="index.php">К списку студентов</a></p>

    <?php if ($message !== ''): ?>
        <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <h2>Список товаров</h2>
    <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <li>
                <a href="product.php?id=<?php echo (int)$row['id']; ?>">
                    <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>
                </a>
                — <?php echo htmlspecialchars((string)$row['price'], ENT_QUOTES, 'UTF-8'); ?> руб.
            </li>
        <?php endwhile; ?>
    </ul>

    <h2>Добавить товар</h2>
    <form action="catalog.php" method="POST">
        <label>Название товара:</label><br>
        <input type="text" name="prod_title" maxlength="100" required><br><br>
        <label>Цена:</label><br>
        <input type="number" name="prod_price" min="0" step="0.01" required><br><br>
        <input type="submit" value="Добавить товар">
    </form>
</body>
</html>

<?php
require_once 'db.php';

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список студентов</title>
</head>
<body>
    <h1>Список студентов</h1>
    <a href="add.php">Добавить нового студента</a>
    <hr>
    <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <li>
                <a href="user.php?id=<?php echo (int)$row['id']; ?>">
                    <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                </a>
            </li>
        <?php endwhile; ?>
    </ul>
    <p><a href="catalog.php">Перейти к каталогу товаров</a></p>
</body>
</html>

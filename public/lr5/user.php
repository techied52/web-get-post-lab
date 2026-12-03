<?php
require_once 'db.php';
$user = null;

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль студента</title>
</head>
<body>
    <a href="index.php">Назад к списку</a>
    <hr>
    <?php if ($user): ?>
        <h1>Карточка студента</h1>
        <p><b>ID:</b> <?php echo (int)$user['id']; ?></p>
        <p><b>Имя:</b> <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><b>Email:</b> <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <p>Студент не найден!</p>
    <?php endif; ?>
</body>
</html>

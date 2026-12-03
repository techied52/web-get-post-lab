<?php
require_once 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['student_email'] ?? '');

    if ($name !== '' && $email !== '') {
        $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        if ($stmt->execute()) {
            $message = 'Студент добавлен!';
        } else {
            $message = 'Ошибка добавления студента.';
        }
    } else {
        $message = 'Заполните все поля!';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить студента</title>
</head>
<body>
    <a href="index.php">Назад к списку</a>
    <hr>
    <h1>Форма добавления нового студента</h1>
    <?php if ($message !== ''): ?><p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
    <form action="add.php" method="POST">
        <label>Имя студента:</label><br>
        <input type="text" name="student_name" required><br><br>
        <label>Email:</label><br>
        <input type="email" name="student_email" required><br><br>
        <input type="submit" value="Сохранить в БД">
    </form>
</body>
</html>

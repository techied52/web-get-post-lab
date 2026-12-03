<?php
// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $review_text = trim($_POST['review_text'] ?? '');

    if ($username !== '' && $review_text !== '') {
        try {
            // Добавляем отзыв в таблицу reviews
            $stmt = $pdo->prepare("INSERT INTO reviews (username, review_text) VALUES (:username, :review_text)");
            $stmt->execute([
                ':username' => $username,
                ':review_text' => $review_text
            ]);

            // Перезагружаем страницу после добавления отзыва
            header('Location: index.php?page=reviews');
            exit;
        } catch (PDOException $e) {
            echo '<div class="error-box">Ошибка при добавлении отзыва. Проверьте таблицу reviews.</div>';
        }
    } else {
        echo '<div class="error-box">Заполните все поля формы.</div>';
    }
}
?>

<h2>Отзывы клиентов</h2>

<?php
try {
    // Получаем отзывы в обратном хронологическом порядке
    $stmt = $pdo->query("SELECT id, username, review_text, dt_created FROM reviews ORDER BY dt_created DESC");
    $reviews = $stmt->fetchAll();

    if (!empty($reviews)) {
        foreach ($reviews as $review) {
            echo '<div class="review">';
            echo '<strong>' . htmlspecialchars($review['username'], ENT_QUOTES, 'UTF-8') . '</strong><br>';
            echo '<span class="review-date">' . htmlspecialchars($review['dt_created'], ENT_QUOTES, 'UTF-8') . '</span>';
            echo '<p>' . nl2br(htmlspecialchars($review['review_text'], ENT_QUOTES, 'UTF-8')) . '</p>';
            echo '</div>';
        }
    } else {
        echo '<p>Отзывов пока нет.</p>';
    }
} catch (PDOException $e) {
    echo '<div class="error-box">Не удалось получить отзывы. Создайте таблицу reviews в базе lab_db.</div>';
}
?>

<h3>Оставить отзыв</h3>
<form method="POST" action="index.php?page=reviews">
    <label for="username">Ваше имя:</label>
    <input type="text" name="username" id="username" maxlength="50" required>

    <label for="review_text">Текст отзыва:</label>
    <textarea name="review_text" id="review_text" required></textarea>

    <br>
    <button type="submit">Отправить</button>
</form>

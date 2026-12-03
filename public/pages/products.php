<h2>Каталог продукции (данные из MySQL)</h2>
<p>Перечень товаров загружается из таблицы <code>products</code> базы данных <code>lab_db</code>.</p>
<?php
try {
    $stmt = $pdo->query('SELECT id, title, price FROM products ORDER BY id ASC');
    $products = $stmt->fetchAll();
    if ($products) {
        echo '<table><thead><tr><th>ID</th><th>Наименование товара</th><th>Стоимость (руб.)</th></tr></thead><tbody>';
        foreach ($products as $product) {
            echo '<tr><td>' . htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars((string)$product['title'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') . ' руб.</td></tr>';
        }
        echo '</tbody></table>';
    } else {
        echo '<p>В таблице products пока нет записей. Добавьте товары через phpMyAdmin.</p>';
    }
} catch (PDOException $e) {
    echo '<div class="error-box">Не удалось получить каталог. Проверьте наличие таблицы products и полей id, title, price в базе lab_db.</div>';
}
?>

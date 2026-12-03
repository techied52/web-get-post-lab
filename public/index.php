<?php
/**
 * Главный контроллер (Front Controller)
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключение базы данных
require_once __DIR__ . '/config/db.php';

// Получаем параметр страницы. Если его нет, открываем главную.
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Защита от передачи путей к файлам
$page = basename($page);

// Формируем путь к нужной странице
$page_file = __DIR__ . "/pages/{$page}.php";

// Подключаем шапку сайта
include_once __DIR__ . '/includes/header.php';

// Проверяем, существует ли файл страницы
if (file_exists($page_file)) {
    include $page_file;
} else {
    http_response_code(404);
    echo '<div class="error-box">';
    echo '<h2>Ошибка 404: Страница не найдена</h2>';
    echo '<p>Запрошенный раздел отсутствует.</p>';
    echo '</div>';
}

// Подключаем подвал сайта
include_once __DIR__ . '/includes/footer.php';
?>

<?php
// Параметры подключения к MySQL в OSPanel.
$host = 'MySQL-8.0';
$db = 'lab_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Не показываем пользователю технические сведения о подключении.
    http_response_code(500);
    exit('Не удалось подключиться к базе данных lab_db. Проверьте настройки MySQL в config/db.php.');
}

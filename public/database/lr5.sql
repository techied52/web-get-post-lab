-- Создание базы данных для лабораторной работы 5.
CREATE DATABASE IF NOT EXISTS students_db
    CHARACTER SET utf8
    COLLATE utf8_general_ci;

USE students_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL
);

INSERT INTO users (name, email)
SELECT 'Иван Иванов', 'ivan@mail.ru'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'ivan@mail.ru');

INSERT INTO users (name, email)
SELECT 'Анна Петрова', 'anna@mail.ru'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'anna@mail.ru');

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

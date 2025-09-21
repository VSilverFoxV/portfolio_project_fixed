CREATE DATABASE IF NOT EXISTS portfolio;
USE portfolio;

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT
);

INSERT INTO projects (title, description) VALUES
("Сайт-визитка", "Мой сайт"),
("Интернет-магазин", "Простая система покупок");

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (login, password) VALUES
("admin", "12345");
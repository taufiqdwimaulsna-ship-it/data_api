CREATE DATABASE IF NOT EXISTS data_api
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE data_api;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    address LONGTEXT NOT NULL,
    PRIMARY KEY (id),
    INDEX idx_users_name (name),
    INDEX idx_users_username (username),
    INDEX idx_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
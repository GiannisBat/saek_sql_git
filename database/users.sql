-- Εκπαιδευτική βάση δεδομένων (MySQL / phpMyAdmin)
CREATE DATABASE IF NOT EXISTS `saek_users` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `saek_users`;

CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(64) PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'CLIENT',
    avatar VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
    id VARCHAR(64) PRIMARY KEY,
    user_id VARCHAR(64) NOT NULL,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    type VARCHAR(50) NOT NULL DEFAULT 'SYSTEM',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Τα passwords αποθηκεύονται κρυπτογραφημένα με bcrypt (password_hash).
-- Οι δοκιμαστικοί χρήστες δημιουργούνται αυτόματα από το database/db.php:
-- 1) admin@saek-demo.gr   / Admin1234   (ADMIN)
-- 2) client@saek-demo.gr  / Client1234  (CLIENT)
-- 3) student@saek-demo.gr / Student1234 (CLIENT)

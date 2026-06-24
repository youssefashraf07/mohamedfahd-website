-- =========================================================
-- Engineer Portfolio - Database Schema
-- Import this file once into phpMyAdmin (or via CLI) before
-- running the project.
-- =========================================================

CREATE DATABASE IF NOT EXISTS engineer_portfolio
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE engineer_portfolio;

-- ---------------------------------------------------------
-- Admin users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- NOTE: We do NOT insert a default admin here with a hardcoded hash.
-- Run setup_admin.php once in your browser after importing this file
-- to create your admin account with a properly generated password hash.
-- Delete setup_admin.php immediately after use (instructions included).

-- ---------------------------------------------------------
-- Projects
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS projects (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150)     NOT NULL,
    description TEXT             NOT NULL,
    image       VARCHAR(255)     NOT NULL,
    created_at  TIMESTAMP        DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Contact messages (from the public contact form)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS messages (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL,
    message    TEXT          NOT NULL,
    is_read    TINYINT(1)    NOT NULL DEFAULT 0,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

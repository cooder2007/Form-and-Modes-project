-- Create a database and a table for storing form submissions.
-- Run this on your MySQL server (e.g., via phpMyAdmin, MySQL CLI or Workbench).

-- Create database (change name if you want)
CREATE DATABASE IF NOT EXISTS form_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE form_app;

-- Submissions table
CREATE TABLE IF NOT EXISTS submissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  vanity_url VARCHAR(255) DEFAULT NULL,
  amount VARCHAR(50) DEFAULT NULL,
  server_user VARCHAR(100) DEFAULT NULL,
  server_host VARCHAR(255) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

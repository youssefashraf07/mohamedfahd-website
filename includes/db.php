<?php
/**
 * includes/db.php
 * Central database connection (PDO).
 * Using PDO + prepared statements everywhere protects against SQL injection.
 */

$DB_HOST = 'sql211.infinityfree.com'; // ← غيّره بالـ host الصح من cPanel
$DB_NAME = 'if0_42261406_fahddatabase';      // ← اسم الـ database الكامل
$DB_USER = 'if0_42261406';      // ← اسم اليوزر الكامل
$DB_PASS = 'EngFahd909090';       // ← كلمة السر اللي اخترتها

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection failed. Please try again later.');
}
<?php

$host = 'localhost';
$dbname   = 'db_taskmanager';
$username = 'root';
$password = '';

try {
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password, $options);
} catch (PDOException $e) {
    die("Koneksi Gagal: " . $e->getMessage());
}

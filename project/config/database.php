<?php

// Konfigurasi kredensial dan nama basis data MySQL lokal
$host = 'localhost';
$database = 'turnamen_esports_db';
$username = 'root';
$password = '';

// Menyusun Data Source Name (DSN) dengan charset utf8mb4
$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

// Membuat instance koneksi PDO dengan mode error exception dan fetch array asosiatif
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

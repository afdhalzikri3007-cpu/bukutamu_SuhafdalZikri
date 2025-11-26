<?php

$host = 'localhost';
$user = 'root';
$password = '';
$db = 'bukutamu';

// Use lowercase mysqli and object-oriented API consistently
$koneksi = new mysqli($host, $user, $password, $db);

// Connection error handling
if ($koneksi->connect_error) {
    // Use die() to stop execution and print a helpful message
    die('Koneksi gagal: ' . $koneksi->connect_error);
}

// Ensure proper charset
$koneksi->set_charset('utf8mb4');
?>

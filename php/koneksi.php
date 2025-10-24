<?php
// ubah credentials sesuai environment (XAMPP/MAMP/LAMP)
$host = 'localhost';
$db = 'db_kesehatan';
$user = 'root';
$pass = '';


try{
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
}catch(PDOException $e){
// jangan tampilkan detail sensitif di production
die('Koneksi database gagal: ' . $e->getMessage());
}
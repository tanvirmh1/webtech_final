<?php

$dsn = "mysql:host=localhost;dbname=comicverse;charset=utf8mb4";
$user = "root";
$pass = "admin123"; 
try {
    $pdo = new PDO($dsn, $user, $pass);
    // This line makes PHP throw exceptions on database errors (Slide 10)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
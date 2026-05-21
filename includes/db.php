<?php

$host = 'localhost';
$db_name = 'electronics_db';
$username = 'root';
$password = '';

try {
  
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>
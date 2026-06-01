<?php
$host = 'localhost';
$port = '3308'; 
$db   = 'sistema_financas';
$user = 'root'; 
$pass = '';     // Coloque a senha do seu MySQL aqui

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>
<?php
    $host = 'localhost';
    $db   = 'oficina_db';
    $user = 'root';
    $pass = 'StarW@rs2024';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch (PDOException $e) {

        die(json_encode(['erro' => 'Falha na conexão: ' . $e->getMessage()]));
    }
?>
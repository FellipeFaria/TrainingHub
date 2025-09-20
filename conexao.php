<?php

$hostname = "localhost";
$username = "root";
$password = "isalipe79!";
$database = "traininghub";

try {
    $pdo = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8", $username, $password);
    $pdo->exec("SET NAMES utf8");
    $pdo->exec("SET CHARACTER SET utf8");
    $connection_status = $pdo->getAttribute(PDO::ATTR_CONNECTION_STATUS);
} catch (PDOException $e) {
    echo "Erro na conexão MySql: " . $e->getMessage();
}

<?php

$dsn = 'mysql:host=localhost;dbname=recuperatorio_parcial;charset=utf8';
$usuario = 'root';
$contrasena = '';
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
];
try {
    $pdo = new PDO($dsn, $usuario, $contrasena, $opciones);
} catch (PDOException $e) {
    echo 'Error de conexión: ' . $e->getMessage();
    exit;
}
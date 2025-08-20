<?php
// ranking_nacional/config/database.php

$host = 'localhost';
$dbname = 'u812683595_ranking_nacion';
$username = 'u812683595_admin_circuito';
$password = 'Fabillar_2025';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Opcional: Establecer el modo de obtención predeterminado a objetos
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch (PDOException $e) {
    // En un entorno de producción, podrías loggear el error en lugar de mostrarlo directamente
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

?>
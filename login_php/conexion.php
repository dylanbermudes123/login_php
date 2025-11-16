<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "login_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    // Registrar error y mostrar mensaje genérico
    error_log("Error de conexión: " . $conn->connect_error);
    die("Error de conexión con la base de datos.");
}

// No mostrar echo de conexión exitosa para no romper cabeceras
?>

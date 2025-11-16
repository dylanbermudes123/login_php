<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow w-50 text-center">
    <h2>¡Bienvenido, <?= htmlspecialchars($_SESSION['usuario']); ?>!</h2>
    <p>Has iniciado sesión correctamente.</p>
    <a href="cerrar_sesion.php" class="btn btn-danger mt-3">Cerrar sesión</a>
</div>
</body>
</html>

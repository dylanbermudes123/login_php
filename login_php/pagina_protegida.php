<?php
session_start();

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página Protegida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow w-50 text-center">
    <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h2>
    <p>Esta página solo puede verla alguien que haya iniciado sesión.</p>
    <a href="logout.php" class="btn btn-danger mt-3">Cerrar sesión</a>
</div>
</body>
</html>

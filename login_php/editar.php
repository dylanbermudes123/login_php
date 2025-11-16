<?php
include("conexion.php");

// Obtener y validar ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$fila = $resultado->fetch_assoc();

if(!$fila){
    header("Location: listar.php?status=error");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow w-50">
    <h2 class="mb-4 text-center">Editar Usuario</h2>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= $fila['id']; ?>">

        <div class="mb-3">
            <label class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($fila['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Correo:</label>
            <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($fila['correo']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary w-100 mt-2">Volver</a>
    </form>
</div>
</body>
</html>

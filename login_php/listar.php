<?php
include("conexion.php");

$sql = "SELECT * FROM usuarios";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light p-5">
<div class="container">
    <h2 class="mb-4">Usuarios Registrados</h2>
    <a href="insertar.php" class="btn btn-success mb-3">Añadir Nuevo Usuario</a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($fila = $resultado->fetch_assoc()) { ?>
            <tr>
                <td><?= $fila['id']; ?></td>
                <td><?= htmlspecialchars($fila['nombre']); ?></td>
                <td><?= htmlspecialchars($fila['correo']); ?></td>
                <td>
                    <a href="editar.php?id=<?= $fila['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                    <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $fila['id']; ?>)">Eliminar</button>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id){
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción no se puede deshacer",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed){
            window.location.href = 'eliminar.php?id=' + id;
        }
    });
}

// Mostrar mensajes de éxito/error
const params = new URLSearchParams(window.location.search);
const status = params.get('status');
if(status === 'inserted'){
    Swal.fire({icon:'success', title:'Usuario agregado', timer:2000, showConfirmButton:false});
}else if(status === 'deleted'){
    Swal.fire({icon:'success', title:'Usuario eliminado', timer:2000, showConfirmButton:false});
}else if(status === 'updated'){
    Swal.fire({icon:'success', title:'Usuario actualizado', timer:2000, showConfirmButton:false});
}else if(status === 'error'){
    Swal.fire({icon:'error', title:'Ocurrió un error', timer:2000, showConfirmButton:false});
}
</script>
</body>
</html>

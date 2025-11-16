<?php
include("conexion.php");

$nombre = trim($_POST['nombre']);
$correo = trim($_POST['correo']);
$contraseña = $_POST['contraseña'];

// Encriptar contraseña
$hash = password_hash($contraseña, PASSWORD_DEFAULT);

// Prepared statement seguro
$stmt = $conn->prepare("INSERT INTO usuarios_login (nombre, correo, contraseña) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $correo, $hash);

// Iniciamos HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php
if($stmt->execute()){
    // Alerta de éxito
    echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Registro exitoso',
        text: 'Usuario registrado correctamente',
        confirmButtonText: 'Ir al login'
    }).then(() => {
        window.location.href = 'login.php';
    });
    </script>";
}else{
    // Alerta de error
    echo "<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'No se pudo registrar el usuario'
    }).then(() => {
        window.history.back();
    });
    </script>";
}
?>
</body>
</html>


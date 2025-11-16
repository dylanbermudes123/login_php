<?php
session_start();
include("conexion.php");

$correo = trim($_POST['correo']);
$contraseña = $_POST['contraseña'];

// Consulta segura
$stmt = $conn->prepare("SELECT * FROM usuarios_login WHERE correo=?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $usuario = $result->fetch_assoc();

    if(password_verify($contraseña, $usuario['contraseña'])){
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        header("Location: pagina_protegida.php");
        exit;
    }else{
        echo "<script>Swal.fire({icon:'error', title:'Contraseña incorrecta'});</script>";
    }
}else{
    echo "<script>Swal.fire({icon:'error', title:'Usuario no encontrado'});</script>";
}
?>

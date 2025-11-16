<?php
include("conexion.php");

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $id = (int)$_POST['id'];
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);

    $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, correo=? WHERE id=?");
    $stmt->bind_param("ssi", $nombre, $correo, $id);

    if($stmt->execute()){
        header("Location: listar.php?status=updated");
        exit;
    }else{
        header("Location: listar.php?status=error");
        exit;
    }
}else{
    header("Location: listar.php");
    exit;
}
?>

<?php
include("conexion.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    header("Location: listar.php?status=deleted");
    exit;
}else{
    header("Location: listar.php?status=error");
    exit;
}
?>

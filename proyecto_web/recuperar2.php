<?php
include("conexion.php");

$usuario = $_POST['usuario'];
$nueva = $_POST['nueva_contrasena'];

// validar igual que antes
if (!preg_match('/^(?=.*[A-Z])[a-zA-Z0-9]{5,8}$/', $nueva)) {
    echo "Contraseña inválida";
    exit();
}

$sql = "UPDATE tblusuarios SET contrasena=? WHERE usuario=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $nueva, $usuario);

if ($stmt->execute()) {
    echo "Contraseña actualizada";
} else {
    echo "Error";
}
?>
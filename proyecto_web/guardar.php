<?php
include "conexion.php";

// Datos principales
$usuario   = $_POST['usuario'];
$contrasena        = $_POST['contrasena'];
if (!preg_match('/^(?=.*[A-Z])[a-zA-Z0-9]{5,8}$/', $contrasena)) {
    echo "Contraseña inválida. Debe tener 5-8 caracteres, una mayúscula y ser alfanumérica.";
    exit();
}
$stmt = $conn->prepare("INSERT INTO tblusuarios (
    usuario, contrasena
) VALUES (?,?)");

$stmt->bind_param(
    "ss",
    $usuario, $contrasena
);

$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>

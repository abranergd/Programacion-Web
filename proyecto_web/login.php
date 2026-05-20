<?php
session_start();
include("conexion.php");

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];


// Consulta
$sql = "SELECT * FROM tblusuarios WHERE usuario = ? AND contrasena = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $contrasena);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Usuario correcto
    $_SESSION['usuario'] = $usuario;
    header("Location: menu.php");
    exit();
} else {

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/estilos.css?v=1.0">
    <title>Error de login</title>
</head>
<body>

    <h3>Usuario o contraseña incorrectos <button onclick="location.href='index.php'">↩</button></h3>

</body>
</html>
<?php

}

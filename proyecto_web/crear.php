<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/estilos.css?v=1.0">
    <title>Crear cuenta</title>
</head>
<body>

<h2>Crear cuenta<button onclick="location.href='index.php'">↩</button></h2>

<form action="guardar.php" method="POST">

    <label>Usuario</label>
    <input type="text" name="usuario" required>

    <label>Contraseña</label>
    <input 
    type="password" 
    id="contrasena" 
    name="contrasena"
    minlength="5"
    maxlength="8"
    pattern="^(?=.*[A-Z])(?=.*[a-zA-Z0-9]).{5,8}$"
    title="Debe tener 5-8 caracteres, al menos una mayúscula y ser alfanumérica"
    required
	>

    <button type="submit">Finalizar</button>
    </form>


</body>
</html>
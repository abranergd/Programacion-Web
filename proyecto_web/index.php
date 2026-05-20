<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/estilos.css?v=2">
    <title>Proyecto Web</title>
</head>
<body>
    <div class="contenedor">
    <div class="izquierda">
        <img src="images/login.png" alt= "logo">
    </div>

    <div class="derecha">
        <form action="login.php" method="post">
        <label for="usuario">Usuario:</label><br>
        <input type="text" id="usuario" maxlength="60" name="usuario"><br><br>

    <label for="contrasena">Contrasena:</label><br>
        <input type="password" id="contrasena" name="contrasena"><br><br>

        <input type="submit" value="Enviar">

        <button type="button" onclick="location.href='crear.php'">
            + Crear nueva cuenta
        </button>
        <a href="recuperar.php">¿Olvidaste tu contraseña?</a>
    </form>
    </div>
</div>
    


</body>
</html>
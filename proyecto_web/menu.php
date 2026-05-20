<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú</title>

<style>
body {
    margin: 0;
    font-family: Arial;
}

.navbar {
    background-color: #333;
    overflow: hidden;
    position: sticky;
    top: 0;
}

.navbar a {
    float: left;
    color: white;
    text-decoration: none;
    padding: 14px 20px;
}

.navbar a:hover {
    background-color: #575757;
}

.content {
    padding: 20px;
}
</style>
</head>

<body>

<div class="navbar">
    <a href="usuarios.php">Usuarios</a>
    <a href="clientes.php">Clientes</a>
    <a href="productos.php">Productos</a>
    <a href="proveedores.php">Proveedores</a>
    <a href="ventas.php">Ventas</a>
</div>

<div class="content">
    <h2>Bienvenido al sistema</h2>
    <p>Selecciona una opción del menú.</p>
</div>

</body>
</html>
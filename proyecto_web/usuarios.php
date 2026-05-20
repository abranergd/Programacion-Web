<?php
include("conexion.php");

// ELIMINAR
if (isset($_GET["eliminar"])) {
    $id = $_GET["eliminar"];
    $conn->query("DELETE FROM usuarios WHERE id = '$id'");
    header("Location: usuarios.php");
    exit();
}

// GUARDAR / ACTUALIZAR
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id             = $_POST["id"];
    $nombre         = $_POST["nombre"];
    $ap_paterno     = $_POST["ap_paterno"];
    $ap_materno     = $_POST["ap_materno"];
    $edad           = $_POST["edad"];
    $sexo           = $_POST["sexo"];
    $rfc            = $_POST["rfc"];
    $calle          = $_POST["calle"];
    $numero         = $_POST["numero"];
    $colonia        = $_POST["colonia"];
    $telefono       = $_POST["telefono"];
    $email          = $_POST["email"];
    $tipo_usuario   = $_POST["tipo_usuario"];
    $status         = $_POST["status"];
    $fecha_registro = $_POST["fecha_registro"];

    if (isset($_POST["editando"])) {
        // ACTUALIZAR
        $id_original = $_POST["id_original"];
        $sql = "UPDATE usuarios SET
                    id = '$id',
                    nombre = '$nombre',
                    ap_paterno = '$ap_paterno',
                    ap_materno = '$ap_materno',
                    edad = '$edad',
                    sexo = '$sexo',
                    rfc = '$rfc',
                    calle = '$calle',
                    numero = '$numero',
                    colonia = '$colonia',
                    telefono = '$telefono',
                    email = '$email',
                    tipo_usuario = '$tipo_usuario',
                    status = '$status',
                    fecha_registro = '$fecha_registro'
                WHERE id = '$id_original'";
        $conn->query($sql);
        header("Location: usuarios.php");
        exit();
    } else {
        // INSERTAR
        $sql = "INSERT INTO usuarios (id, nombre, ap_paterno, ap_materno, edad, sexo, rfc, calle, numero, colonia, telefono, email, tipo_usuario, status, fecha_registro)
                VALUES ('$id', '$nombre', '$ap_paterno', '$ap_materno', '$edad', '$sexo', '$rfc', '$calle', '$numero', '$colonia', '$telefono', '$email', '$tipo_usuario', '$status', '$fecha_registro')";
        $conn->query($sql);
        header("Location: usuarios.php");
        exit();
    }
}

// CARGAR DATOS PARA EDITAR
$editando = false;
$usuario  = null;
if (isset($_GET["editar"])) {
    $id_editar = $_GET["editar"];
    $res = $conn->query("SELECT * FROM usuarios WHERE id = '$id_editar'");
    if ($res && $res->num_rows > 0) {
        $usuario  = $res->fetch_assoc();
        $editando = true;
    }
}

// CONSULTAR TODOS
$resultado = $conn->query("SELECT * FROM usuarios");
if (!$resultado) {
    die("Error en la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; }

    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }
    th { background-color: #f2f2f2; }

    .btn {
        padding: 5px 10px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        text-decoration: none;
        display: inline-block;
    }
    .btn-editar   { background-color: #f0a500; color: white; }
    .btn-eliminar { background-color: #e53935; color: white; }
    .btn-guardar  { background-color: #43a047; color: white; padding: 8px 20px; }
    .btn-cancelar { background-color: #757575; color: white; padding: 8px 20px; text-decoration: none; display: inline-block; border-radius: 4px; }

    .form-box {
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        max-width: 500px;
    }
    .form-box input, .form-box select {
        width: 100%;
        padding: 6px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }
    .editando-banner {
        background: #fff3cd;
        border: 1px solid #f0a500;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 10px;
        font-weight: bold;
    }
</style>
</head>
<body>

<h1>Usuarios</h1>

<!-- FORMULARIO -->
<div class="form-box">
    <?php if ($editando): ?>
        <div class="editando-banner">✏️ Editando usuario: <?php echo $usuario["nombre"] . " " . $usuario["ap_paterno"]; ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php if ($editando): ?>
            <input type="hidden" name="editando" value="1">
            <input type="hidden" name="id_original" value="<?php echo $usuario["id"]; ?>">
        <?php endif; ?>

        Id:<br>
        <input type="text" name="id" value="<?php echo $editando ? $usuario['id'] : ''; ?>"><br>

        Nombre:<br>
        <input type="text" name="nombre"     placeholder="Nombres"          value="<?php echo $editando ? $usuario['nombre'] : ''; ?>">
        <input type="text" name="ap_paterno" placeholder="Apellido paterno" value="<?php echo $editando ? $usuario['ap_paterno'] : ''; ?>">
        <input type="text" name="ap_materno" placeholder="Apellido materno" value="<?php echo $editando ? $usuario['ap_materno'] : ''; ?>"><br>

        Edad:<br>
        <input type="number" name="edad" value="<?php echo $editando ? $usuario['edad'] : ''; ?>"><br>

        Sexo:<br>
        <select name="sexo">
            <option value="Masculino" <?php echo ($editando && $usuario['sexo'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
            <option value="Femenino"  <?php echo ($editando && $usuario['sexo'] == 'Femenino')  ? 'selected' : ''; ?>>Femenino</option>
        </select><br>

        RFC:<br>
        <input type="text" name="rfc" value="<?php echo $editando ? $usuario['rfc'] : ''; ?>"><br>

        Domicilio:<br>
        <input type="text" name="calle"   placeholder="Calle"   value="<?php echo $editando ? $usuario['calle'] : ''; ?>">
        <input type="text" name="numero"  placeholder="Número"  value="<?php echo $editando ? $usuario['numero'] : ''; ?>">
        <input type="text" name="colonia" placeholder="Colonia" value="<?php echo $editando ? $usuario['colonia'] : ''; ?>"><br>

        Teléfono:<br>
        <input type="text" name="telefono" value="<?php echo $editando ? $usuario['telefono'] : ''; ?>"><br>

        Email:<br>
        <input type="email" name="email" value="<?php echo $editando ? $usuario['email'] : ''; ?>"><br>

        Tipo de usuario:<br>
        <select name="tipo_usuario">
            <option value="Cajero"         <?php echo ($editando && $usuario['tipo_usuario'] == 'Cajero')        ? 'selected' : ''; ?>>Cajero</option>
            <option value="Administrador"  <?php echo ($editando && $usuario['tipo_usuario'] == 'Administrador') ? 'selected' : ''; ?>>Administrador</option>
            <option value="Cliente"        <?php echo ($editando && $usuario['tipo_usuario'] == 'Cliente')       ? 'selected' : ''; ?>>Cliente</option>
        </select><br>

        Status:<br>
        <select name="status">
            <option value="Activo"   <?php echo ($editando && $usuario['status'] == 'Activo')   ? 'selected' : ''; ?>>Activo</option>
            <option value="Inactivo" <?php echo ($editando && $usuario['status'] == 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
        </select><br>

        Fecha de registro:<br>
        <input type="date" name="fecha_registro" value="<?php echo $editando ? $usuario['fecha_registro'] : ''; ?>"><br>

        <button type="submit" class="btn btn-guardar">
            <?php echo $editando ? '💾 Actualizar' : '💾 Guardar'; ?>
        </button>
        <?php if ($editando): ?>
            <a href="usuarios.php" class="btn-cancelar">✖ Cancelar</a>
        <?php endif; ?>
    </form>
</div>

<!-- TABLA -->
<h2>Lista de usuarios</h2>
<table>
    <tr>
        <th>Id</th>
        <th>Nombre</th>
        <th>Ap. Paterno</th>
        <th>Ap. Materno</th>
        <th>Edad</th>
        <th>Sexo</th>
        <th>RFC</th>
        <th>Calle</th>
        <th>Número</th>
        <th>Colonia</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Tipo usuario</th>
        <th>Status</th>
        <th>Fecha registro</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila["id"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["ap_paterno"]; ?></td>
            <td><?php echo $fila["ap_materno"]; ?></td>
            <td><?php echo $fila["edad"]; ?></td>
            <td><?php echo $fila["sexo"]; ?></td>
            <td><?php echo $fila["rfc"]; ?></td>
            <td><?php echo $fila["calle"]; ?></td>
            <td><?php echo $fila["numero"]; ?></td>
            <td><?php echo $fila["colonia"]; ?></td>
            <td><?php echo $fila["telefono"]; ?></td>
            <td><?php echo $fila["email"]; ?></td>
            <td><?php echo $fila["tipo_usuario"]; ?></td>
            <td><?php echo $fila["status"]; ?></td>
            <td><?php echo $fila["fecha_registro"]; ?></td>
            <td>
                <a href="usuarios.php?editar=<?php echo $fila['id']; ?>" class="btn btn-editar">✏️ Editar</a>
                <a href="usuarios.php?eliminar=<?php echo $fila['id']; ?>" class="btn btn-eliminar"
                   onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">🗑️ Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
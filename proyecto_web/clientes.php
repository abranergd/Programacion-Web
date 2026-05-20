<?php
require_once 'conexion.php';
// Conexión: $conn = new mysqli(...) desde conexion.php

$msg     = '';
$msgType = '';
$edit    = null;

/* ══════════════  ELIMINAR  ══════════════ */
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $id   = (int)$_GET['del'];
    $stmt = $conn->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $msg = 'Cliente eliminado correctamente.';
        $msgType = 'success';
    } else {
        $msg = 'Error al eliminar el cliente.';
        $msgType = 'error';
    }
    $stmt->close();
}

/* ══════════════  CARGAR PARA EDITAR  ══════════════ */
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

/* ══════════════  CREAR / ACTUALIZAR  ══════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {

    $nombre                        = trim($_POST['nombre']                        ?? '');
    $apellido                      = trim($_POST['apellido']                      ?? '');
    $direccion                     = trim($_POST['direccion']                     ?? '');
    $ciudad                        = trim($_POST['ciudad']                        ?? '');
    $codigo_postal                 = trim($_POST['codigo_postal']                 ?? '');
    $telefono                      = trim($_POST['telefono']                      ?? '');
    $correo                        = trim($_POST['correo']                        ?? '');
    $fecha_nacimiento              = trim($_POST['fecha_nacimiento']              ?? '');
    $genero                        = trim($_POST['genero']                        ?? '');
    $estado_civil                  = trim($_POST['estado_civil']                  ?? '');
    $tipo_identificacion           = trim($_POST['tipo_identificacion']           ?? '');
    $nombre_contacto_emergencia    = trim($_POST['nombre_contacto_emergencia']    ?? '');
    $telefono_contacto_emergencia  = trim($_POST['telefono_contacto_emergencia']  ?? '');
    $relacion_contacto_emergencia  = trim($_POST['relacion_contacto_emergencia']  ?? '');
    $nombre_banco                  = trim($_POST['nombre_banco']                  ?? '');
    $numero_cuenta                 = trim($_POST['numero_cuenta']                 ?? '');
    $tipo_cuenta                   = trim($_POST['tipo_cuenta']                   ?? '');
    $nombre_titular_cuenta         = trim($_POST['nombre_titular_cuenta']         ?? '');
    $numero_identificacion_titular = trim($_POST['numero_identificacion_titular'] ?? '');
    $tipo_identificacion_titular   = trim($_POST['tipo_identificacion_titular']   ?? '');
    $nombre_conyuge                = trim($_POST['nombre_conyuge']                ?? '');
    $apellido_conyuge              = trim($_POST['apellido_conyuge']              ?? '');
    $fecha_nacimiento_conyuge      = trim($_POST['fecha_nacimiento_conyuge']      ?? '');
    $genero_conyuge                = trim($_POST['genero_conyuge']                ?? '');
    $status                        = (int)($_POST['status']                       ?? 1);

    if ($_POST['accion'] === 'crear') {
        $sql = "INSERT INTO clientes
                    (nombre, apellido, direccion, ciudad, codigo_postal, telefono, correo,
                     fecha_nacimiento, genero, estado_civil, tipo_identificacion,
                     nombre_contacto_emergencia, telefono_contacto_emergencia, relacion_contacto_emergencia,
                     nombre_banco, numero_cuenta, tipo_cuenta,
                     nombre_titular_cuenta, numero_identificacion_titular, tipo_identificacion_titular,
                     nombre_conyuge, apellido_conyuge, fecha_nacimiento_conyuge, genero_conyuge, status)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'ssssssssssssssssssssssssi',
            $nombre, $apellido, $direccion, $ciudad, $codigo_postal, $telefono, $correo,
            $fecha_nacimiento, $genero, $estado_civil, $tipo_identificacion,
            $nombre_contacto_emergencia, $telefono_contacto_emergencia, $relacion_contacto_emergencia,
            $nombre_banco, $numero_cuenta, $tipo_cuenta,
            $nombre_titular_cuenta, $numero_identificacion_titular, $tipo_identificacion_titular,
            $nombre_conyuge, $apellido_conyuge, $fecha_nacimiento_conyuge, $genero_conyuge,
            $status
        );

        if ($stmt->execute()) {
            $msg = 'Cliente registrado correctamente.';
            $msgType = 'success';
        } else {
            $msg = 'Error al registrar: ' . $conn->error;
            $msgType = 'error';
        }
        $stmt->close();

    } elseif ($_POST['accion'] === 'actualizar' && is_numeric($_POST['id'] ?? '')) {
        $id = (int)$_POST['id'];

        $sql = "UPDATE clientes SET
                    nombre=?, apellido=?, direccion=?, ciudad=?, codigo_postal=?,
                    telefono=?, correo=?, fecha_nacimiento=?, genero=?, estado_civil=?,
                    tipo_identificacion=?,
                    nombre_contacto_emergencia=?, telefono_contacto_emergencia=?, relacion_contacto_emergencia=?,
                    nombre_banco=?, numero_cuenta=?, tipo_cuenta=?,
                    nombre_titular_cuenta=?, numero_identificacion_titular=?, tipo_identificacion_titular=?,
                    nombre_conyuge=?, apellido_conyuge=?, fecha_nacimiento_conyuge=?, genero_conyuge=?,
                    status=?
                WHERE id=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'ssssssssssssssssssssssssii',
            $nombre, $apellido, $direccion, $ciudad, $codigo_postal, $telefono, $correo,
            $fecha_nacimiento, $genero, $estado_civil, $tipo_identificacion,
            $nombre_contacto_emergencia, $telefono_contacto_emergencia, $relacion_contacto_emergencia,
            $nombre_banco, $numero_cuenta, $tipo_cuenta,
            $nombre_titular_cuenta, $numero_identificacion_titular, $tipo_identificacion_titular,
            $nombre_conyuge, $apellido_conyuge, $fecha_nacimiento_conyuge, $genero_conyuge,
            $status, $id
        );

        if ($stmt->execute()) {
            $msg = 'Cliente actualizado correctamente.';
            $msgType = 'success';
            $edit = null;
        } else {
            $msg = 'Error al actualizar: ' . $conn->error;
            $msgType = 'error';
        }
        $stmt->close();
    }
}

/* ══════════════  LISTAR  ══════════════ */
$busqueda = trim($_GET['q'] ?? '');
if ($busqueda !== '') {
    $like = "%{$busqueda}%";
    $stmt = $conn->prepare(
        "SELECT * FROM clientes
         WHERE nombre LIKE ? OR apellido LIKE ? OR correo LIKE ? OR telefono LIKE ?
         ORDER BY fecha_registro DESC"
    );
    $stmt->bind_param('ssss', $like, $like, $like, $like);
    $stmt->execute();
    $clientes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $clientes = $conn->query("SELECT * FROM clientes ORDER BY fecha_registro DESC")
                     ->fetch_all(MYSQLI_ASSOC);
}

function v($arr, $key, $default = '') {
    return htmlspecialchars($arr[$key] ?? $default, ENT_QUOTES);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catálogo de Clientes</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: Arial, sans-serif;
    font-size: 13px;
    background: #fff;
    color: #000;
    padding: 10px 16px;
}

h2 {
    font-size: 15px;
    margin-bottom: 8px;
    font-weight: bold;
}

/* ── Mensajes ── */
.msg {
    padding: 6px 10px;
    margin-bottom: 10px;
    font-size: 12px;
    border: 1px solid;
}
.msg.success { background: #dff0d8; border-color: #3c763d; color: #3c763d; }
.msg.error   { background: #f2dede; border-color: #a94442; color: #a94442; }

/* ── Formulario ── */
.form-box {
    border: 1px solid #ccc;
    padding: 10px 14px;
    margin-bottom: 18px;
    background: #fafafa;
}
.form-box h2 { margin-bottom: 10px; }

.section-label {
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    color: #555;
    border-bottom: 1px solid #ccc;
    margin: 10px 0 8px;
    padding-bottom: 3px;
}

.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px 12px;
    margin-bottom: 6px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 160px;
    flex: 1 1 160px;
}

.field label {
    font-size: 11px;
    color: #333;
}

.field input,
.field select {
    border: 1px solid #999;
    padding: 3px 5px;
    font-size: 12px;
    font-family: Arial, sans-serif;
    background: #fff;
    height: 22px;
}

.field input:focus,
.field select:focus {
    outline: 1px solid #666;
}

/* ── Botones ── */
.btn-guardar {
    background: #5cb85c;
    color: #fff;
    border: 1px solid #4cae4c;
    padding: 4px 14px;
    font-size: 12px;
    cursor: pointer;
    margin-top: 10px;
    margin-right: 6px;
}
.btn-guardar:hover { background: #4cae4c; }

.btn-cancelar {
    background: #d9d9d9;
    color: #333;
    border: 1px solid #bbb;
    padding: 4px 14px;
    font-size: 12px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    margin-top: 10px;
}
.btn-cancelar:hover { background: #ccc; }

.btn-limpiar {
    background: #d9d9d9;
    color: #333;
    border: 1px solid #bbb;
    padding: 4px 14px;
    font-size: 12px;
    cursor: pointer;
    margin-top: 10px;
}

/* ── Búsqueda ── */
.search-bar {
    display: flex;
    gap: 6px;
    align-items: center;
    margin-bottom: 8px;
}
.search-bar input {
    border: 1px solid #999;
    padding: 3px 6px;
    font-size: 12px;
    height: 22px;
    width: 200px;
}
.btn-buscar {
    background: #337ab7;
    color: #fff;
    border: 1px solid #2e6da4;
    padding: 3px 10px;
    font-size: 12px;
    cursor: pointer;
    height: 22px;
}
.btn-buscar:hover { background: #286090; }
.btn-limpiar-search {
    background: #d9d9d9;
    color: #333;
    border: 1px solid #bbb;
    padding: 3px 10px;
    font-size: 12px;
    cursor: pointer;
    text-decoration: none;
    height: 22px;
    display: inline-flex;
    align-items: center;
}

/* ── Tabla ── */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
thead th {
    background: #333;
    color: #fff;
    padding: 5px 8px;
    text-align: left;
    font-weight: bold;
    white-space: nowrap;
    border: 1px solid #222;
}
tbody td {
    padding: 4px 8px;
    border: 1px solid #ddd;
    vertical-align: middle;
    white-space: nowrap;
}
tbody tr:nth-child(even) { background: #f5f5f5; }
tbody tr:hover { background: #eaf3fb; }

.badge {
    display: inline-block;
    padding: 1px 8px;
    border-radius: 3px;
    font-size: 11px;
    font-weight: bold;
}
.badge-on  { background: #5cb85c; color: #fff; }
.badge-off { background: #d9534f; color: #fff; }

.btn-edit {
    background: #f0ad4e;
    color: #fff;
    border: 1px solid #eea236;
    padding: 2px 8px;
    font-size: 11px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    margin-right: 3px;
}
.btn-edit:hover { background: #ec971f; }

.btn-del {
    background: #d9534f;
    color: #fff;
    border: 1px solid #d43f3a;
    padding: 2px 8px;
    font-size: 11px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
.btn-del:hover { background: #c9302c; }

.empty-msg {
    padding: 20px;
    text-align: center;
    color: #777;
    font-style: italic;
    border: 1px solid #ddd;
}
</style>
</head>
<body>

<?php if ($msg): ?>
<div class="msg <?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- ══════════  FORMULARIO  ══════════ -->
<div class="form-box">
    <h2><?= $edit ? 'Editar Cliente — ' . v($edit,'nombre') . ' ' . v($edit,'apellido') : 'Clientes' ?></h2>

    <form method="POST" action="clientes.php">
        <input type="hidden" name="accion" value="<?= $edit ? 'actualizar' : 'crear' ?>">
        <?php if ($edit): ?>
        <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
        <?php endif; ?>

        <!-- DATOS PERSONALES -->
        <div class="section-label">Datos personales</div>
        <div class="form-row">
            <div class="field">
                <label>Nombre:</label>
                <input type="text" name="nombre" required maxlength="100" value="<?= v($edit ?? [], 'nombre') ?>">
            </div>
            <div class="field">
                <label>Apellido:</label>
                <input type="text" name="apellido" required maxlength="100" value="<?= v($edit ?? [], 'apellido') ?>">
            </div>
            <div class="field">
                <label>Teléfono:</label>
                <input type="tel" name="telefono" required maxlength="20" value="<?= v($edit ?? [], 'telefono') ?>">
            </div>
            <div class="field">
                <label>Correo electrónico:</label>
                <input type="email" name="correo" required maxlength="150" value="<?= v($edit ?? [], 'correo') ?>">
            </div>
            <div class="field">
                <label>Fecha de nacimiento:</label>
                <input type="date" name="fecha_nacimiento" required value="<?= v($edit ?? [], 'fecha_nacimiento') ?>">
            </div>
            <div class="field">
                <label>Género:</label>
                <select name="genero" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach(['Masculino','Femenino','Otro'] as $g): ?>
                    <option value="<?= $g ?>" <?= (($edit['genero']??'') === $g ? 'selected' : '') ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Estado civil:</label>
                <select name="estado_civil" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach(['Soltero','Casado','Divorciado','Viudo','Unión libre'] as $ec): ?>
                    <option value="<?= $ec ?>" <?= (($edit['estado_civil']??'') === $ec ? 'selected' : '') ?>><?= $ec ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Tipo de identificación:</label>
                <select name="tipo_identificacion" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach(['Cédula','Pasaporte','Carné de extranjería','Otro'] as $ti): ?>
                    <option value="<?= $ti ?>" <?= (($edit['tipo_identificacion']??'') === $ti ? 'selected' : '') ?>><?= $ti ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="field" style="flex: 2 1 300px;">
                <label>Dirección:</label>
                <input type="text" name="direccion" required maxlength="255" value="<?= v($edit ?? [], 'direccion') ?>">
            </div>
            <div class="field">
                <label>Ciudad:</label>
                <input type="text" name="ciudad" required maxlength="100" value="<?= v($edit ?? [], 'ciudad') ?>">
            </div>
            <div class="field">
                <label>Código postal:</label>
                <input type="text" name="codigo_postal" required maxlength="20" value="<?= v($edit ?? [], 'codigo_postal') ?>">
            </div>
        </div>

        <!-- CONTACTO DE EMERGENCIA -->
        <div class="section-label">Contacto de emergencia</div>
        <div class="form-row">
            <div class="field">
                <label>Nombre del contacto:</label>
                <input type="text" name="nombre_contacto_emergencia" required maxlength="100" value="<?= v($edit ?? [], 'nombre_contacto_emergencia') ?>">
            </div>
            <div class="field">
                <label>Teléfono del contacto:</label>
                <input type="tel" name="telefono_contacto_emergencia" required maxlength="20" value="<?= v($edit ?? [], 'telefono_contacto_emergencia') ?>">
            </div>
            <div class="field">
                <label>Relación:</label>
                <input type="text" name="relacion_contacto_emergencia" required maxlength="50" placeholder="Ej: Hermano, Cónyuge…" value="<?= v($edit ?? [], 'relacion_contacto_emergencia') ?>">
            </div>
        </div>

        <!-- INFORMACIÓN BANCARIA -->
        <div class="section-label">Información bancaria</div>
        <div class="form-row">
            <div class="field">
                <label>Nombre del banco:</label>
                <input type="text" name="nombre_banco" required maxlength="100" value="<?= v($edit ?? [], 'nombre_banco') ?>">
            </div>
            <div class="field">
                <label>Número de cuenta:</label>
                <input type="text" name="numero_cuenta" required maxlength="50" value="<?= v($edit ?? [], 'numero_cuenta') ?>">
            </div>
            <div class="field">
                <label>Tipo de cuenta:</label>
                <select name="tipo_cuenta" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach(['Corriente','Ahorros'] as $tc): ?>
                    <option value="<?= $tc ?>" <?= (($edit['tipo_cuenta']??'') === $tc ? 'selected' : '') ?>><?= $tc ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Nombre del titular:</label>
                <input type="text" name="nombre_titular_cuenta" required maxlength="100" value="<?= v($edit ?? [], 'nombre_titular_cuenta') ?>">
            </div>
            <div class="field">
                <label>N° identificación titular:</label>
                <input type="text" name="numero_identificacion_titular" required maxlength="50" value="<?= v($edit ?? [], 'numero_identificacion_titular') ?>">
            </div>
            <div class="field">
                <label>Tipo identificación titular:</label>
                <select name="tipo_identificacion_titular" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach(['Cédula','Pasaporte','Carné de extranjería','Otro'] as $ti): ?>
                    <option value="<?= $ti ?>" <?= (($edit['tipo_identificacion_titular']??'') === $ti ? 'selected' : '') ?>><?= $ti ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- CÓNYUGE -->
        <div class="section-label">Datos del cónyuge</div>
        <div class="form-row">
            <div class="field">
                <label>Nombre del cónyuge:</label>
                <input type="text" name="nombre_conyuge" required maxlength="100" value="<?= v($edit ?? [], 'nombre_conyuge') ?>">
            </div>
            <div class="field">
                <label>Apellido del cónyuge:</label>
                <input type="text" name="apellido_conyuge" required maxlength="100" value="<?= v($edit ?? [], 'apellido_conyuge') ?>">
            </div>
            <div class="field">
                <label>Fecha de nacimiento:</label>
                <input type="date" name="fecha_nacimiento_conyuge" required value="<?= v($edit ?? [], 'fecha_nacimiento_conyuge') ?>">
            </div>
            <div class="field">
                <label>Género del cónyuge:</label>
                <select name="genero_conyuge" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach(['Masculino','Femenino','Otro'] as $g): ?>
                    <option value="<?= $g ?>" <?= (($edit['genero_conyuge']??'') === $g ? 'selected' : '') ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- STATUS -->
        <div class="section-label">Estado del registro</div>
        <div class="form-row">
            <div class="field" style="max-width: 160px;">
                <label>Status:</label>
                <select name="status" required>
                    <option value="1" <?= (($edit['status']??1) == 1 ? 'selected':'') ?>>Activo</option>
                    <option value="0" <?= (($edit['status']??1) == 0 ? 'selected':'') ?>>Inactivo</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn-guardar">Guardar</button>
        <?php if ($edit): ?>
            <a href="clientes.php" class="btn-cancelar">Cancelar</a>
        <?php else: ?>
            <button type="reset" class="btn-limpiar">Limpiar</button>
        <?php endif; ?>
    </form>
</div>

<!-- ══════════  TABLA  ══════════ -->
<h2>Lista de clientes</h2>

<form method="GET" action="clientes.php" class="search-bar">
    <input type="text" name="q" placeholder="Buscar nombre, correo…" value="<?= htmlspecialchars($busqueda) ?>">
    <button type="submit" class="btn-buscar">Buscar</button>
    <?php if ($busqueda): ?>
    <a href="clientes.php" class="btn-limpiar-search">Limpiar</a>
    <?php endif; ?>
</form>

<?php if (empty($clientes)): ?>
    <div class="empty-msg">No se encontraron clientes<?= $busqueda ? " para «{$busqueda}»" : '' ?>.</div>
<?php else: ?>
<div style="overflow-x:auto;">
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Ciudad</th>
            <th>Banco</th>
            <th>Status</th>
            <th>Fecha registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($clientes as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= v($c,'nombre') ?></td>
        <td><?= v($c,'apellido') ?></td>
        <td><?= v($c,'correo') ?></td>
        <td><?= v($c,'telefono') ?></td>
        <td><?= v($c,'ciudad') ?></td>
        <td><?= v($c,'nombre_banco') ?></td>
        <td>
            <span class="badge <?= $c['status'] ? 'badge-on' : 'badge-off' ?>">
                <?= $c['status'] ? 'Activo' : 'Inactivo' ?>
            </span>
        </td>
        <td><?= date('d/m/Y', strtotime($c['fecha_registro'])) ?></td>
        <td>
            <a href="clientes.php?edit=<?= $c['id'] ?>" class="btn-edit">Editar</a>
            <a href="clientes.php?del=<?= $c['id'] ?>" class="btn-del"
               onclick="return confirm('¿Eliminar a <?= v($c,'nombre') ?> <?= v($c,'apellido') ?>? Esta acción no se puede deshacer.')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

</body>
</html>
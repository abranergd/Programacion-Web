<?php
require_once 'conexion.php';
// Conexión: $conn = new mysqli(...) desde conexion.php

$msg     = '';
$msgType = '';
$edit    = null;

/* ══════════════  ELIMINAR  ══════════════ */
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $id   = (int)$_GET['del'];
    $stmt = $conn->prepare("DELETE FROM proveedores WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $msg     = 'Proveedor eliminado correctamente.';
        $msgType = 'success';
    } else {
        $msg     = 'Error al eliminar el proveedor.';
        $msgType = 'error';
    }
    $stmt->close();
}

/* ══════════════  CARGAR PARA EDITAR  ══════════════ */
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM proveedores WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

/* ══════════════  CREAR / ACTUALIZAR  ══════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {

    $nombre          = trim($_POST['nombre']          ?? '');
    $email           = trim($_POST['email']           ?? '');
    $telefono        = trim($_POST['telefono']        ?? '');
    $direccion       = trim($_POST['direccion']       ?? '');
    $nombre_legal    = trim($_POST['nombre_legal']    ?? '');
    $numero_registro = trim($_POST['numero_registro'] ?? '');
    $tipo_negocio    = trim($_POST['tipo_negocio']    ?? '');
    $ruc             = trim($_POST['ruc']             ?? '');
    $categoria       = trim($_POST['categoria']       ?? 'Productos');
    $terminos_pago   = trim($_POST['terminos_pago']   ?? 'Contado');
    $historial       = trim($_POST['historial']       ?? '');
    $notas           = trim($_POST['notas']           ?? '');
    $activo          = (int)($_POST['activo']         ?? 1);

    if ($_POST['accion'] === 'crear') {
        $sql = "INSERT INTO proveedores
                    (nombre, email, telefono, direccion, nombre_legal, numero_registro,
                     tipo_negocio, ruc, categoria, terminos_pago, historial, notas)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'ssssssssssss',
            $nombre, $email, $telefono, $direccion, $nombre_legal, $numero_registro,
            $tipo_negocio, $ruc, $categoria, $terminos_pago, $historial, $notas
        );

        if ($stmt->execute()) {
            $msg     = 'Proveedor registrado correctamente.';
            $msgType = 'success';
        } else {
            $msg     = 'Error al registrar: ' . $conn->error;
            $msgType = 'error';
        }
        $stmt->close();

    } elseif ($_POST['accion'] === 'actualizar' && is_numeric($_POST['id'] ?? '')) {
        $id = (int)$_POST['id'];

        $sql = "UPDATE proveedores SET
                    nombre=?, email=?, telefono=?, direccion=?, nombre_legal=?,
                    numero_registro=?, tipo_negocio=?, ruc=?, categoria=?,
                    terminos_pago=?, historial=?, notas=?, activo=?
                WHERE id=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'ssssssssssssii',
            $nombre, $email, $telefono, $direccion, $nombre_legal,
            $numero_registro, $tipo_negocio, $ruc, $categoria,
            $terminos_pago, $historial, $notas, $activo, $id
        );

        if ($stmt->execute()) {
            $msg     = 'Proveedor actualizado correctamente.';
            $msgType = 'success';
            $edit    = null;
        } else {
            $msg     = 'Error al actualizar: ' . $conn->error;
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
        "SELECT * FROM proveedores
         WHERE nombre LIKE ? OR email LIKE ? OR ruc LIKE ? OR telefono LIKE ?
         ORDER BY created_at DESC"
    );
    $stmt->bind_param('ssss', $like, $like, $like, $like);
    $stmt->execute();
    $proveedores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $proveedores = $conn->query("SELECT * FROM proveedores ORDER BY created_at DESC")
                        ->fetch_all(MYSQLI_ASSOC);
}

function v($arr, $key, $default = '') {
    return htmlspecialchars($arr[$key] ?? $default, ENT_QUOTES);
}

$tipos_negocio = ['Persona Natural','Sociedad Anónima','Compañía Limitada','Cooperativa','ONG','Otro'];
$categorias    = ['Productos','Servicios','Materiales','Tecnología','Logística','Consultoría','Otro'];
$terminos      = ['Contado','Crédito 15 días','Crédito 30 días','Crédito 45 días','Crédito 60 días','Crédito 90 días','Contra entrega','Anticipo 50%','Personalizado'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catálogo de Proveedores</title>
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
.field select,
.field textarea {
    border: 1px solid #999;
    padding: 3px 5px;
    font-size: 12px;
    font-family: Arial, sans-serif;
    background: #fff;
}

.field input,
.field select {
    height: 22px;
}

.field textarea {
    resize: vertical;
    min-height: 54px;
}

.field input:focus,
.field select:focus,
.field textarea:focus {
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
    <h2><?= $edit ? 'Editar Proveedor — ' . v($edit,'nombre') : 'Proveedores' ?></h2>

    <form method="POST" action="proveedores.php">
        <input type="hidden" name="accion" value="<?= $edit ? 'actualizar' : 'crear' ?>">
        <?php if ($edit): ?>
        <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
        <?php endif; ?>

        <!-- INFORMACIÓN PRINCIPAL -->
        <div class="section-label">Información principal</div>
        <div class="form-row">
            <div class="field">
                <label>Nombre: *</label>
                <input type="text" name="nombre" required maxlength="150" value="<?= v($edit ?? [], 'nombre') ?>">
            </div>
            <div class="field">
                <label>Nombre legal / Razón social:</label>
                <input type="text" name="nombre_legal" maxlength="200" value="<?= v($edit ?? [], 'nombre_legal') ?>">
            </div>
        </div>

        <!-- CONTACTO -->
        <div class="section-label">Contacto</div>
        <div class="form-row">
            <div class="field">
                <label>Correo electrónico: *</label>
                <input type="email" name="email" required maxlength="180" value="<?= v($edit ?? [], 'email') ?>">
            </div>
            <div class="field">
                <label>Teléfono:</label>
                <input type="tel" name="telefono" maxlength="30" value="<?= v($edit ?? [], 'telefono') ?>">
            </div>
            <div class="field" style="flex: 2 1 300px;">
                <label>Dirección:</label>
                <input type="text" name="direccion" maxlength="300" value="<?= v($edit ?? [], 'direccion') ?>">
            </div>
        </div>

        <!-- DATOS LEGALES -->
        <div class="section-label">Datos legales &amp; fiscales</div>
        <div class="form-row">
            <div class="field">
                <label>Tipo de negocio:</label>
                <select name="tipo_negocio">
                    <option value="">— Seleccionar —</option>
                    <?php foreach ($tipos_negocio as $tn): ?>
                    <option value="<?= $tn ?>" <?= (($edit['tipo_negocio'] ?? '') === $tn ? 'selected' : '') ?>><?= $tn ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Número de registro:</label>
                <input type="text" name="numero_registro" maxlength="80" value="<?= v($edit ?? [], 'numero_registro') ?>">
            </div>
            <div class="field">
                <label>RUC / ID fiscal:</label>
                <input type="text" name="ruc" maxlength="30" value="<?= v($edit ?? [], 'ruc') ?>">
            </div>
        </div>

        <!-- COMERCIAL -->
        <div class="section-label">Comercial</div>
        <div class="form-row">
            <div class="field">
                <label>Categoría:</label>
                <select name="categoria">
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat ?>" <?= (($edit['categoria'] ?? 'Productos') === $cat ? 'selected' : '') ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Términos de pago:</label>
                <select name="terminos_pago">
                    <?php foreach ($terminos as $tp): ?>
                    <option value="<?= $tp ?>" <?= (($edit['terminos_pago'] ?? 'Contado') === $tp ? 'selected' : '') ?>><?= $tp ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- HISTORIAL & NOTAS -->
        <div class="section-label">Historial &amp; notas</div>
        <div class="form-row">
            <div class="field" style="flex: 2 1 300px;">
                <label>Historial de transacciones:</label>
                <textarea name="historial"><?= v($edit ?? [], 'historial') ?></textarea>
            </div>
            <div class="field" style="flex: 2 1 300px;">
                <label>Notas adicionales:</label>
                <textarea name="notas"><?= v($edit ?? [], 'notas') ?></textarea>
            </div>
        </div>

        <!-- ESTADO -->
        <?php if ($edit): ?>
        <div class="section-label">Estado del registro</div>
        <div class="form-row">
            <div class="field" style="max-width: 160px;">
                <label>Activo:</label>
                <select name="activo">
                    <option value="1" <?= (($edit['activo'] ?? 1) == 1 ? 'selected' : '') ?>>Activo</option>
                    <option value="0" <?= (($edit['activo'] ?? 1) == 0 ? 'selected' : '') ?>>Inactivo</option>
                </select>
            </div>
        </div>
        <?php endif; ?>

        <button type="submit" class="btn-guardar">Guardar</button>
        <?php if ($edit): ?>
            <a href="proveedores.php" class="btn-cancelar">Cancelar</a>
        <?php else: ?>
            <button type="reset" class="btn-limpiar">Limpiar</button>
        <?php endif; ?>
    </form>
</div>

<!-- ══════════  TABLA  ══════════ -->
<h2>Lista de proveedores</h2>

<form method="GET" action="proveedores.php" class="search-bar">
    <input type="text" name="q" placeholder="Buscar nombre, email, RUC…" value="<?= htmlspecialchars($busqueda) ?>">
    <button type="submit" class="btn-buscar">Buscar</button>
    <?php if ($busqueda): ?>
    <a href="proveedores.php" class="btn-limpiar-search">Limpiar</a>
    <?php endif; ?>
</form>

<?php if (empty($proveedores)): ?>
    <div class="empty-msg">No se encontraron proveedores<?= $busqueda ? " para «{$busqueda}»" : '' ?>.</div>
<?php else: ?>
<div style="overflow-x:auto;">
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Categoría</th>
            <th>Términos de pago</th>
            <th>RUC</th>
            <th>Estado</th>
            <th>Fecha registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($proveedores as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= v($p,'nombre') ?></td>
        <td><?= v($p,'email') ?></td>
        <td><?= v($p,'telefono') ?></td>
        <td><?= v($p,'categoria') ?></td>
        <td><?= v($p,'terminos_pago') ?></td>
        <td><?= v($p,'ruc') ?></td>
        <td>
            <span class="badge <?= $p['activo'] ? 'badge-on' : 'badge-off' ?>">
                <?= $p['activo'] ? 'Activo' : 'Inactivo' ?>
            </span>
        </td>
        <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
        <td>
            <a href="proveedores.php?edit=<?= $p['id'] ?>" class="btn-edit">Editar</a>
            <a href="proveedores.php?del=<?= $p['id'] ?>" class="btn-del"
               onclick="return confirm('¿Eliminar a <?= v($p,'nombre') ?>? Esta acción no se puede deshacer.')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

</body>
</html>
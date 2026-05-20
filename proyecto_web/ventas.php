<?php
require_once 'conexion.php';

$msg     = '';
$msgType = '';
$edit    = null;

/* ══════════════  ELIMINAR  ══════════════ */
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $id   = (int)$_GET['del'];
    $stmt = $conn->prepare("DELETE FROM ventas WHERE id_venta = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $msg     = 'Venta eliminada correctamente.';
        $msgType = 'success';
    } else {
        $msg     = 'Error al eliminar la venta.';
        $msgType = 'error';
    }
    $stmt->close();
}

/* ══════════════  CARGAR PARA EDITAR  ══════════════ */
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM ventas WHERE id_venta = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

/* ══════════════  CREAR / ACTUALIZAR  ══════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {

    $id_cliente    = (int)($_POST['id_cliente']    ?? 0);
    $id_producto   = (int)($_POST['id_producto']   ?? 0);
    $cantidad      = (int)($_POST['cantidad']      ?? 1);
    $precio_unitario = (float)($_POST['precio_unitario'] ?? 0);
    $total         = $cantidad * $precio_unitario;
    $metodo_pago   = trim($_POST['metodo_pago']   ?? '');
    $notas         = trim($_POST['notas']          ?? '');
    $estado        = trim($_POST['status']         ?? 'Completada');
    $fecha_venta   = trim($_POST['fecha_venta']    ?? '');

    if ($_POST['accion'] === 'crear') {
        $sql = "INSERT INTO ventas
                    (id_cliente, id_producto, cantidad, precio_unitario, total,
                     metodo_pago, notas, estado, fecha_venta)
                VALUES (?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'iiiddssss',
            $id_cliente, $id_producto, $cantidad, $precio_unitario, $total,
            $metodo_pago, $notas, $estado, $fecha_venta
        );
        if ($stmt->execute()) {
            $msg     = 'Venta registrada correctamente.';
            $msgType = 'success';
        } else {
            $msg     = 'Error al registrar: ' . $conn->error;
            $msgType = 'error';
        }
        $stmt->close();

    } elseif ($_POST['accion'] === 'actualizar' && is_numeric($_POST['id_venta'] ?? '')) {
        $id_venta = (int)$_POST['id_venta'];
        $sql = "UPDATE ventas SET
                    id_cliente=?, id_producto=?, cantidad=?, precio_unitario=?, total=?,
                    metodo_pago=?, notas=?, estado=?, fecha_venta=?
                WHERE id_venta=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'iiiddssssi',
            $id_cliente, $id_producto, $cantidad, $precio_unitario, $total,
            $metodo_pago, $notas, $status, $fecha_venta, $id_venta
        );
        if ($stmt->execute()) {
            $msg     = 'Venta actualizada correctamente.';
            $msgType = 'success';
            $edit    = null;
        } else {
            $msg     = 'Error al actualizar: ' . $conn->error;
            $msgType = 'error';
        }
        $stmt->close();
    }
}

/* ══════════════  CATÁLOGOS PARA SELECTS  ══════════════ */
$clientes  = $conn->query("SELECT id, nombre, apellido FROM clientes  ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
$productos = $conn->query("SELECT id_producto, nombre, precio FROM productos ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);

/* ══════════════  LISTAR  ══════════════ */
$busqueda = trim($_GET['q'] ?? '');
if ($busqueda !== '') {
    $like = "%{$busqueda}%";
    $stmt = $conn->prepare(
        "SELECT v.*, 
                CONCAT(c.nombre,' ',c.apellido) AS cliente_nombre,
                p.nombre AS producto_nombre
         FROM ventas v
         LEFT JOIN clientes  c ON c.id          = v.id_cliente
         LEFT JOIN productos p ON p.id_producto = v.id_producto
         WHERE c.nombre LIKE ? OR c.apellido LIKE ? OR p.nombre LIKE ? OR v.estado LIKE ?
         ORDER BY v.fecha_venta DESC"
    );
    $stmt->bind_param('ssss', $like, $like, $like, $like);
    $stmt->execute();
    $ventas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $ventas = $conn->query(
        "SELECT v.*,
                CONCAT(c.nombre,' ',c.apellido) AS cliente_nombre,
                p.nombre AS producto_nombre
         FROM ventas v
         LEFT JOIN clientes  c ON c.id          = v.id_cliente
         LEFT JOIN productos p ON p.id_producto = v.id_producto
         ORDER BY v.fecha_venta DESC"
    )->fetch_all(MYSQLI_ASSOC);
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
<title>Ventas</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: Arial, sans-serif;
    font-size: 13px;
    background: #fff;
    color: #000;
    padding: 10px 16px;
}

h1 { font-size: 18px; margin-bottom: 12px; font-weight: bold; }
h2 { font-size: 15px; margin: 16px 0 8px; font-weight: bold; }

.msg {
    padding: 8px 12px;
    border-radius: 4px;
    margin-bottom: 10px;
    font-size: 13px;
}
.msg.success { background: #e6f4ea; border: 1px solid #43a047; color: #2e7d32; }
.msg.error   { background: #fdecea; border: 1px solid #e53935; color: #c62828; }

/* Formulario */
.form-box {
    border: 1px solid #ccc;
    border-radius: 6px;
    padding: 14px;
    max-width: 700px;
    background: #fafafa;
    margin-bottom: 20px;
}
.section-label {
    font-weight: bold;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #555;
    border-bottom: 1px solid #ddd;
    padding-bottom: 4px;
    margin: 12px 0 8px;
}
.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 6px;
}
.field {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-width: 160px;
}
.field label { font-size: 12px; margin-bottom: 3px; }
.field input,
.field select,
.field textarea {
    padding: 5px 7px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 13px;
    width: 100%;
}
.field textarea { resize: vertical; min-height: 60px; }

/* Totalizador automático */
#resumen-total {
    background: #e8f5e9;
    border: 1px solid #a5d6a7;
    border-radius: 4px;
    padding: 6px 10px;
    font-size: 13px;
    margin-top: 8px;
    display: inline-block;
}

/* Botones formulario */
.btn-guardar  { background:#43a047; color:#fff; border:none; border-radius:4px; padding:7px 18px; cursor:pointer; font-size:13px; }
.btn-limpiar  { background:#757575; color:#fff; border:none; border-radius:4px; padding:7px 14px; cursor:pointer; font-size:13px; margin-left:6px; }
.btn-cancelar { background:#757575; color:#fff; border-radius:4px; padding:7px 14px; text-decoration:none; font-size:13px; margin-left:6px; display:inline-block; }

/* Tabla */
table { border-collapse:collapse; width:100%; margin-top:8px; }
th, td { border:1px solid #ccc; padding:6px 8px; text-align:center; font-size:12px; }
th { background:#f2f2f2; font-weight:bold; }
tr:hover td { background:#fafafa; }

.badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: bold;
}
.badge-completada  { background:#c8e6c9; color:#2e7d32; }
.badge-pendiente   { background:#fff9c4; color:#f57f17; }
.badge-cancelada   { background:#ffcdd2; color:#c62828; }

/* Acciones tabla */
.btn-edit { background:#f0a500; color:#fff; border:none; border-radius:4px; padding:4px 9px; cursor:pointer; font-size:12px; text-decoration:none; margin-right:3px; }
.btn-del  { background:#e53935; color:#fff; border:none; border-radius:4px; padding:4px 9px; cursor:pointer; font-size:12px; text-decoration:none; }

/* Búsqueda */
.search-bar { display:flex; gap:8px; align-items:center; margin-bottom:8px; flex-wrap:wrap; }
.search-bar input { padding:5px 8px; border:1px solid #ccc; border-radius:4px; font-size:13px; flex:1; min-width:200px; }
.btn-buscar       { background:#1976d2; color:#fff; border:none; border-radius:4px; padding:5px 12px; cursor:pointer; font-size:13px; }
.btn-limpiar-search { background:#757575; color:#fff; border-radius:4px; padding:5px 10px; text-decoration:none; font-size:13px; }

.empty-msg { color:#777; padding:14px 0; font-size:13px; }
</style>
</head>
<body>

<h1>Ventas</h1>

<?php if ($msg): ?>
    <div class="msg <?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- ══════════  FORMULARIO  ══════════ -->
<div class="form-box">
    <form method="POST" id="form-venta">
        <?php if ($edit): ?>
            <input type="hidden" name="accion"    value="actualizar">
            <input type="hidden" name="id_venta"  value="<?= $edit['id_venta'] ?>">
            <div class="msg success">✏️ Editando venta #<?= $edit['id_venta'] ?></div>
        <?php else: ?>
            <input type="hidden" name="accion" value="crear">
        <?php endif; ?>

        <!-- Cliente y Producto -->
        <div class="section-label">Datos de la venta</div>
        <div class="form-row">
            <div class="field">
                <label>Cliente:</label>
                <select name="id_cliente" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= (($edit['id_cliente'] ?? '') == $c['id'] ? 'selected' : '') ?>>
                        <?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Producto:</label>
                <select name="id_producto" id="sel-producto" required onchange="actualizarPrecio()">
                    <option value="" data-precio="0">— Seleccionar —</option>
                    <?php foreach ($productos as $p): ?>
                    <option value="<?= $p['id_producto'] ?>"
                            data-precio="<?= $p['precio'] ?>"
                        <?= (($edit['id_producto'] ?? '') == $p['id_producto'] ? 'selected' : '') ?>>
                        <?= htmlspecialchars($p['nombre']) ?> — $<?= number_format((float)$p['precio'], 2) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Cantidad, precio, total -->
        <div class="form-row">
            <div class="field" style="max-width:120px;">
                <label>Cantidad:</label>
                <input type="number" name="cantidad" id="inp-cantidad" min="1"
                       value="<?= v($edit ?? [], 'cantidad', '1') ?>"
                       required onchange="calcularTotal()" oninput="calcularTotal()">
            </div>
            <div class="field" style="max-width:150px;">
                <label>Precio unitario ($):</label>
                <input type="number" name="precio_unitario" id="inp-precio" step="0.01" min="0"
                       value="<?= v($edit ?? [], 'precio_unitario', '0.00') ?>"
                       required onchange="calcularTotal()" oninput="calcularTotal()">
            </div>
            <div class="field" style="max-width:160px; justify-content:flex-end;">
                <label>&nbsp;</label>
                <span id="resumen-total">Total: $0.00</span>
            </div>
        </div>

        <!-- Método de pago, fecha, status -->
        <div class="section-label">Pago y estado</div>
        <div class="form-row">
            <div class="field">
                <label>Método de pago:</label>
                <select name="metodo_pago" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach (['Efectivo','Tarjeta de crédito','Tarjeta de débito','Transferencia','Cheque','Otro'] as $mp): ?>
                    <option value="<?= $mp ?>"
                        <?= (($edit['metodo_pago'] ?? '') === $mp ? 'selected' : '') ?>>
                        <?= $mp ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Fecha de venta:</label>
                <input type="date" name="fecha_venta" required
                       value="<?= v($edit ?? [], 'fecha_venta', date('Y-m-d')) ?>">
            </div>
            <div class="field">
                <label>Status:</label>
                <select name="status" required>
                    <?php foreach (['Completada','Pendiente','Cancelada'] as $st): ?>
                    <option value="<?= $st ?>"
                        <?= (($edit['estado'] ?? 'Completada') === $st ? 'selected' : '') ?>>
                        <?= $st ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Notas -->
        <div class="section-label">Notas adicionales</div>
        <div class="form-row">
            <div class="field" style="min-width:100%;">
                <label>Notas:</label>
                <textarea name="notas" maxlength="500" placeholder="Observaciones sobre la venta…"><?= v($edit ?? [], 'notas') ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn-guardar">
            <?= $edit ? '💾 Actualizar' : '💾 Guardar' ?>
        </button>
        <?php if ($edit): ?>
            <a href="ventas.php" class="btn-cancelar">✖ Cancelar</a>
        <?php else: ?>
            <button type="reset" class="btn-limpiar" onclick="document.getElementById('resumen-total').textContent='Total: $0.00'">Limpiar</button>
        <?php endif; ?>
    </form>
</div>

<!-- ══════════  TABLA  ══════════ -->
<h2>Lista de ventas</h2>

<form method="GET" action="ventas.php" class="search-bar">
    <input type="text" name="q" placeholder="Buscar cliente, producto, status…"
           value="<?= htmlspecialchars($busqueda) ?>">
    <button type="submit" class="btn-buscar">Buscar</button>
    <?php if ($busqueda): ?>
    <a href="ventas.php" class="btn-limpiar-search">Limpiar</a>
    <?php endif; ?>
</form>

<?php if (empty($ventas)): ?>
    <div class="empty-msg">No se encontraron ventas<?= $busqueda ? " para «{$busqueda}»" : '' ?>.</div>
<?php else: ?>
<div style="overflow-x:auto;">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio unit.</th>
            <th>Total</th>
            <th>Método pago</th>
            <th>Status</th>
            <th>Fecha venta</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ventas as $row): ?>
    <?php
        $badgeClass = match($row['estado']) {
            'Completada' => 'badge-completada',
            'Pendiente'  => 'badge-pendiente',
            default      => 'badge-cancelada',
        };
    ?>
    <tr>
        <td><?= $row['id_venta'] ?></td>
        <td><?= htmlspecialchars($row['cliente_nombre']) ?></td>
        <td><?= htmlspecialchars($row['producto_nombre']) ?></td>
        <td><?= $row['cantidad'] ?></td>
        <td>$<?= number_format((float)$row['precio_unitario'], 2) ?></td>
        <td>$<?= number_format((float)$row['total'], 2) ?></td>
        <td><?= v($row, 'metodo_pago') ?></td>
        <td><span class="badge <?= $badgeClass ?>"><?= v($row,'estado') ?></span></td>
        <td><?= date('d/m/Y', strtotime($row['fecha_venta'])) ?></td>
        <td>
            <a href="ventas.php?edit=<?= $row['id_venta'] ?>" class="btn-edit">✏️ Editar</a>
            <a href="ventas.php?del=<?= $row['id_venta'] ?>" class="btn-del"
               onclick="return confirm('¿Eliminar la venta #<?= $row['id_venta'] ?>? Esta acción no se puede deshacer.')">🗑️ Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<script>
// Precios de los productos indexados por id
const precios = {
    <?php foreach ($productos as $p): ?>
    <?= $p['id_producto'] ?>: <?= $p['precio'] ?>,
    <?php endforeach; ?>
};

function actualizarPrecio() {
    const sel = document.getElementById('sel-producto');
    const id  = parseInt(sel.value);
    const inp = document.getElementById('inp-precio');
    if (id && precios[id] !== undefined) {
        inp.value = precios[id].toFixed(2);
    }
    calcularTotal();
}

function calcularTotal() {
    const cant   = parseFloat(document.getElementById('inp-cantidad').value) || 0;
    const precio = parseFloat(document.getElementById('inp-precio').value)   || 0;
    document.getElementById('resumen-total').textContent =
        'Total: $' + (cant * precio).toFixed(2);
}

// Inicializar al cargar (modo edición)
window.addEventListener('load', calcularTotal);
</script>

</body>
</html>
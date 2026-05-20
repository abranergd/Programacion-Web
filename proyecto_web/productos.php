<?php
require_once 'conexion.php';

$msg     = '';
$msgType = '';
$edit    = null;

// Carpeta para imágenes
$uploadDir = 'images/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

/* ══════════════  ELIMINAR  ══════════════ */
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $id_producto   = (int)$_GET['del'];
    // Obtener imagen para borrarla del disco
    $stmt = $conn->prepare("SELECT imagen FROM productos WHERE id_producto = ?");
    $stmt->bind_param('i', $_id_producto);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM productos WHERE id_producto = ?");
    $stmt->bind_param('i', $id_producto);
    if ($stmt->execute()) {
        if (!empty($row['imagen']) && file_exists($uploadDir . $row['imagen'])) {
            unlink($uploadDir . $row['imagen']);
        }
        $msg = 'Producto eliminado correctamente.';
        $msgType = 'success';
    } else {
        $msg = 'Error al eliminar el producto.';
        $msgType = 'error';
    }
    $stmt->close();
}

/* ══════════════  CARGAR PARA EDITAR  ══════════════ */
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id_producto   = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM productos WHERE id_producto = ?");
    $stmt->bind_param('i', $id_producto);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

/* ══════════════  CREAR / ACTUALIZAR  ══════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {

    $nombre                       = trim($_POST['nombre']                       ?? '');
    $descripcion                  = trim($_POST['descripcion']                  ?? '');
    $precio                       = (float)($_POST['precio']                    ?? 0);
    $categoria                    = trim($_POST['categoria']                    ?? '');
    // Puntos 6–16
    $etiquetas                    = trim($_POST['etiquetas']                    ?? '');
    $especificaciones_tecnicas    = trim($_POST['especificaciones_tecnicas']    ?? '');
    $info_garantia_devolucion     = trim($_POST['info_garantia_devolucion']     ?? '');
    $info_envio                   = trim($_POST['info_envio']                   ?? '');
    $info_almacenamiento          = trim($_POST['info_almacenamiento']          ?? '');
    $info_uso                     = trim($_POST['info_uso']                     ?? '');
    $info_mantenimiento           = trim($_POST['info_mantenimiento']           ?? '');
    $info_desmontaje              = trim($_POST['info_desmontaje']              ?? '');
    $info_reciclaje               = trim($_POST['info_reciclaje']               ?? '');
    $info_cumplimiento_normas     = trim($_POST['info_cumplimiento_normas']     ?? '');
    $hist_ventas                  = trim($_POST['hist_ventas']                  ?? '');
    // Puntos 17–29
    $hist_calificaciones_opiniones= trim($_POST['hist_calificaciones_opiniones']?? '');
    $hist_garantias_devoluciones  = trim($_POST['hist_garantias_devoluciones']  ?? '');
    $hist_envios                  = trim($_POST['hist_envios']                  ?? '');
    $hist_almacenamiento          = trim($_POST['hist_almacenamiento']          ?? '');
    $hist_uso                     = trim($_POST['hist_uso']                     ?? '');
    $hist_mantenimiento           = trim($_POST['hist_mantenimiento']           ?? '');
    $hist_desmontaje              = trim($_POST['hist_desmontaje']              ?? '');
    $hist_reciclaje               = trim($_POST['hist_reciclaje']               ?? '');
    $hist_cumplimiento_normas     = trim($_POST['hist_cumplimiento_normas']     ?? '');
    $hist_colab_proveedores       = trim($_POST['hist_colab_proveedores']       ?? '');
    $hist_colab_distribuidores    = trim($_POST['hist_colab_distribuidores']    ?? '');
    $hist_colab_clientes          = trim($_POST['hist_colab_clientes']          ?? '');
    $hist_colab_organizaciones    = trim($_POST['hist_colab_organizaciones']    ?? '');
    $status                       = (int)($_POST['status']                      ?? 1);

    // ── Manejo de imagen ──
    $imagen = trim($_POST['imagen_actual'] ?? '');
    if (!empty($_FILES['imagen']['name'])) {
        $ext       = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $allowed   = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $newName = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $newName)) {
                // Borrar imagen anterior si existe
                if (!empty($imagen) && file_exists($uploadDir . $imagen)) unlink($uploadDir . $imagen);
                $imagen = $newName;
            }
        } else {
            $msg = 'Formato de imagen no permitido. Use JPG, PNG, GIF o WEBP.';
            $msgType = 'error';
        }
    }

    if ($msgType !== 'error') {
        if ($_POST['accion'] === 'crear') {
            $sql = "INSERT INTO productos
                        (nombre, descripcion, imagen, precio, categoria,
                         etiquetas, especificaciones_tecnicas,
                         info_garantia_devolucion, info_envio, info_almacenamiento,
                         info_uso, info_mantenimiento, info_desmontaje,
                         info_reciclaje, info_cumplimiento_normas, hist_ventas,
                         hist_calificaciones_opiniones, hist_garantias_devoluciones,
                         hist_envios, hist_almacenamiento, hist_uso, hist_mantenimiento,
                         hist_desmontaje, hist_reciclaje, hist_cumplimiento_normas,
                         hist_colab_proveedores, hist_colab_distribuidores,
                         hist_colab_clientes, hist_colab_organizaciones, status)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                'sssdsssssssssssssssssssssssssi',
                $nombre, $descripcion, $imagen, $precio, $categoria,
                $etiquetas, $especificaciones_tecnicas,
                $info_garantia_devolucion, $info_envio, $info_almacenamiento,
                $info_uso, $info_mantenimiento, $info_desmontaje,
                $info_reciclaje, $info_cumplimiento_normas, $hist_ventas,
                $hist_calificaciones_opiniones, $hist_garantias_devoluciones,
                $hist_envios, $hist_almacenamiento, $hist_uso, $hist_mantenimiento,
                $hist_desmontaje, $hist_reciclaje, $hist_cumplimiento_normas,
                $hist_colab_proveedores, $hist_colab_distribuidores,
                $hist_colab_clientes, $hist_colab_organizaciones, $status
            );
            if ($stmt->execute()) {
                $msg = 'Producto registrado correctamente.';
                $msgType = 'success';
            } else {
                $msg = 'Error al registrar: ' . $conn->error;
                $msgType = 'error';
            }
            $stmt->close();

        } elseif ($_POST['accion'] === 'actualizar' && is_numeric($_POST['id_producto'] ?? '')) {
            $id_producto = (int)$_POST['id_producto'];
            $sql = "UPDATE productos SET
                        nombre=?, descripcion=?, imagen=?, precio=?, categoria=?,
                        etiquetas=?, especificaciones_tecnicas=?,
                        info_garantia_devolucion=?, info_envio=?, info_almacenamiento=?,
                        info_uso=?, info_mantenimiento=?, info_desmontaje=?,
                        info_reciclaje=?, info_cumplimiento_normas=?, hist_ventas=?,
                        hist_calificaciones_opiniones=?, hist_garantias_devoluciones=?,
                        hist_envios=?, hist_almacenamiento=?, hist_uso=?, hist_mantenimiento=?,
                        hist_desmontaje=?, hist_reciclaje=?, hist_cumplimiento_normas=?,
                        hist_colab_proveedores=?, hist_colab_distribuidores=?,
                        hist_colab_clientes=?, hist_colab_organizaciones=?, status=?
                    WHERE id_producto=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                'sssdsssssssssssssssssssssssssi' . 'i',
                $nombre, $descripcion, $imagen, $precio, $categoria,
                $etiquetas, $especificaciones_tecnicas,
                $info_garantia_devolucion, $info_envio, $info_almacenamiento,
                $info_uso, $info_mantenimiento, $info_desmontaje,
                $info_reciclaje, $info_cumplimiento_normas, $hist_ventas,
                $hist_calificaciones_opiniones, $hist_garantias_devoluciones,
                $hist_envios, $hist_almacenamiento, $hist_uso, $hist_mantenimiento,
                $hist_desmontaje, $hist_reciclaje, $hist_cumplimiento_normas,
                $hist_colab_proveedores, $hist_colab_distribuidores,
                $hist_colab_clientes, $hist_colab_organizaciones, $status, $id
            );
            if ($stmt->execute()) {
                $msg = 'Producto actualizado correctamente.';
                $msgType = 'success';
                $edit = null;
            } else {
                $msg = 'Error al actualizar: ' . $conn->error;
                $msgType = 'error';
            }
            $stmt->close();
        }
    }
}

/* ══════════════  LISTAR  ══════════════ */
$busqueda = trim($_GET['q'] ?? '');
if ($busqueda !== '') {
    $like = "%{$busqueda}%";
    $stmt = $conn->prepare(
        "SELECT * FROM productos
         WHERE nombre LIKE ? OR categoria LIKE ? OR descripcion LIKE ?
         ORDER BY fecha_registro DESC"
    );
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $productos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $productos = $conn->query("SELECT * FROM productos ORDER BY fecha_registro DESC")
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
<title>Catálogo de Productos</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: Arial, sans-serif;
    font-size: 13px;
    background: #fff;
    color: #000;
    padding: 10px 16px;
}

h2 { font-size: 15px; margin-bottom: 8px; font-weight: bold; }

.msg { padding: 6px 10px; margin-bottom: 10px; font-size: 12px; border: 1px solid; }
.msg.success { background: #dff0d8; border-color: #3c763d; color: #3c763d; }
.msg.error   { background: #f2dede; border-color: #a94442; color: #a94442; }

.form-box { border: 1px solid #ccc; padding: 10px 14px; margin-bottom: 18px; background: #fafafa; }
.form-box h2 { margin-bottom: 10px; }

.section-label {
    font-size: 11px; font-weight: bold; text-transform: uppercase;
    color: #555; border-bottom: 1px solid #ccc;
    margin: 10px 0 8px; padding-bottom: 3px;
}

.form-row { display: flex; flex-wrap: wrap; gap: 6px 12px; margin-bottom: 6px; }

.field { display: flex; flex-direction: column; gap: 2px; min-width: 160px; flex: 1 1 160px; }
.field label { font-size: 11px; color: #333; }

.field input,
.field select,
.field textarea {
    border: 1px solid #999; padding: 3px 5px;
    font-size: 12px; font-family: Arial, sans-serif; background: #fff;
}
.field input, .field select { height: 22px; }
.field textarea { height: 60px; resize: vertical; }
.field input:focus, .field select:focus, .field textarea:focus { outline: 1px solid #666; }

.field-full { flex: 1 1 100%; }

.thumb { margin-top: 4px; border: 1px solid #ccc; max-height: 60px; max-width: 120px; display: block; }

.btn-guardar {
    background: #5cb85c; color: #fff; border: 1px solid #4cae4c;
    padding: 4px 14px; font-size: 12px; cursor: pointer;
    margin-top: 10px; margin-right: 6px;
}
.btn-guardar:hover { background: #4cae4c; }

.btn-cancelar {
    background: #d9d9d9; color: #333; border: 1px solid #bbb;
    padding: 4px 14px; font-size: 12px; cursor: pointer;
    text-decoration: none; display: inline-block; margin-top: 10px;
}
.btn-cancelar:hover { background: #ccc; }

.btn-limpiar {
    background: #d9d9d9; color: #333; border: 1px solid #bbb;
    padding: 4px 14px; font-size: 12px; cursor: pointer; margin-top: 10px;
}

.search-bar { display: flex; gap: 6px; align-items: center; margin-bottom: 8px; }
.search-bar input {
    border: 1px solid #999; padding: 3px 6px;
    font-size: 12px; height: 22px; width: 200px;
}
.btn-buscar {
    background: #337ab7; color: #fff; border: 1px solid #2e6da4;
    padding: 3px 10px; font-size: 12px; cursor: pointer; height: 22px;
}
.btn-buscar:hover { background: #286090; }
.btn-limpiar-search {
    background: #d9d9d9; color: #333; border: 1px solid #bbb;
    padding: 3px 10px; font-size: 12px; cursor: pointer;
    text-decoration: none; height: 22px; display: inline-flex; align-items: center;
}

table { width: 100%; border-collapse: collapse; font-size: 12px; }
thead th {
    background: #333; color: #fff; padding: 5px 8px;
    text-align: left; font-weight: bold; white-space: nowrap; border: 1px solid #222;
}
tbody td { padding: 4px 8px; border: 1px solid #ddd; vertical-align: middle; white-space: nowrap; }
tbody tr:nth-child(even) { background: #f5f5f5; }
tbody tr:hover { background: #eaf3fb; }

.badge { display: inline-block; padding: 1px 8px; border-radius: 3px; font-size: 11px; font-weight: bold; }
.badge-on  { background: #5cb85c; color: #fff; }
.badge-off { background: #d9534f; color: #fff; }

.btn-edit {
    background: #f0ad4e; color: #fff; border: 1px solid #eea236;
    padding: 2px 8px; font-size: 11px; cursor: pointer;
    text-decoration: none; display: inline-block; margin-right: 3px;
}
.btn-edit:hover { background: #ec971f; }

.btn-del {
    background: #d9534f; color: #fff; border: 1px solid #d43f3a;
    padding: 2px 8px; font-size: 11px; cursor: pointer;
    text-decoration: none; display: inline-block;
}
.btn-del:hover { background: #c9302c; }

.empty-msg { padding: 20px; text-align: center; color: #777; font-style: italic; border: 1px solid #ddd; }

.tabla-img { max-height: 36px; max-width: 60px; border: 1px solid #ccc; vertical-align: middle; }
</style>
</head>
<body>

<?php if ($msg): ?>
<div class="msg <?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- ══════════  FORMULARIO  ══════════ -->
<div class="form-box">
    <h2><?= $edit ? 'Editar Producto — ' . v($edit,'nombre') : 'Productos' ?></h2>

    <form method="POST" action="productos.php" enctype="multipart/form-data">
        <input type="hidden" name="accion" value="<?= $edit ? 'actualizar' : 'crear' ?>">
        <input type="hidden" name="imagen_actual" value="<?= v($edit ?? [], 'imagen') ?>">
        <?php if ($edit): ?>
        <input type="hidden" name="id_producto" value="<?= (int)$edit['id_producto'] ?>">
        <?php endif; ?>

        <!-- DATOS BÁSICOS -->
        <div class="section-label">Datos básicos</div>
        <div class="form-row">
            <div class="field">
                <label>Nombre del producto:</label>
                <input type="text" name="nombre" required maxlength="200" value="<?= v($edit ?? [], 'nombre') ?>">
            </div>
            <div class="field">
                <label>Precio:</label>
                <input type="number" name="precio" required min="0" step="0.01" value="<?= v($edit ?? [], 'precio', '0.00') ?>">
            </div>
            <div class="field">
                <label>Categoría:</label>
                <input type="text" name="categoria" maxlength="100" value="<?= v($edit ?? [], 'categoria') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="field field-full">
                <label>Descripción del producto:</label>
                <textarea name="descripcion" maxlength="2000"><?= v($edit ?? [], 'descripcion') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>Imagen del producto:</label>
                <input type="file" name="imagen" accept="image/jpeg,image/png,image/gif,image/webp">
                <?php if (!empty($edit['imagen']) && file_exists('images/' . $edit['imagen'])): ?>
                    <img src="images/<?= v($edit,'imagen') ?>" class="thumb" alt="Imagen actual">
                    <span style="font-size:10px;color:#666;">Imagen actual. Sube una nueva para reemplazarla.</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- PUNTOS 6–16 -->
        <div class="section-label">Etiquetas y especificaciones (6–7)</div>

        <div class="form-row">
            <div class="field field-full">
                <label>6. Etiquetas del producto (Código de barras o QR):</label>
                <textarea name="etiquetas" maxlength="1000"><?= v($edit ?? [], 'etiquetas') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field field-full">
                <label>7. Especificaciones técnicas del producto:</label>
                <textarea name="especificaciones_tecnicas" maxlength="2000"><?= v($edit ?? [], 'especificaciones_tecnicas') ?></textarea>
            </div>
        </div>

        <div class="section-label">Garantía, envío y almacenamiento (8–10)</div>

        <div class="form-row">
            <div class="field field-full">
                <label>8. Información sobre garantía y devolución:</label>
                <textarea name="info_garantia_devolucion" maxlength="2000"><?= v($edit ?? [], 'info_garantia_devolucion') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>9. Información sobre el envío:</label>
                <textarea name="info_envio" maxlength="1000"><?= v($edit ?? [], 'info_envio') ?></textarea>
            </div>
            <div class="field">
                <label>10. Información sobre el almacenamiento:</label>
                <textarea name="info_almacenamiento" maxlength="1000"><?= v($edit ?? [], 'info_almacenamiento') ?></textarea>
            </div>
        </div>

        <div class="section-label">Uso, mantenimiento y ciclo de vida (11–15)</div>

        <div class="form-row">
            <div class="field">
                <label>11. Información sobre el uso del producto:</label>
                <textarea name="info_uso" maxlength="1000"><?= v($edit ?? [], 'info_uso') ?></textarea>
            </div>
            <div class="field">
                <label>12. Información sobre el mantenimiento:</label>
                <textarea name="info_mantenimiento" maxlength="1000"><?= v($edit ?? [], 'info_mantenimiento') ?></textarea>
            </div>
            <div class="field">
                <label>13. Información sobre el desmontaje:</label>
                <textarea name="info_desmontaje" maxlength="1000"><?= v($edit ?? [], 'info_desmontaje') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>14. Información sobre el reciclaje:</label>
                <textarea name="info_reciclaje" maxlength="1000"><?= v($edit ?? [], 'info_reciclaje') ?></textarea>
            </div>
            <div class="field">
                <label>15. Cumplimiento de normas y regulaciones:</label>
                <textarea name="info_cumplimiento_normas" maxlength="1000"><?= v($edit ?? [], 'info_cumplimiento_normas') ?></textarea>
            </div>
        </div>

        <div class="section-label">Historial de ventas (16)</div>

        <div class="form-row">
            <div class="field field-full">
                <label>16. Historial de ventas del producto:</label>
                <textarea name="hist_ventas" maxlength="2000"><?= v($edit ?? [], 'hist_ventas') ?></textarea>
            </div>
        </div>

        <div class="section-label">Historiales (17–29)</div>

        <div class="form-row">
            <div class="field field-full">
                <label>17. Historial de calificaciones y opiniones de clientes:</label>
                <textarea name="hist_calificaciones_opiniones"><?= v($edit ?? [], 'hist_calificaciones_opiniones') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>18. Historial de garantías y devoluciones:</label>
                <textarea name="hist_garantias_devoluciones"><?= v($edit ?? [], 'hist_garantias_devoluciones') ?></textarea>
            </div>
            <div class="field">
                <label>19. Historial de envíos:</label>
                <textarea name="hist_envios"><?= v($edit ?? [], 'hist_envios') ?></textarea>
            </div>
            <div class="field">
                <label>20. Historial de almacenamiento:</label>
                <textarea name="hist_almacenamiento"><?= v($edit ?? [], 'hist_almacenamiento') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>21. Historial de uso:</label>
                <textarea name="hist_uso"><?= v($edit ?? [], 'hist_uso') ?></textarea>
            </div>
            <div class="field">
                <label>22. Historial de mantenimiento:</label>
                <textarea name="hist_mantenimiento"><?= v($edit ?? [], 'hist_mantenimiento') ?></textarea>
            </div>
            <div class="field">
                <label>23. Historial de desmontaje:</label>
                <textarea name="hist_desmontaje"><?= v($edit ?? [], 'hist_desmontaje') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>24. Historial de reciclaje:</label>
                <textarea name="hist_reciclaje"><?= v($edit ?? [], 'hist_reciclaje') ?></textarea>
            </div>
            <div class="field">
                <label>25. Historial de cumplimiento de normas y regulaciones:</label>
                <textarea name="hist_cumplimiento_normas"><?= v($edit ?? [], 'hist_cumplimiento_normas') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>26. Historial de colaboraciones con proveedores y fabricantes:</label>
                <textarea name="hist_colab_proveedores"><?= v($edit ?? [], 'hist_colab_proveedores') ?></textarea>
            </div>
            <div class="field">
                <label>27. Historial de colaboraciones con distribuidores y minoristas:</label>
                <textarea name="hist_colab_distribuidores"><?= v($edit ?? [], 'hist_colab_distribuidores') ?></textarea>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label>28. Historial de colaboraciones con clientes y usuarios:</label>
                <textarea name="hist_colab_clientes"><?= v($edit ?? [], 'hist_colab_clientes') ?></textarea>
            </div>
            <div class="field">
                <label>29. Historial de colaboraciones con organizaciones y asociaciones:</label>
                <textarea name="hist_colab_organizaciones"><?= v($edit ?? [], 'hist_colab_organizaciones') ?></textarea>
            </div>
        </div>

        <!-- STATUS -->
        <div class="section-label">Estado del registro</div>
        <div class="form-row">
            <div class="field" style="max-width: 160px;">
                <label>Status:</label>
                <select name="status" required>
                    <option value="1" <?= (($edit['status'] ?? 1) == 1 ? 'selected' : '') ?>>Activo</option>
                    <option value="0" <?= (($edit['status'] ?? 1) == 0 ? 'selected' : '') ?>>Inactivo</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn-guardar">Guardar</button>
        <?php if ($edit): ?>
            <a href="productos.php" class="btn-cancelar">Cancelar</a>
        <?php else: ?>
            <button type="reset" class="btn-limpiar">Limpiar</button>
        <?php endif; ?>
    </form>
</div>

<!-- ══════════  TABLA  ══════════ -->
<h2>Lista de productos</h2>

<form method="GET" action="productos.php" class="search-bar">
    <input type="text" name="q" placeholder="Buscar nombre, categoría…" value="<?= htmlspecialchars($busqueda) ?>">
    <button type="submit" class="btn-buscar">Buscar</button>
    <?php if ($busqueda): ?>
    <a href="productos.php" class="btn-limpiar-search">Limpiar</a>
    <?php endif; ?>
</form>

<?php if (empty($productos)): ?>
    <div class="empty-msg">No se encontraron productos<?= $busqueda ? " para «{$busqueda}»" : '' ?>.</div>
<?php else: ?>
<div style="overflow-x:auto;">
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Status</th>
            <th>Fecha registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($productos as $p): ?>
    <tr>
        <td><?= $p['id_producto'] ?></td>
        <td>
            <?php if (!empty($p['imagen']) && file_exists('images/' . $p['imagen'])): ?>
                <img src="images/<?= v($p,'imagen') ?>" class="tabla-img" alt="<?= v($p,'nombre') ?>">
            <?php else: ?>
                <span style="color:#aaa;font-size:11px;">Sin imagen</span>
            <?php endif; ?>
        </td>
        <td><?= v($p,'nombre') ?></td>
        <td><?= v($p,'categoria') ?></td>
        <td>$<?= number_format((float)$p['precio'], 2) ?></td>
        <td>
            <span class="badge <?= $p['status'] ? 'badge-on' : 'badge-off' ?>">
                <?= $p['status'] ? 'Activo' : 'Inactivo' ?>
            </span>
        </td>
        <td><?= date('d/m/Y', strtotime($p['fecha_registro'])) ?></td>
        <td>
            <a href="productos.php?edit=<?= $p['id_producto'] ?>" class="btn-edit">Editar</a>
            <a href="productos.php?del=<?= $p['id_producto'] ?>" class="btn-del"
               onclick="return confirm('¿Eliminar «<?= v($p,'nombre') ?>»? Esta acción no se puede deshacer.')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

</body>
</html>
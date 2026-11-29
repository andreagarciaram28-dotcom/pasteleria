<?php
require '../includes/funciones.php';
require '../config/db.php';
requerir_admin();
$titulo = 'Productos';
$errores = [];
$form = ['id' => 0, 'nombre' => '', 'descripcion' => '', 'categoria' => '', 'precio' => '', 'imagen' => '', 'activo' => 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($accion === 'guardar') {
        $form = [
            'id' => $id,
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'categoria' => trim($_POST['categoria'] ?? ''),
            'precio' => trim($_POST['precio'] ?? ''),
            'imagen' => trim($_POST['imagen'] ?? ''),
            'activo' => isset($_POST['activo']) ? 1 : 0,
        ];
        $precio = (float)$form['precio'];

        if ($form['nombre'] === '') $errores[] = 'El nombre es obligatorio.';
        if ($form['categoria'] === '') $errores[] = 'La categoría es obligatoria.';
        if ($precio <= 0) $errores[] = 'El precio debe ser mayor a cero.';
        if ($form['imagen'] !== '' && !filter_var($form['imagen'], FILTER_VALIDATE_URL)) {
            $errores[] = 'La URL de la imagen no es válida.';
        }

        if (!$errores) {
            $imagen = $form['imagen'] !== '' ? $form['imagen'] : null;
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, categoria=?, precio=?, imagen=?, activo=? WHERE id=?");
                $stmt->execute([$form['nombre'], $form['descripcion'], $form['categoria'], $precio, $imagen, $form['activo'], $id]);
                $_SESSION['mensaje'] = 'Producto actualizado.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, categoria, precio, imagen, activo) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$form['nombre'], $form['descripcion'], $form['categoria'], $precio, $imagen, $form['activo']]);
                $_SESSION['mensaje'] = 'Producto agregado.';
            }
            header('Location: productos.php');
            exit;
        }
    }

    if ($accion === 'desactivar' && $id > 0) {
        $pdo->prepare("UPDATE productos SET activo = 0 WHERE id = ?")->execute([$id]);
        $_SESSION['mensaje'] = 'Producto desactivado.';
        header('Location: productos.php');
        exit;
    }
}

// Cargar un producto para editarlo
if (isset($_GET['editar']) && !$errores) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([(int)$_GET['editar']]);
    if ($p = $stmt->fetch()) {
        $form = [
            'id' => $p['id'],
            'nombre' => $p['nombre'],
            'descripcion' => $p['descripcion'] ?? '',
            'categoria' => $p['categoria'],
            'precio' => $p['precio'],
            'imagen' => $p['imagen'] ?? '',
            'activo' => $p['activo'],
        ];
    }
}

$lista = $pdo->query("SELECT * FROM productos ORDER BY categoria, nombre")->fetchAll();

include '../includes/header.php';
?>
<h1><?= $form['id'] ? 'Editar producto' : 'Nuevo producto' ?></h1>

<?php foreach ($errores as $err): ?>
  <div class="msg error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" style="max-width:500px;">
  <input type="hidden" name="accion" value="guardar">
  <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

  <label>Nombre</label>
  <input type="text" name="nombre" value="<?= e($form['nombre']) ?>" maxlength="120" required>

  <label>Descripción</label>
  <textarea name="descripcion" rows="3"><?= e($form['descripcion']) ?></textarea>

  <label>Categoría</label>
  <input type="text" name="categoria" value="<?= e($form['categoria']) ?>" maxlength="60" required>

  <label>Precio</label>
  <input type="number" step="0.01" min="0.01" name="precio" value="<?= e($form['precio']) ?>" required>

  <label>URL de imagen (opcional)</label>
  <input type="url" name="imagen" value="<?= e($form['imagen']) ?>">

  <label style="display:block;">
    <input type="checkbox" name="activo" <?= $form['activo'] ? 'checked' : '' ?> style="width:auto;"> Visible en el catálogo
  </label>

  <button type="submit">Guardar</button>
  <?php if ($form['id']): ?><a href="productos.php">Cancelar</a><?php endif; ?>
</form>

<h2>Lista de productos</h2>
<table>
  <tr><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Estado</th><th>Acciones</th></tr>
  <?php foreach ($lista as $p): ?>
  <tr>
    <td><?= e($p['nombre']) ?></td>
    <td><?= e($p['categoria']) ?></td>
    <td>$<?= number_format($p['precio'], 2) ?></td>
    <td><?= $p['activo'] ? 'Activo' : 'Inactivo' ?></td>
    <td>
      <a href="productos.php?editar=<?= (int)$p['id'] ?>">Editar</a>
      <?php if ($p['activo']): ?>
      <form method="post" style="display:inline;">
        <input type="hidden" name="accion" value="desactivar">
        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <button type="submit">Desactivar</button>
      </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
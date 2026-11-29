<?php
require 'includes/funciones.php';
require 'config/db.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Acciones llegan por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $cantidad = min((int)($_POST['cantidad'] ?? 0), 100);

    if ($accion === 'agregar' && $id > 0 && $cantidad > 0) {
        $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + $cantidad;
        $_SESSION['mensaje'] = 'Producto agregado al carrito.';
    } elseif ($accion === 'actualizar' && $id > 0) {
        if ($cantidad > 0) {
            $_SESSION['carrito'][$id] = $cantidad;
        } else {
            unset($_SESSION['carrito'][$id]);
        }
    } elseif ($accion === 'quitar' && $id > 0) {
        unset($_SESSION['carrito'][$id]);
    }

    header('Location: /pasteleria/carrito.php');
    exit;
}

// Obtener precios desde la base de datos (nunca confiar en el precio que llega del navegador)
$items = [];
$total = 0;
if (!empty($_SESSION['carrito'])) {
    $ids = array_keys($_SESSION['carrito']);
    $marcas = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, nombre, precio FROM productos WHERE activo = 1 AND id IN ($marcas)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $p) {
        $cant = $_SESSION['carrito'][$p['id']];
        $subtotal = $p['precio'] * $cant;
        $total += $subtotal;
        $items[] = [
            'id' => $p['id'],
            'nombre' => $p['nombre'],
            'precio' => $p['precio'],
            'cantidad' => $cant,
            'subtotal' => $subtotal,
        ];
    }
}

$titulo = 'Tu carrito';
include 'includes/header.php';
?>
<h1>Tu carrito</h1>

<?php if (!$items): ?>
  <p>Tu carrito está vacío. <a href="index.php">Ver catálogo</a></p>
<?php else: ?>
  <table>
    <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
    <?php foreach ($items as $it): ?>
    <tr>
      <td><?= e($it['nombre']) ?></td>
      <td>$<?= number_format($it['precio'], 2) ?></td>
      <td>
        <form method="post" style="display:flex; gap:6px;">
          <input type="hidden" name="accion" value="actualizar">
          <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
          <input type="number" name="cantidad" value="<?= (int)$it['cantidad'] ?>" min="0" max="100" style="width:70px; margin:0;">
          <button type="submit">Actualizar</button>
        </form>
      </td>
      <td>$<?= number_format($it['subtotal'], 2) ?></td>
      <td>
        <form method="post">
          <input type="hidden" name="accion" value="quitar">
          <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
          <button type="submit">Quitar</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>

  <h2>Total: $<?= number_format($total, 2) ?></h2>
  <a class="btn" href="checkout.php">Hacer pedido</a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
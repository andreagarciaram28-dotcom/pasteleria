<?php
require 'includes/funciones.php';
require 'config/db.php';
$titulo = 'Pedido confirmado';

$numero = $_GET['numero'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE numero = ?");
$stmt->execute([$numero]);
$pedido = $stmt->fetch();

$detalle = [];
if ($pedido) {
    $d = $pdo->prepare("SELECT * FROM pedido_detalle WHERE pedido_id = ?");
    $d->execute([$pedido['id']]);
    $detalle = $d->fetchAll();
}

include 'includes/header.php';
?>
<?php if (!$pedido): ?>
  <p>Pedido no encontrado.</p>
<?php else: ?>
  <h1>¡Pedido registrado!</h1>
  <p>
    <strong>Número:</strong> <?= e($pedido['numero']) ?><br>
    <strong>Cliente:</strong> <?= e($pedido['cliente_nombre']) ?><br>
    <strong>Fecha de entrega:</strong> <?= e($pedido['fecha_entrega']) ?><br>
    <strong>Estado:</strong> <?= e($pedido['estado']) ?>
  </p>

  <table>
    <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>
    <?php foreach ($detalle as $d): ?>
    <tr>
      <td><?= e($d['nombre_producto']) ?></td>
      <td>$<?= number_format($d['precio_unitario'], 2) ?></td>
      <td><?= (int)$d['cantidad'] ?></td>
      <td>$<?= number_format($d['precio_unitario'] * $d['cantidad'], 2) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <h2>Total: $<?= number_format($pedido['total'], 2) ?></h2>
  <a class="btn" href="index.php">Volver al catálogo</a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
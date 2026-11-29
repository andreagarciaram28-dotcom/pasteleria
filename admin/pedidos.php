<?php
require '../includes/funciones.php';
require '../config/db.php';
requerir_admin();
$titulo = 'Pedidos';

$siguiente = [
    'pendiente' => 'en_preparacion',
    'en_preparacion' => 'listo',
    'listo' => 'entregado',
];
$nombres = [
    'pendiente' => 'Pendiente',
    'en_preparacion' => 'En preparación',
    'listo' => 'Listo',
    'entregado' => 'Entregado',
    'cancelado' => 'Cancelado',
];

// Cambio de estado (solo al siguiente paso permitido)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nuevo = $_POST['estado'] ?? '';
    $fechaVolver = $_POST['fecha'] ?? date('Y-m-d');

    $stmt = $pdo->prepare("SELECT estado FROM pedidos WHERE id = ?");
    $stmt->execute([$id]);
    $actual = $stmt->fetchColumn();

    if ($actual && isset($siguiente[$actual]) && $siguiente[$actual] === $nuevo) {
        $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?")->execute([$nuevo, $id]);
        $_SESSION['mensaje'] = 'Estado actualizado a ' . $nombres[$nuevo] . '.';
    } else {
        $_SESSION['mensaje'] = 'Ese cambio de estado no está permitido.';
    }

    header('Location: pedidos.php?fecha=' . urlencode($fechaVolver));
    exit;
}

// Filtro por fecha de entrega
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$stmt = $pdo->prepare("
    SELECT p.*, GROUP_CONCAT(CONCAT(d.cantidad, 'x ', d.nombre_producto) SEPARATOR ', ') AS resumen
    FROM pedidos p
    LEFT JOIN pedido_detalle d ON d.pedido_id = p.id
    WHERE p.fecha_entrega = ?
    GROUP BY p.id
    ORDER BY p.fecha_entrega, p.creado_en
");
$stmt->execute([$fecha]);
$pedidos = $stmt->fetchAll();

include '../includes/header.php';
?>
<h1>Pedidos</h1>

<form method="get">
  <label>Fecha de entrega</label>
  <input type="date" name="fecha" value="<?= e($fecha) ?>" style="width:auto;" onchange="this.form.submit()">
</form>

<?php if (!$pedidos): ?>
  <p>No hay pedidos para esta fecha.</p>
<?php else: ?>
<table>
  <tr>
    <th>Número</th><th>Cliente</th><th>Teléfono</th><th>Productos</th><th>Total</th><th>Estado</th><th>Acción</th>
  </tr>
  <?php foreach ($pedidos as $p): ?>
  <tr>
    <td><?= e($p['numero']) ?></td>
    <td><?= e($p['cliente_nombre']) ?></td>
    <td><?= e($p['cliente_telefono']) ?></td>
    <td><?= e($p['resumen']) ?></td>
    <td>$<?= number_format($p['total'], 2) ?></td>
    <td><?= e($nombres[$p['estado']]) ?></td>
    <td>
      <?php if (isset($siguiente[$p['estado']])): ?>
      <form method="post">
        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <input type="hidden" name="estado" value="<?= e($siguiente[$p['estado']]) ?>">
        <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
        <button type="submit">Pasar a: <?= e($nombres[$siguiente[$p['estado']]]) ?></button>
      </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
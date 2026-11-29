<?php
require 'includes/funciones.php';
require 'config/db.php';
$titulo = 'Confirmar pedido';

if (empty($_SESSION['carrito'])) {
    $_SESSION['mensaje'] = 'Tu carrito está vacío.';
    header('Location: /pasteleria/index.php');
    exit;
}

$errores = [];
$datos = ['nombre' => '', 'telefono' => '', 'fecha' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre'] = trim($_POST['nombre'] ?? '');
    $datos['telefono'] = trim($_POST['telefono'] ?? '');
    $datos['fecha'] = trim($_POST['fecha'] ?? '');

    // Validaciones
    if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
        $errores[] = 'Escribe tu nombre (máximo 100 caracteres).';
    }
    if (!preg_match('/^[0-9+\- ]{7,20}$/', $datos['telefono'])) {
        $errores[] = 'El teléfono no es válido.';
    }
    $fecha = DateTime::createFromFormat('Y-m-d', $datos['fecha']);
    if (!$fecha || $fecha->format('Y-m-d') !== $datos['fecha']) {
        $errores[] = 'La fecha de entrega no es válida.';
    } elseif ($datos['fecha'] < date('Y-m-d')) {
        $errores[] = 'La fecha de entrega no puede ser anterior a hoy.';
    }

    // Precios desde la base de datos
    if (!$errores) {
        $ids = array_keys($_SESSION['carrito']);
        $marcas = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, nombre, precio FROM productos WHERE activo = 1 AND id IN ($marcas)");
        $stmt->execute($ids);
        $productos = $stmt->fetchAll();
        if (!$productos) {
            $errores[] = 'Los productos del carrito ya no están disponibles.';
        }
    }

    if (!$errores) {
        $total = 0;
        foreach ($productos as $p) {
            $total += $p['precio'] * $_SESSION['carrito'][$p['id']];
        }

        try {
            $pdo->beginTransaction();

            $numero = 'PED-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $stmt = $pdo->prepare("INSERT INTO pedidos (numero, cliente_nombre, cliente_telefono, fecha_entrega, total) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$numero, $datos['nombre'], $datos['telefono'], $datos['fecha'], $total]);
            $pedido_id = $pdo->lastInsertId();

            $det = $pdo->prepare("INSERT INTO pedido_detalle (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad) VALUES (?, ?, ?, ?, ?)");
            foreach ($productos as $p) {
                $det->execute([$pedido_id, $p['id'], $p['nombre'], $p['precio'], $_SESSION['carrito'][$p['id']]]);
            }

            $pdo->commit();
        } catch (Exception $ex) {
            $pdo->rollBack();
            $errores[] = 'No se pudo guardar el pedido. Intenta de nuevo.';
        }

        if (!$errores) {
            $_SESSION['carrito'] = [];
            header('Location: /pasteleria/confirmacion.php?numero=' . urlencode($numero));
            exit;
        }
    }
}

include 'includes/header.php';
?>
<h1>Confirmar pedido</h1>

<?php foreach ($errores as $err): ?>
  <div class="msg error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post">
  <label>Nombre</label>
  <input type="text" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="100" required>

  <label>Teléfono</label>
  <input type="text" name="telefono" value="<?= e($datos['telefono']) ?>" required>

  <label>Fecha de entrega</label>
  <input type="date" name="fecha" value="<?= e($datos['fecha']) ?>" min="<?= date('Y-m-d') ?>" required>

  <button type="submit">Confirmar pedido</button>
</form>

<?php include 'includes/footer.php'; ?>
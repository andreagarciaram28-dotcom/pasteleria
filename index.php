<?php
require 'includes/funciones.php';
require 'config/db.php';
$titulo = 'Catálogo';

$categoria = $_GET['categoria'] ?? '';
if ($categoria !== '') {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE activo = 1 AND categoria = ? ORDER BY nombre");
    $stmt->execute([$categoria]);
} else {
    $stmt = $pdo->query("SELECT * FROM productos WHERE activo = 1 ORDER BY categoria, nombre");
}
$productos = $stmt->fetchAll();
$categorias = $pdo->query("SELECT DISTINCT categoria FROM productos WHERE activo = 1 ORDER BY categoria")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>
<h1>Catálogo</h1>

<form method="get">
  <select name="categoria" onchange="this.form.submit()">
    <option value="">Todas las categorías</option>
    <?php foreach ($categorias as $cat): ?>
      <option value="<?= e($cat) ?>" <?= $cat === $categoria ? 'selected' : '' ?>><?= e($cat) ?></option>
    <?php endforeach; ?>
  </select>
</form>

<div class="grid">
<?php foreach ($productos as $p): ?>
  <div class="card">
    <?php if (!empty($p['imagen'])): ?>
      <img src="<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>">
    <?php endif; ?>
    <h3><?= e($p['nombre']) ?></h3>
    <p><?= e($p['descripcion']) ?></p>
    <p class="precio">$<?= number_format($p['precio'], 2) ?></p>
    <form method="post" action="carrito.php">
      <input type="hidden" name="accion" value="agregar">
      <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
      <input type="number" name="cantidad" value="1" min="1" max="100" required>
      <button type="submit">Agregar al carrito</button>
    </form>
  </div>
<?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
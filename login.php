<?php
require 'includes/funciones.php';
require 'config/db.php';
$titulo = 'Acceso administración';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $usuario['id'];
        $_SESSION['admin_nombre'] = $usuario['nombre'];
        header('Location: /pasteleria/admin/pedidos.php');
        exit;
    }
    $error = 'Correo o contraseña incorrectos.';
}

include 'includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h1>Acceso administración</h1>

    <?php if ($error): ?>
      <div class="msg error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <label>Correo</label>
      <input type="email" name="email" required>
      <label>Contraseña</label>
      <input type="password" name="password" required>
      <button type="submit">Entrar</button>
    </form>
  </div>
</div>
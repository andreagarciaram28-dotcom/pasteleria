<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'Pastelería') ?></title>
<style>
<style>
* { box-sizing: border-box; }
body { font-family: "Segoe UI", Arial, sans-serif; margin: 0; background: #faf5f2; color: #2d2d2d; line-height: 1.5; }
header { background: linear-gradient(135deg, #c2185b, #e91e63); color: #fff; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
header strong { font-size: 1.15em; letter-spacing: .3px; }
header nav a { color: #fff; margin-left: 18px; text-decoration: none; font-weight: 600; opacity: .95; }
header nav a:hover { opacity: 1; text-decoration: underline; }
main { padding: 32px 20px; max-width: 1100px; margin: 0 auto; }
h1 { font-weight: 700; margin: 0 0 20px; font-size: 1.9em; }
h2 { font-weight: 600; margin: 24px 0 12px; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 20px; }
.card { background: #fff; border-radius: 14px; padding: 16px; box-shadow: 0 4px 14px rgba(0,0,0,.08); transition: transform .15s, box-shadow .15s; }
.card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,.12); }
.card img { width: 100%; height: 160px; object-fit: cover; border-radius: 10px; }
.card h3 { margin: 10px 0 4px; font-size: 1.1em; }
.card p { color: #666; margin: 4px 0 10px; font-size: .95em; }
.precio { font-weight: 700; color: #c2185b; font-size: 1.15em; }
input, select, textarea { width: 100%; padding: 10px 12px; margin: 6px 0 14px; border: 1px solid #d6d0cc; border-radius: 8px; font-size: 1em; background: #fff; }
input:focus, select:focus, textarea:focus { outline: none; border-color: #e91e63; box-shadow: 0 0 0 3px rgba(233,30,99,.15); }
label { font-weight: 600; font-size: .95em; }
button, .btn { background: #e91e63; color: #fff; border: 0; padding: 10px 18px; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-block; font-size: .98em; font-weight: 600; transition: background .15s; }
button:hover, .btn:hover { background: #c2185b; }
table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
td, th { padding: 12px 14px; border-bottom: 1px solid #eee; text-align: left; vertical-align: middle; }
th { background: #fdeef3; color: #7a1040; font-weight: 700; }
tr:last-child td { border-bottom: 0; }
.msg { padding: 12px 16px; background: #e8f5e9; color: #1b5e20; border-radius: 8px; margin-bottom: 16px; }
.error { background: #fdecea; color: #b71c1c; }
.auth-wrap { display: flex; justify-content: center; align-items: center; min-height: 70vh; }
.auth-card { background: #fff; width: 100%; max-width: 380px; padding: 36px 32px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,.08); }
.auth-card h1 { text-align: center; font-size: 1.6em; margin-bottom: 24px; }
.auth-card button { width: 100%; margin-top: 8px; padding: 12px; }
</style>
</style>
</head>
<body>
<header>
  <strong>🎂 Pastelería</strong>
  <nav>
    <a href="/pasteleria/index.php">Catálogo</a>
    <a href="/pasteleria/carrito.php">Carrito (<?= carrito_count() ?>)</a>
    <?php if (!empty($_SESSION['admin_id'])): ?>
      <a href="/pasteleria/admin/pedidos.php">Pedidos</a>
      <a href="/pasteleria/admin/productos.php">Productos</a>
      <a href="/pasteleria/logout.php">Salir</a>
    <?php else: ?>
      <a href="/pasteleria/login.php">Admin</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php if (!empty($_SESSION['mensaje'])): ?>
  <div class="msg"><?= e($_SESSION['mensaje']) ?></div>
  <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>
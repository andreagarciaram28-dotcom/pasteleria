<?php
require 'config/db.php';

$nombre = 'Administradora';
$email = 'admin@pasteleria.com';
$password = 'administradora1';

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)");
$stmt->execute([$nombre, $email, $hash]);

echo 'Usuario creado. BORRA este archivo ahora.';
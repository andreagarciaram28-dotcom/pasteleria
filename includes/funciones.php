<?php
session_start();

// Escapa texto para mostrarlo en HTML (protección contra XSS)
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Bloquea páginas de administración si no hay sesión
function requerir_admin() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /pasteleria/login.php');
        exit;
    }
}

// Cantidad total de piezas en el carrito
function carrito_count() {
    return array_sum($_SESSION['carrito'] ?? []);
}
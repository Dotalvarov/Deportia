<?php
session_start();

// Verificar si el administrador está autenticado
if (!isset($_SESSION['admin_id'])) {
    // Redirigir al login si no hay sesión activa
    header("Location: login.html");
    exit();
}

// Función para generar tokens CSRF
function obtener_token_csrf() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Función para validar tokens CSRF
function validar_token_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Actualizar tiempo de última actividad
$_SESSION['ultimo_acceso'] = time();
?>
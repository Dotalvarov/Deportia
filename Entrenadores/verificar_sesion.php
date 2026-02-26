<?php
session_start();

// Configuración de tiempo de sesión (1 hora)
$tiempo_maximo_inactividad = 3600;

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_autenticado']) || $_SESSION['usuario_autenticado'] !== true) {
    // Guardar la URL actual para redirigir después del login
    $_SESSION['url_redirect'] = $_SERVER['REQUEST_URI'];
    
    // Redirigir al login
    header("Location: login.php");
    exit();
}

// Verificar tiempo de inactividad
if (isset($_SESSION['ultimo_acceso'])) {
    $tiempo_inactividad = time() - $_SESSION['ultimo_acceso'];
    
    if ($tiempo_inactividad > $tiempo_maximo_inactividad) {
        // Sesión expirada
        session_destroy();
        $_SESSION['sesion_expirada'] = true;
        header("Location: login.php?expired=1");
        exit();
    }
}

// Actualizar tiempo de último acceso
$_SESSION['ultimo_acceso'] = time();

// Verificar CSRF token para formularios POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Token de seguridad inválido. Por favor, recarga la página e intenta nuevamente.");
    }
}

// Generar nuevo token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Función para obtener el token CSRF
function obtener_token_csrf() {
    return $_SESSION['csrf_token'];
}
?>
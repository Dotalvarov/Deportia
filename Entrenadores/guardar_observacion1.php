<?php
require_once 'verificar_sesion.php';

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_observacion'])) {
    // Verificar CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die(json_encode(['success' => false, 'message' => 'Token de seguridad inválido']));
    }
    
    $usuario_id = intval($_POST['usuario_id']);
    $observacion = $conexion->real_escape_string(trim($_POST['observacion']));
    $creado_por = $_SESSION['usuario_id'];
    
    if (empty($observacion)) {
        die(json_encode(['success' => false, 'message' => 'La observación no puede estar vacía']));
    }
    
    // Insertar observación
    $sql = "INSERT INTO observaciones_clientes (usuario_id, observacion, creado_por) 
            VALUES ('$usuario_id', '$observacion', '$creado_por')";
    
    if ($conexion->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Observación guardada correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar la observación: ' . $conexion->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

$conexion->close();
?>
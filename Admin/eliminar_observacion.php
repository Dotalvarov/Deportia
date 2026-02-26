<?php
require_once 'verificar_sesion.php';

header('Content-Type: application/json');

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión']));
}

if (isset($_GET['id']) && isset($_GET['usuario_id'])) {
    $observacion_id = intval($_GET['id']);
    $usuario_id = intval($_GET['usuario_id']);
    
    // Verificar que la observación pertenece al usuario actual
    $sql_verificar = "SELECT id FROM observaciones_clientes WHERE id = $observacion_id AND usuario_id = $usuario_id";
    $resultado = $conexion->query($sql_verificar);
    
    if ($resultado->num_rows > 0) {
        // Eliminar observación
        $sql_delete = "DELETE FROM observaciones_clientes WHERE id = $observacion_id";
        
        if ($conexion->query($sql_delete) === TRUE) {
            echo json_encode(['success' => true, 'message' => 'Observación eliminada exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar la observación: ' . $conexion->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Observación no encontrada o no autorizada']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Parámetros insuficientes']);
}

$conexion->close();
?>
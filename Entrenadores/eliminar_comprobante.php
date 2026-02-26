<?php
require_once 'verificar_sesion.php';
header('Content-Type: application/json');

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión']));
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Obtener información del archivo para eliminarlo
    $sql_select = "SELECT archivo FROM comprobantes_pago WHERE id = $id";
    $resultado = $conexion->query($sql_select);
    
    if ($resultado->num_rows > 0) {
        $comprobante = $resultado->fetch_assoc();
        
        // Eliminar archivo físico si existe
        if (!empty($comprobante['archivo']) && file_exists($comprobante['archivo'])) {
            unlink($comprobante['archivo']);
        }
        
        // Eliminar registro de la base de datos
        $sql_delete = "DELETE FROM comprobantes_pago WHERE id = $id";
        
        if ($conexion->query($sql_delete) === TRUE) {
            echo json_encode(['success' => true, 'message' => 'Comprobante eliminado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar de la base de datos']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Comprobante no encontrado']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
}

$conexion->close();
?>
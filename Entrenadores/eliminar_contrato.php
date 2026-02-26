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
    $sql_select = "SELECT archivo FROM contratos_usuario WHERE id = $id";
    $resultado = $conexion->query($sql_select);
    
    if ($resultado->num_rows > 0) {
        $contrato = $resultado->fetch_assoc();
        
        // Eliminar archivo físico si existe
        if (!empty($contrato['archivo']) && file_exists($contrato['archivo'])) {
            unlink($contrato['archivo']);
        }
        
        // Eliminar registro de la base de datos
        $sql_delete = "DELETE FROM contratos_usuario WHERE id = $id";
        
        if ($conexion->query($sql_delete) === TRUE) {
            echo json_encode(['success' => true, 'message' => 'Contrato eliminado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar de la base de datos']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Contrato no encontrado']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
}

$conexion->close();
?>
<?php
require_once 'verificar_sesion.php';
// Iniciar buffer de salida
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        // Primero obtener información del usuario para eliminar la foto
        $sql_foto = "SELECT foto FROM usuarios WHERE id = $id";
        $resultado = $conexion->query($sql_foto);
        
        if ($resultado && $resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            // Eliminar la foto del servidor si existe
            if (!empty($usuario['foto']) && file_exists($usuario['foto'])) {
                unlink($usuario['foto']);
            }
        }
        
        // Desactivar verificación de claves foráneas temporalmente
        $conexion->query("SET FOREIGN_KEY_CHECKS = 0");
        
        // 1. Primero eliminar los pagos extras relacionados
        $sql_eliminar_pagos = "DELETE FROM pagos_extras WHERE usuario_id = $id";
        $conexion->query($sql_eliminar_pagos);
        
        // 2. Eliminar el usuario de la base de datos
        $sql = "DELETE FROM usuarios WHERE id = $id";
        
        if ($conexion->query($sql) === TRUE) {
            // Reactivar verificación de claves foráneas
            $conexion->query("SET FOREIGN_KEY_CHECKS = 1");
            
            // Redirigir inmediatamente a la interfaz principal
            header('Location: GestionUsuarios.php?eliminado=exito');
            exit();
        } else {
            // Reactivar verificación de claves foráneas
            $conexion->query("SET FOREIGN_KEY_CHECKS = 1");
            
            // Mostrar error y redirigir
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al eliminar el usuario: " . addslashes($conexion->error) . "',
                    confirmButtonColor: '#ffc600'
                }).then(() => {
                    window.location.href = 'GestionUsuarios.php';
                });
            </script>";
        }
        
    } catch (Exception $e) {
        // Asegurarse de reactivar la verificación
        $conexion->query("SET FOREIGN_KEY_CHECKS = 1");
        
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error: " . addslashes($e->getMessage()) . "',
                confirmButtonColor: '#ffc600'
            }).then(() => {
                window.location.href = 'GestionUsuarios.php';
            });
        </script>";
    }
} else {
    // Si no hay ID, redirigir a la interfaz principal
    header('Location: GestionUsuarios.php');
    exit();
}

$conexion->close();
ob_end_flush();
?>
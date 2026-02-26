<?php
require_once 'verificar_sesion.php';
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_GET['id'])) {
    $id = $conexion->real_escape_string($_GET['id']);
    
    // Primero, eliminamos todas las observaciones del trabajador
    $sql_observaciones = "DELETE FROM observaciones_trabajador WHERE trabajador_id = '$id'";
    $conexion->query($sql_observaciones);
    
    // Luego, obtenemos datos del trabajador para actualizar contabilidad
    $sql_trabajador = "SELECT nombre, apellidos, salario FROM trabajadores WHERE id = '$id'";
    $resultado = $conexion->query($sql_trabajador);
    
    if ($resultado->num_rows > 0) {
        $trabajador = $resultado->fetch_assoc();
        $nombre_completo = $trabajador['nombre'] . ' ' . $trabajador['apellidos'];
        $salario = $trabajador['salario'];
        
        // Eliminamos el egreso de contabilidad relacionado
        $sql_contabilidad = "DELETE FROM contabilidad 
                            WHERE descripcion LIKE '%$nombre_completo%' 
                            AND tipo='egreso' AND plan='nómina'";
        $conexion->query($sql_contabilidad);
    }
    
    // Finalmente, eliminamos el trabajador
    $sql_trabajador = "DELETE FROM trabajadores WHERE id = '$id'";
    
    if ($conexion->query($sql_trabajador) === TRUE) {
        header('Location: Ghumana.php?eliminacion=exito');
        exit();
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al eliminar el trabajador: " . addslashes($conexion->error) . "',
                confirmButtonColor: '#ffc600'
            }).then(() => {
                window.location.href = 'Ghumana.php';
            });
        </script>";
    }
}

$conexion->close();
ob_end_flush();
?>
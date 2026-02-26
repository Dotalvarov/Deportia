<?php
require_once 'verificar_sesion.php';
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trabajador_id = isset($_POST['trabajador_id']) ? $conexion->real_escape_string($_POST['trabajador_id']) : '';
    $fecha = isset($_POST['fecha']) ? $conexion->real_escape_string($_POST['fecha']) : date('Y-m-d');
    $tipo = isset($_POST['tipo']) ? $conexion->real_escape_string($_POST['tipo']) : '';
    $descripcion = isset($_POST['descripcion']) ? $conexion->real_escape_string($_POST['descripcion']) : '';
    
    // Insertar observación
    $sql = "INSERT INTO observaciones_trabajador (trabajador_id, fecha, tipo, descripcion, realizado_por) 
            VALUES ('$trabajador_id', '$fecha', '$tipo', '$descripcion', 'Administrador')";
    
    if ($conexion->query($sql) === TRUE) {
        header('Location: Ghumana.php?observacion=exito');
        exit();
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al guardar la observación',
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
<?php
require_once 'verificar_sesion.php';
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = isset($_POST['usuario_id']) ? $conexion->real_escape_string($_POST['usuario_id']) : '';
    $servicio = isset($_POST['servicio']) ? $conexion->real_escape_string($_POST['servicio']) : '';
    $monto = isset($_POST['monto']) ? $conexion->real_escape_string($_POST['monto']) : '';
    $descripcion = isset($_POST['descripcion']) ? $conexion->real_escape_string($_POST['descripcion']) : '';
    $fecha_pago = isset($_POST['fecha_pago']) ? $conexion->real_escape_string($_POST['fecha_pago']) : date('Y-m-d');
    
    // Obtener datos del usuario
    $sql_usuario = "SELECT nombre, apellidos FROM usuarios WHERE id = '$usuario_id'";
    $resultado = $conexion->query($sql_usuario);
    $usuario = $resultado->fetch_assoc();
    
    // Insertar pago extra en la tabla de contabilidad
    $sql = "INSERT INTO contabilidad (tipo, plan, servicio, monto, fecha, descripcion) 
            VALUES ('ingreso', 'Servicio Extra', '$servicio', '$monto', '$fecha_pago', 
                    'Pago de $servicio para $usuario[nombre] $usuario[apellidos] - $descripcion')";
    
    if ($conexion->query($sql) === TRUE) {
        // También puedes guardar en una tabla específica de pagos_extras si lo necesitas
        $sql_pago_extra = "INSERT INTO pagos_extras (usuario_id, servicio, monto, fecha_pago, descripcion) 
                          VALUES ('$usuario_id', '$servicio', '$monto', '$fecha_pago', '$descripcion')";
        $conexion->query($sql_pago_extra);
        
        // Redirigir inmediatamente a la interfaz principal
        header('Location: GestionUsuarios.php?pago_extra=exito');
        exit();
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el pago extra',
                confirmButtonColor: '#ffc600'
            }).then(() => {
                window.location.href = 'GestionUsuarios.php';
            });
        </script>";
    }
}

$conexion->close();
ob_end_flush();
?>
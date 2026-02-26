<?php
require_once 'verificar_sesion.php';
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = isset($_POST['usuario_id']) ? $conexion->real_escape_string($_POST['usuario_id']) : '';
    $metodo_pago = isset($_POST['metodo_pago']) ? $conexion->real_escape_string($_POST['metodo_pago']) : '';
    $observacion = isset($_POST['observacion']) ? $conexion->real_escape_string($_POST['observacion']) : '';
    
    // Validar que si es en efectivo, tenga observación
    if ($metodo_pago == 'Efectivo' && empty($observacion)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Para pagos en efectivo se requiere una observación',
                confirmButtonColor: '#ffc600'
            }).then(() => {
                window.history.back();
            });
        </script>";
        exit();
    }
    
    // Procesar archivo
    $archivo = '';
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        $target_dir = "Documentos/comprobantes/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '_' . $usuario_id . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $target_file)) {
            $archivo = $target_file;
        }
    }
    
    // Insertar comprobante (solo datos de archivo y observación, sin monto)
    $sql = "INSERT INTO comprobantes_pago (usuario_id, metodo_pago, archivo, observacion) 
            VALUES ('$usuario_id', '$metodo_pago', '$archivo', '$observacion')";
    
    if ($conexion->query($sql) === TRUE) {
        // NO registramos en contabilidad - solo es un comprobante/documento
        header('Location: GestionUsuarios.php?comprobante=exito');
        exit();
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el comprobante: " . addslashes($conexion->error) . "',
                confirmButtonColor: '#ffc600'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
}

$conexion->close();
ob_end_flush();
?>
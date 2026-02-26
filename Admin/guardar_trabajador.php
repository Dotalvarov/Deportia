<?php
require_once 'verificar_sesion.php';
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? $conexion->real_escape_string($_POST['nombre']) : '';
    $apellidos = isset($_POST['apellidos']) ? $conexion->real_escape_string($_POST['apellidos']) : '';
    $documento = isset($_POST['documento']) ? $conexion->real_escape_string($_POST['documento']) : '';
    $cargo = isset($_POST['cargo']) ? $conexion->real_escape_string($_POST['cargo']) : '';
    $salario = isset($_POST['salario']) ? $conexion->real_escape_string($_POST['salario']) : '';
    $fecha_contratacion = isset($_POST['fecha_contratacion']) ? $conexion->real_escape_string($_POST['fecha_contratacion']) : '';
    $telefono = isset($_POST['telefono']) ? $conexion->real_escape_string($_POST['telefono']) : '';
    $email = isset($_POST['email']) ? $conexion->real_escape_string($_POST['email']) : '';
    
    // Verificar si ya existe un trabajador con ese documento
    $sql_verificar = "SELECT id FROM trabajadores WHERE documento = '$documento'";
    $resultado_verificar = $conexion->query($sql_verificar);
    
    if ($resultado_verificar->num_rows > 0) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Ya existe un trabajador con ese documento',
                confirmButtonColor: '#ffc600'
            }).then(() => {
                window.location.href = 'Ghumana.php';
            });
        </script>";
        exit();
    }
    
    // Procesar foto
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "Imagenes/trabajadores/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '_' . $documento . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $foto = $target_file;
        }
    }
    
    // Procesar contrato
    $contrato = '';
    if (isset($_FILES['contrato']) && $_FILES['contrato']['error'] == 0) {
        $target_dir = "Documentos/contratos/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['contrato']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '_' . $documento . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['contrato']['tmp_name'], $target_file)) {
            $contrato = $target_file;
        }
    }
    
    // Insertar trabajador
    $sql = "INSERT INTO trabajadores (nombre, apellidos, documento, cargo, salario, fecha_contratacion, telefono, email, foto, contrato, estado) 
            VALUES ('$nombre', '$apellidos', '$documento', '$cargo', '$salario', '$fecha_contratacion', '$telefono', '$email', '$foto', '$contrato', 'activo')";
    
    if ($conexion->query($sql) === TRUE) {
        // Registrar egreso en contabilidad (salario)
        $sql_contabilidad = "INSERT INTO contabilidad (tipo, plan, servicio, monto, fecha, descripcion) 
                            VALUES ('egreso', 'nómina', 'salario', '$salario', '$fecha_contratacion', 
                                    'Salario de $nombre $apellidos - $cargo')";
        $conexion->query($sql_contabilidad);
        
        header('Location: Ghumana.php?registro=exito');
        exit();
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el trabajador: " . addslashes($conexion->error) . "',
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
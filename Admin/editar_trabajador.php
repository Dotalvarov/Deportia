<?php
require_once 'verificar_sesion.php';
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? $conexion->real_escape_string($_POST['id']) : '';
    $nombre = isset($_POST['nombre']) ? $conexion->real_escape_string($_POST['nombre']) : '';
    $apellidos = isset($_POST['apellidos']) ? $conexion->real_escape_string($_POST['apellidos']) : '';
    $documento = isset($_POST['documento']) ? $conexion->real_escape_string($_POST['documento']) : '';
    $cargo = isset($_POST['cargo']) ? $conexion->real_escape_string($_POST['cargo']) : '';
    $salario = isset($_POST['salario']) ? $conexion->real_escape_string($_POST['salario']) : '';
    $fecha_contratacion = isset($_POST['fecha_contratacion']) ? $conexion->real_escape_string($_POST['fecha_contratacion']) : '';
    $telefono = isset($_POST['telefono']) ? $conexion->real_escape_string($_POST['telefono']) : '';
    $email = isset($_POST['email']) ? $conexion->real_escape_string($_POST['email']) : '';
    
    // Procesar foto si se sube una nueva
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
            $sql_foto = ", foto='$foto'";
        } else {
            $sql_foto = "";
        }
    } else {
        $sql_foto = "";
    }
    
    // Procesar contrato si se sube uno nuevo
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
            $sql_contrato = ", contrato='$contrato'";
        } else {
            $sql_contrato = "";
        }
    } else {
        $sql_contrato = "";
    }
    
    // Actualizar trabajador
    $sql = "UPDATE trabajadores SET 
            nombre='$nombre', 
            apellidos='$apellidos', 
            documento='$documento', 
            cargo='$cargo', 
            salario='$salario', 
            fecha_contratacion='$fecha_contratacion', 
            telefono='$telefono', 
            email='$email' 
            $sql_foto 
            $sql_contrato 
            WHERE id='$id'";
    
    if ($conexion->query($sql) === TRUE) {
        // Actualizar el registro en contabilidad si el salario cambió
        // Primero obtenemos el salario anterior
        $sql_anterior = "SELECT salario FROM trabajadores WHERE id='$id'";
        $resultado = $conexion->query($sql_anterior);
        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $salario_anterior = $row['salario'];
            
            // Si el salario cambió, actualizamos la contabilidad
            if ($salario != $salario_anterior) {
                $sql_contabilidad = "UPDATE contabilidad SET monto='$salario' 
                                    WHERE descripcion LIKE '%$nombre $apellidos%' 
                                    AND tipo='egreso' AND plan='nómina'";
                $conexion->query($sql_contabilidad);
            }
        }
        
        header('Location: Ghumana.php?edicion=exito');
        exit();
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al editar el trabajador: " . addslashes($conexion->error) . "',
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
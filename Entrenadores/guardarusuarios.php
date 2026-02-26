<?php
require_once 'verificar_sesion.php';
// Iniciar buffer de salida para evitar errores de headers
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Verificar si se enviaron los datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener datos del formulario
    $nombre = isset($_POST['nombre']) ? $conexion->real_escape_string($_POST['nombre']) : '';
    $apellidos = isset($_POST['apellidos']) ? $conexion->real_escape_string($_POST['apellidos']) : '';
    $documento = isset($_POST['documento']) ? $conexion->real_escape_string($_POST['documento']) : '';
    $familiar = isset($_POST['familiar']) ? $conexion->real_escape_string($_POST['familiar']) : '';
    $ciudad = isset($_POST['ciudad']) ? $conexion->real_escape_string($_POST['ciudad']) : '';
    $celular = isset($_POST['celular']) ? $conexion->real_escape_string($_POST['celular']) : '';
    $email = isset($_POST['email']) ? $conexion->real_escape_string($_POST['email']) : '';
    $ins = isset($_POST['ins']) ? $conexion->real_escape_string($_POST['ins']) : '';
    $comunidad = isset($_POST['Comunidad']) ? $conexion->real_escape_string($_POST['Comunidad']) : '';
    $mensualidad = isset($_POST['Mensualidad']) ? $conexion->real_escape_string($_POST['Mensualidad']) : '';
    $mpago = isset($_POST['mpago']) ? $conexion->real_escape_string($_POST['mpago']) : '';
    
    // ================================================
    // VERIFICAR SI EL DOCUMENTO YA EXISTE EN LA BD
    // ================================================
    $sql_verificar = "SELECT id FROM usuarios WHERE documento = '$documento' LIMIT 1";
    $resultado_verificar = $conexion->query($sql_verificar);
    
    if ($resultado_verificar && $resultado_verificar->num_rows > 0) {
        // El documento ya existe, redirigir con error
        $conexion->close();
        ob_end_clean(); // Limpiar buffer
        header("Location: GestionUsuarios.php?error=documento_existente&documento=" . urlencode($documento));
        exit();
    }
    // ================================================
    
    // Extraer monto de la mensualidad para contabilidad
    preg_match('/\$([\d,.]+)/', $mensualidad, $matches);
    $monto_mensualidad = 0;
    if (isset($matches[1])) {
        $monto_mensualidad = str_replace(['.', ','], '', $matches[1]);
    }
    
    // Procesar la foto si se subió
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "Imagenes/fotos_usuarios/";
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
    
    // Para un nuevo usuario, el primer vencimiento es 30 días después de la inscripción
    $fecha_pago = $ins;
    $fecha_vencimiento = date('Y-m-d', strtotime($ins . ' +30 days'));
    
    // Calcular días restantes
    $fecha_actual = date('Y-m-d');
    $alerta_dias = floor((strtotime($fecha_vencimiento) - strtotime($fecha_actual)) / (60 * 60 * 24));
    
    // Insertar en la base de datos
    $sql = "INSERT INTO usuarios (nombre, apellidos, documento, familiar, ciudad, celular, email, ins, comunidad, mensualidad, mpago, foto, fecha_pago, fecha_vencimiento, alerta_dias) 
            VALUES ('$nombre', '$apellidos', '$documento', '$familiar', '$ciudad', '$celular', '$email', '$ins', '$comunidad', '$mensualidad', '$mpago', '$foto', '$fecha_pago', '$fecha_vencimiento', '$alerta_dias')";
    
    if ($conexion->query($sql) === TRUE) {
        $usuario_id = $conexion->insert_id;
        
        // Registrar en contabilidad
        $sql_contabilidad = "INSERT INTO contabilidad (tipo, plan, servicio, monto, fecha, descripcion) 
                            VALUES ('ingreso', '$comunidad', 'mensualidad', '$monto_mensualidad', '$fecha_pago', 'Inscripción de $nombre $apellidos - $mensualidad')";
        $conexion->query($sql_contabilidad);
        
        // Redirigir inmediatamente a la interfaz principal con mensaje de éxito
        header('Location: GestionUsuarios.php?registro=exito');
        exit();
    } else {
        // Mostrar error y redirigir
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el usuario: " . addslashes($conexion->error) . "',
                confirmButtonColor: '#ffc600'
            }).then(() => {
                window.location.href = 'GestionUsuarios.php';
            });
        </script>";
    }
    
    $conexion->close();
}

// Limpiar buffer de salida
ob_end_flush();
?>
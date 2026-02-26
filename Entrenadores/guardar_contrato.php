<?php
require_once 'verificar_sesion.php';
$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $nombre_contrato = $_POST['nombre_contrato'];
    $observaciones = $_POST['observaciones'];

    // Procesar archivo subido
    if (isset($_FILES['archivo_contrato']) && $_FILES['archivo_contrato']['error'] == 0) {
        $archivo_tmp = $_FILES['archivo_contrato']['tmp_name'];
        $archivo_nombre = $_FILES['archivo_contrato']['name'];
        $archivo_tipo = $_FILES['archivo_contrato']['type'];
        
        // Crear directorio para contratos si no existe
        $directorio_contratos = "contratos/";
        if (!is_dir($directorio_contratos)) {
            mkdir($directorio_contratos, 0777, true);
        }
        
        // Generar nombre único para el archivo
        $nombre_unico = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $archivo_nombre);
        $ruta_archivo = $directorio_contratos . $nombre_unico;
        
        // Mover archivo al directorio
        if (move_uploaded_file($archivo_tmp, $ruta_archivo)) {
            // Insertar en base de datos con la ruta del archivo
            $sql = "INSERT INTO contratos_usuario (usuario_id, nombre_contrato, archivo, observaciones) 
                    VALUES (?, ?, ?, NOW())";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("iss", $usuario_id, $ruta_archivo, $observaciones);
            
            if ($stmt->execute()) {
                header('Location: GestionUsuarios.php?contrato=exito');
                exit();
            } else {
                echo "Error al guardar en la base de datos: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error al subir el archivo.";
        }
    } else {
        echo "Error: No se subió ningún archivo o hubo un error en la subida.";
        if (isset($_FILES['archivo_contrato'])) {
            echo " Código de error: " . $_FILES['archivo_contrato']['error'];
        }
    }
} else {
    echo "Método de solicitud no válido.";
}

$conexion->close();
?>
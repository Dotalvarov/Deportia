<?php
session_start();
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo conectar a la base de datos. Intente más tarde.",
                confirmButtonText: "Entendido",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        });
    </script>';
    exit;
}

// Obtener datos del formulario
$nombre_completo = trim($_POST['nombre'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$contraseña = trim($_POST['contraseña'] ?? '');
$confirmar_contraseña = trim($_POST['confirmar_contraseña'] ?? '');
$codigo_seguridad = trim($_POST['codigo_seguridad'] ?? '');

// Validar campos
if (empty($nombre_completo) || empty($usuario) || empty($correo) || empty($contraseña) || empty($codigo_seguridad)) {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "warning",
                title: "Campos obligatorios",
                text: "Todos los campos son obligatorios",
                confirmButtonText: "Entendido",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        });
    </script>';
    exit;
}

// Validar email
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Correo inválido",
                text: "Por favor, ingresa un correo electrónico válido",
                confirmButtonText: "Corregir",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        });
    </script>';
    exit;
}

// Validar que las contraseñas coincidan
if ($contraseña !== $confirmar_contraseña) {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Contraseñas no coinciden",
                text: "Las contraseñas ingresadas no son iguales",
                confirmButtonText: "Corregir",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        });
    </script>';
    exit;
}

// Validar longitud de contraseña
if (strlen($contraseña) < 8) {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "warning",
                title: "Contraseña muy corta",
                text: "La contraseña debe tener al menos 8 caracteres",
                confirmButtonText: "Corregir",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        });
    </script>';
    exit;
}

// Iniciar transacción
$conexion->begin_transaction();

try {
    // Verificar código de seguridad
    $stmt = $conexion->prepare("SELECT id FROM codigos_seguridad WHERE codigo = ?");
    $stmt->bind_param("s", $codigo_seguridad);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows !== 1) {
        throw new Exception("Código de seguridad inválido");
    }
    $stmt->close();
    
    // Verificar si el usuario o correo ya existen
    $stmt = $conexion->prepare("SELECT id FROM administradores WHERE usuario = ? OR correo = ?");
    $stmt->bind_param("ss", $usuario, $correo);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        throw new Exception("El usuario o correo ya están registrados");
    }
    $stmt->close();
    
    // Hashear contraseña
    $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT);
    
    // Insertar nuevo administrador
    $stmt = $conexion->prepare("INSERT INTO administradores (nombre_completo, usuario, correo, contraseña) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre_completo, $usuario, $correo, $contraseña_hash);
    
    if (!$stmt->execute()) {
        throw new Exception("Error al registrar el administrador");
    }
    
    // Confirmar transacción
    $conexion->commit();
    
    // Iniciar sesión automáticamente
    $admin_id = $conexion->insert_id;
    $_SESSION['admin_id'] = $admin_id;
    $_SESSION['admin_nombre'] = $nombre_completo;
    $_SESSION['admin_usuario'] = $usuario;
    $_SESSION['admin_correo'] = $correo;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    
    // SweetAlert de éxito
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "success",
                title: "¡Registro exitoso!",
                html: "<b>' . htmlspecialchars($nombre_completo) . '</b><br>Tu cuenta ha sido creada correctamente",
                confirmButtonText: "Continuar",
                showConfirmButton: true,
                timer: 3000,
                timerProgressBar: true,
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
                    window.location.href = "Menú.html";
                }
            });
        });
    </script>';
    
} catch (Exception $e) {
    // Revertir transacción
    $conexion->rollback();
    
    // SweetAlert de error
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Error de registro",
                text: "' . addslashes($e->getMessage()) . '",
                confirmButtonText: "Intentar nuevamente",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        });
    </script>';
}

$conexion->close();
ob_end_flush();
?>
<?php 
session_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    // SweetAlert para error de conexión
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

// CORRECCIÓN: Cambiar 'usuario' por 'correo' para que coincida con el formulario
$correo_o_usuario = trim($_POST['correo'] ?? '');
$contraseña = trim($_POST['contraseña'] ?? '');

if ($correo_o_usuario === "" || $contraseña === "") {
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

// Buscar administrador
$stmt = $conexion->prepare("SELECT id, nombre_completo, usuario, correo, contraseña FROM administradores WHERE (usuario = ? OR correo = ?) AND activo = 1");
$stmt->bind_param("ss", $correo_o_usuario, $correo_o_usuario);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $nombre, $usuario_db, $correo_db, $contraseña_hash);
    $stmt->fetch();

    // Verificar contraseña
    if (password_verify($contraseña, $contraseña_hash)) {
        // Inicio exitoso
        $_SESSION['admin_id'] = $id;
        $_SESSION['admin_nombre'] = $nombre;
        $_SESSION['admin_usuario'] = $usuario_db;
        $_SESSION['admin_correo'] = $correo_db;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        
        // SweetAlert de éxito y redirección
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo '<script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: "success",
                    title: "¡Inicio exitoso!",
                    text: "Bienvenido, ' . addslashes($nombre) . '",
                    confirmButtonText: "Continuar",
                    showConfirmButton: true,
                    timer: 2000,
                    timerProgressBar: true,
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
                        window.location.href = "Menú.html";
                    }
                });
            });
        </script>';
        exit;
    } else {
        // Contraseña incorrecta
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo '<script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: "error",
                    title: "Error de inicio de sesión",
                    text: "Usuario o contraseña incorrectos",
                    confirmButtonText: "Intentar nuevamente",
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
} else {
    // Usuario no encontrado
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Usuario no encontrado",
                text: "El usuario o correo no están registrados",
                confirmButtonText: "Registrarse",
                showCancelButton: true,
                cancelButtonText: "Intentar nuevamente",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "registro.html";
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.history.back();
                }
            });
        });
    </script>';
    exit;
}

$stmt->close();
$conexion->close();
?>
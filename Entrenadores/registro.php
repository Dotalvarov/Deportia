<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    // SweetAlert para error de conexión
    echo '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error de Conexión</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: "error",
                    title: "Error de conexión",
                    text: "No se pudo conectar a la base de datos. Intente más tarde.",
                    confirmButtonText: "Entendido",
                    confirmButtonColor: "#f4c430",
                    background: "#ffffff",
                    color: "#1e3a8a",
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "registro.php";
                    }
                });
            });
        </script>
    </body>
    </html>';
    exit();
}

$errores = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contraseña = trim($_POST['contraseña']);
    $confirmar_contraseña = trim($_POST['confirmar_contraseña']);

    // Validaciones
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no es válido";
    }
    
    if (strlen($contraseña) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres";
    }
    
    if ($contraseña !== $confirmar_contraseña) {
        $errores[] = "Las contraseñas no coinciden";
    }
    
    // Verificar si el correo ya existe
    if (empty($errores)) {
        $stmt = $conexion->prepare("SELECT id FROM usuarios_sistema WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errores[] = "Este correo ya está registrado";
        }
        $stmt->close();
    }
    
    if (empty($errores)) {
        // Hash de la contraseña
        $hash_contraseña = password_hash($contraseña, PASSWORD_DEFAULT);
        
        // Insertar usuario
        $stmt = $conexion->prepare("INSERT INTO usuarios_sistema (nombre, correo, contraseña) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $hash_contraseña);
        
        if ($stmt->execute()) {
            $success = true;
            $mensaje_exito = "Usuario registrado exitosamente. Ahora puedes iniciar sesión.";
        } else {
            $errores[] = "Error al registrar el usuario";
        }
        $stmt->close();
    }
    
    // Si hay errores, mostrarlos con SweetAlert
    if (!empty($errores)) {
        echo '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error de Registro</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: "error",
                        title: "Error de registro",
                        html: "' . implode("<br>", array_map('htmlspecialchars', $errores)) . '",
                        confirmButtonText: "Intentar nuevamente",
                        confirmButtonColor: "#f4c430",
                        background: "#ffffff",
                        color: "#1e3a8a",
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "registro.php";
                        }
                    });
                });
            </script>
        </body>
        </html>';
        exit();
    }
    
    // Si fue exitoso
    if ($success) {
        echo '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registro Exitoso</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: "success",
                        title: "¡Registro exitoso!",
                        html: "' . htmlspecialchars($mensaje_exito) . '",
                        confirmButtonText: "Iniciar sesión",
                        confirmButtonColor: "#f4c430",
                        background: "#ffffff",
                        color: "#1e3a8a",
                        allowOutsideClick: false,
                        timer: 3000,
                        timerProgressBar: true
                    }).then((result) => {
                        if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
                            window.location.href = "login.php";
                        }
                    });
                });
            </script>
        </body>
        </html>';
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Deportia</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Lato", sans-serif;
            background-color: #e7e7e7;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .register-container {
            background-color: #ffffff;
            padding: 50px 60px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            border-top: 6px solid #f4c430;
            max-width: 500px;
            width: 90%;
        }
        
        h2 {
            color: #1e3a8a;
            font-size: 32px;
            margin-bottom: 25px;
            font-weight: 700;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 6px;
            color: #374151;
            font-weight: 500;
            font-size: 15px;
        }
        
        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            font-family: "Lato", sans-serif;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #f4c430;
            box-shadow: 0 0 0 3px rgba(244, 196, 48, 0.2);
        }
        
        .btn-register {
            background-color: #f4c430;
            color: #1e3a8a;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s;
            font-family: "Lato", sans-serif;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            background-color: #e6b625;
            transform: translateY(-2px);
        }
        
        .btn-register:active {
            transform: translateY(0);
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #6b7280;
            font-size: 15px;
        }
        
        .login-link a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .login-link a:hover {
            color: #f4c430;
            text-decoration: underline;
        }
        
        .separator {
            display: block;
            width: 60px;
            height: 3px;
            background-color: #f4c430;
            margin: 0 auto 25px;
            border-radius: 2px;
        }
        
        .password-note {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
        }
        
        /* SweetAlert personalización */
        .swal2-popup {
            font-family: "Lato", sans-serif !important;
            border-radius: 12px !important;
        }
        .swal2-confirm {
            background-color: #f4c430 !important;
            color: #1e3a8a !important;
            font-weight: 700 !important;
            border: none !important;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Registro de Entrenador</h2>
        <div class="separator"></div>
        
        <form id="registerForm" method="POST" action="">
            <div class="form-group">
                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Ingresa tu nombre completo">
            </div>
            
            <div class="form-group">
                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" name="correo" required placeholder="usuario@ejemplo.com">
            </div>
            
            <div class="form-group">
                <label for="contraseña">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" required minlength="8" placeholder="Mínimo 8 caracteres">
                <div class="password-note">La contraseña debe tener al menos 8 caracteres</div>
            </div>
            
            <div class="form-group">
                <label for="confirmar_contraseña">Confirmar contraseña:</label>
                <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" required placeholder="Repite tu contraseña">
            </div>
            
            <button type="submit" class="btn-register">Registrarse</button>
        </form>
        
        <div class="login-link">
            ¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a>
        </div>
    </div>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    
    <script>
        // Validación en el front-end
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const nombre = this.querySelector('#nombre').value.trim();
            const correo = this.querySelector('#correo').value.trim();
            const contraseña = this.querySelector('#contraseña').value.trim();
            const confirmarContraseña = this.querySelector('#confirmar_contraseña').value.trim();
            
            let errores = [];
            
            if (!nombre) errores.push("El nombre es obligatorio");
            if (!correo) errores.push("El correo electrónico es obligatorio");
            if (!contraseña) errores.push("La contraseña es obligatoria");
            if (contraseña && contraseña.length < 8) errores.push("La contraseña debe tener al menos 8 caracteres");
            if (contraseña !== confirmarContraseña) errores.push("Las contraseñas no coinciden");
            
            if (errores.length > 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Validación del formulario',
                    html: errores.join('<br>'),
                    confirmButtonText: 'Corregir',
                    confirmButtonColor: '#f4c430',
                    background: '#ffffff',
                    color: '#1e3a8a'
                });
            }
        });
    </script>
</body>
</html>
<?php $conexion->close(); ?>
<?php
session_start();

// Si ya está autenticado, redirigir al menú
if (isset($_SESSION['usuario_autenticado']) && $_SESSION['usuario_autenticado'] === true) {
    header("Location: GestionUsuarios.php");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = trim($_POST['correo']);
    $contraseña = trim($_POST['contraseña']);
    
    if (empty($correo) || empty($contraseña)) {
        $error = "Por favor completa todos los campos";
    } else {
        // Buscar usuario
        $stmt = $conexion->prepare("SELECT id, nombre, correo, contraseña, activo FROM usuarios_sistema WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $nombre, $correo_db, $hash_contraseña, $activo);
            $stmt->fetch();
            
            if ($activo == 0) {
                $error = "Esta cuenta está desactivada";
            } elseif (password_verify($contraseña, $hash_contraseña)) {
                // Autenticación exitosa
                $_SESSION['usuario_autenticado'] = true;
                $_SESSION['usuario_id'] = $id;
                $_SESSION['usuario_nombre'] = $nombre;
                $_SESSION['usuario_correo'] = $correo_db;
                
                // SweetAlert de éxito
                echo '<!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Redireccionando...</title>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                </head>
                <body>
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            Swal.fire({
                                icon: "success",
                                title: "¡Inicio de sesión exitoso!",
                                html: "Bienvenido, <b>' . htmlspecialchars($nombre) . '</b>",
                                confirmButtonText: "Continuar",
                                confirmButtonColor: "#f4c430",
                                background: "#ffffff",
                                color: "#1e3a8a",
                                allowOutsideClick: false,
                                timer: 2000,
                                timerProgressBar: true
                            }).then((result) => {
                                if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
                                    window.location.href = "Menú.html";
                                }
                            });
                        });
                    </script>
                </body>
                </html>';
                exit();
            } else {
                $error = "Credenciales incorrectas";
            }
        } else {
            $error = "Credenciales incorrectas";
        }
        $stmt->close();
    }
}

// Si hay error, mostrar SweetAlert
if ($error) {
    echo '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: "error",
                    title: "Error de inicio de sesión",
                    text: "' . htmlspecialchars($error) . '",
                    confirmButtonText: "Intentar nuevamente",
                    confirmButtonColor: "#f4c430",
                    background: "#ffffff",
                    color: "#1e3a8a",
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "login.php";
                    }
                });
            });
        </script>
    </body>
    </html>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Deportia</title>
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
        
        .login-container {
            background-color: #ffffff;
            padding: 50px 60px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            border-top: 6px solid #f4c430;
            max-width: 450px;
            width: 90%;
            text-align: center;
        }
        
        .logo {
            margin-bottom: 30px;
        }
        
        .logo img {
            max-height: 80px;
            width: auto;
        }
        
        h2 {
            color: #1e3a8a;
            font-size: 32px;
            margin-bottom: 25px;
            font-weight: 700;
        }
        
        .form-group {
            margin-bottom: 22px;
            text-align: left;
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
        
        .btn-login {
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
        
        .btn-login:hover {
            background-color: #e6b625;
            transform: translateY(-2px);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .register-link {
            margin-top: 25px;
            color: #6b7280;
            font-size: 15px;
        }
        
        .register-link a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .register-link a:hover {
            color: #f4c430;
            text-decoration: underline;
        }
        
        .separator {
            display: block;
            width: 60px;
            height: 3px;
            background-color: #f4c430;
            margin: 25px auto;
            border-radius: 2px;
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
    <div class="login-container">
        <div class="logo">
            <img src="Imagenes/Menú/logo.png" alt="Deportia">
        </div>
        
        <h2>Iniciar Sesión</h2>
        <div class="separator"></div>
        
        <form id="loginForm" method="POST" action="">
            <div class="form-group">
                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" name="correo" required placeholder="usuario@ejemplo.com">
            </div>
            
            <div class="form-group">
                <label for="contraseña">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" required placeholder="Ingresa tu contraseña">
            </div>
            
            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>
        
        <div class="register-link">
            ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
        </div>
    </div>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    
    <script>
        // Validación en el front-end
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const correo = this.querySelector('#correo').value.trim();
            const contraseña = this.querySelector('#contraseña').value.trim();
            
            if (!correo || !contraseña) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos incompletos',
                    text: 'Por favor, completa todos los campos',
                    confirmButtonText: 'Entendido',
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
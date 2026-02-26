<?php
require_once 'verificar_sesion.php';
// Iniciar buffer de salida
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Si se está enviando el formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $id = intval($_POST['id']);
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
    
    // Procesar la foto
    $foto = $_POST['foto_actual']; // Mantener la foto actual por defecto
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/fotos_usuarios/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Eliminar la foto anterior si existe
        if (!empty($_POST['foto_actual']) && file_exists($_POST['foto_actual'])) {
            unlink($_POST['foto_actual']);
        }
        
        $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '_' . $documento . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $foto = $target_file;
        }
    }
    
    // Actualizar en la base de datos
    $sql = "UPDATE usuarios SET 
            nombre = '$nombre',
            apellidos = '$apellidos',
            documento = '$documento',
            familiar = '$familiar',
            ciudad = '$ciudad',
            celular = '$celular',
            email = '$email',
            ins = '$ins',
            comunidad = '$comunidad',
            mensualidad = '$mensualidad',
            mpago = '$mpago',
            foto = '$foto'
            WHERE id = $id";
    
    if ($conexion->query($sql) === TRUE) {
        // Redirigir inmediatamente a la interfaz principal
        header('Location: GestionUsuarios.php?editado=exito');
        exit();
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar el usuario',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }
}

// Obtener datos del usuario para editar
$usuario = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $resultado = $conexion->query($sql);
    
    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
    } else {
        header('Location: GestionUsuarios.php');
        exit();
    }
} else {
    header('Location: GestionUsuarios.php');
    exit();
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400" />
    <script src="JavaScript/sweetalert2.all.min.js"></script>
    <style>
        /* Reutilizar los mismos estilos de GestionUsuarios.php */
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap');
        
        * {
        margin: 0; padding: 0; box-sizing: border-box;
        }

        body {
        background-color: #e7e7e7;
        font-family: "Lato", sans-serif;
        padding-bottom: 20px; 
        }
        
        nav { 
            background-color: #fff;
            box-shadow: 3px 3px 5px rgba(0, 0, 0, 0.1); 
            }

        nav ul { 
            list-style: none;
            display: flex;
            justify-content: flex-end;
            width: 100%;
             }

        nav li { 
            height: 70px;
         }

        nav a { 
            height: 100%; 
            padding: 0 20px; 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            color: #000; 
        }

        nav a:hover { 
            color: #038cce; 
        }

        .material-symbols-outlined { 
            font-size: 20px; 
        }

        #Logoo { 
            margin-right: auto; 
            padding: 0 30px; 
            display: flex; 
            align-items: center; 
        }

        #Logoo img { 
            height: 100%; 
            width: 80%; 
            object-fit: contain; 
        }

        #marca { 
            background-color: #ffc600; 
            border-radius: 10px; 
        }
        
        #sect { 
            background: #fff; 
            padding: 25px; 
            border-radius: 15px; 
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08); 
            width: 90%; 
            margin: 5% auto; 
        }

        h1 { 
            text-align: center; 
            color: #333; 
            margin-bottom: 25px; 
        }
        
        .pregs { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
            width: 100%; 
            margin-bottom: 25px; 
        }

        .pregs input, .pregs select { 
            width: 100%; 
            padding: 12px; 
            font-size: 14px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
        }
        
        .btns { 
            height: 45px;
            background-color: #ffc600; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold; 
        }

        .btn-cancelar { 
            height: 45px;
            background-color: #6c757d; 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold; 
            text-decoration: none; 
            display: inline-block; 
            margin-left: 10px; 
        }

        .btn-cancelar:hover { 
            background-color: #5a6268; 
        }
        
        .file-input-container { 
            position: relative; 
            grid-column: span 2; 
        }

        .custom-file-input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            background-color: white; 
            cursor: pointer; 
        }

        .custom-file-input::file-selector-button { 
            background-color: #038cce; 
            color: white; 
            border: none; 
            padding: 8px 16px; 
            border-radius: 4px; 
            margin-right: 10px; 
            cursor: pointer; 
        }
        
        .custom-file-input::file-selector-button:hover { 
            background-color: #0278b8; 
        }
        
        .foto-actual { 
            width: 100px; 
            height: 120px; 
            object-fit: cover; 
            border-radius: 10px; 
            border: 2px solid #ffc600; 
            margin-top: 10px; 
        }
    </style>
</head>
<body>

    <nav>
        <ul>
            <li id="Logoo">
                <img src="Imagenes/Menú/logo.png" alt="Logo del Gimnasio">
            </li>
            <li>
                <a href="Menú.html">
                    <span class="material-symbols-outlined">fitness_center</span>
                    Menú
                </a>
            </li>
            <li>
                <a id="marca" href="GestionUsuarios.php">
                    <span class="material-symbols-outlined">manage_accounts</span>
                    Gestión de Usuarios
                </a>
            </li>
        </ul>
    </nav>

    <section id="sect">
        <h1>Editar Usuario</h1>

 <form class="pregs" action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
    <input type="hidden" name="foto_actual" value="<?php echo $usuario['foto']; ?>">

    <input type="text" id="nombre" name="nombre" placeholder="Nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
    <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos" value="<?php echo htmlspecialchars($usuario['apellidos']); ?>" required>
    <input type="number" id="cc" name="documento" placeholder="N° Documento" value="<?php echo htmlspecialchars($usuario['documento']); ?>" required>
    <input type="text" id="cuidador" name="familiar" placeholder="Familiar / Acudiente" value="<?php echo htmlspecialchars($usuario['familiar']); ?>">
    <input type="text" id="ciudad" name="ciudad" placeholder="Ciudad" value="<?php echo htmlspecialchars($usuario['ciudad']); ?>">
    <input type="number" id="Celular" name="celular" placeholder="Teléfono" value="<?php echo htmlspecialchars($usuario['celular']); ?>">
    <input type="email" id="email" name="email" placeholder="Correo electrónico" value="<?php echo htmlspecialchars($usuario['email']); ?>">
    <input type="date" id="ins" name="ins" placeholder="Fecha inscripción" value="<?php echo htmlspecialchars($usuario['ins']); ?>" required>
    
    <!-- COMUNIDAD - TODAS LAS OPCIONES -->
    <select id="Comunidad" name="Comunidad" required>
        <option value="">Selecciona la comunidad</option>
        <option value="Alto Rendimiento" <?php echo $usuario['comunidad'] == 'Alto Rendimiento' ? 'selected' : ''; ?>>Alto Rendimiento</option>
        <option value="Arriendo Tienda" <?php echo $usuario['comunidad'] == 'Arriendo Tienda' ? 'selected' : ''; ?>>Arriendo Tienda</option>
        <option value="Ocasional" <?php echo $usuario['comunidad'] == 'Ocasional' ? 'selected' : ''; ?>>Ocasional</option>
        <option value="Ocasional Efectivo" <?php echo $usuario['comunidad'] == 'Ocasional Efectivo' ? 'selected' : ''; ?>>Ocasional Efectivo</option>
        <option value="Personalizados" <?php echo $usuario['comunidad'] == 'Personalizados' ? 'selected' : ''; ?>>Personalizados</option>
        <option value="Internacional" <?php echo $usuario['comunidad'] == 'Internacional' ? 'selected' : ''; ?>>Internacional</option>
        <option value="Fitnes" <?php echo $usuario['comunidad'] == 'Fitnes' ? 'selected' : ''; ?>>Fitness</option>
        <option value="Esencial familiar" <?php echo $usuario['comunidad'] == 'Esencial familiar' ? 'selected' : ''; ?>>Esencial familiar</option>
        <option value="Nutrición" <?php echo $usuario['comunidad'] == 'Nutrición' ? 'selected' : ''; ?>>Nutrición</option>
        <option value="Liga Antioqueña" <?php echo $usuario['comunidad'] == 'Liga Antioqueña' ? 'selected' : ''; ?>>Liga Antioqueña</option>
    </select>
    
<select name="Mensualidad" id="Mensualidad" required>
    <option value="">Selecciona la mensualidad</option>
    <?php
    $mensualidades = [
        "Padres Inter - \$50.000",
        "Reserva cancha - \$60.000",
        "Alto Rendimiento Básico - \$160.000",
        "Alto Rendimiento Fútbol - \$250.000",
        "Alto Rendimiento - \$750.000",
        "Personalizados - \$100.000",
        "Fisioterapia - \$80.000",
        "Fisioterapia Inter - \$50.000",
        "Nutrición - \$160.000",
        "Iniciación - \$100.000",
        "Iniciación (Matrícula) - \$350.000",
        "Clase - \$15.000",
        "Esencial familiar - \$90.000",
        "Fitness - \$100.000"
    ];
    
    foreach ($mensualidades as $mensualidad_option) {
        $selected = ($usuario['mensualidad'] == $mensualidad_option) ? 'selected' : '';
        echo "<option value=\"$mensualidad_option\" $selected>$mensualidad_option</option>";
    }
    ?>
</select>
    
    <select id="mpago" name="mpago" required>
        <option value="">Selecciona el metodo de pago</option>
        <option value="Transferencia" <?php echo $usuario['mpago'] == 'Transferencia' ? 'selected' : ''; ?>>Transferencia</option>
        <option value="Efectivo" <?php echo $usuario['mpago'] == 'Efectivo' ? 'selected' : ''; ?>>Efectivo</option>
    </select>
    
    <div class="file-input-container">
        <input type="file" id="file-input" name="foto" accept="image/png, image/jpeg, image/jpg" class="custom-file-input"/>
        <?php if (!empty($usuario['foto']) && file_exists($usuario['foto'])): ?>
            <p>Foto actual:</p>
            <img src="<?php echo $usuario['foto']; ?>" class="foto-actual" alt="Foto actual">
        <?php endif; ?>
    </div>
    
    <input type="submit" name="actualizar" id="btnActualizar" class="btns" value="Actualizar Usuario">
    <a href="GestionUsuarios.php" class="btn-cancelar">Cancelar</a>
</form>
    </section>

</body>
</html>

<?php ob_end_flush(); ?>
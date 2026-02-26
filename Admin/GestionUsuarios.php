<?php
require_once 'verificar_sesion.php';
// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Variables para búsqueda y filtros
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';
$filtro_comunidad = isset($_GET['filtro_comunidad']) ? $_GET['filtro_comunidad'] : '';
$filtro_mensualidad = isset($_GET['filtro_mensualidad']) ? $_GET['filtro_mensualidad'] : '';

// Actualizar los días restantes automáticamente
$fecha_actual = date('Y-m-d');
$sql_actualizar = "UPDATE usuarios SET alerta_dias = DATEDIFF(fecha_vencimiento, '$fecha_actual')";
$conexion->query($sql_actualizar);

// Construir consulta con filtros
$sql_where = "WHERE 1=1";
if (!empty($busqueda)) {
    $sql_where .= " AND (nombre LIKE '%$busqueda%' OR apellidos LIKE '%$busqueda%' OR documento LIKE '%$busqueda%')";
}
if (!empty($filtro_comunidad)) {
    $sql_where .= " AND comunidad = '$filtro_comunidad'";
}
if (!empty($filtro_mensualidad)) {
    $sql_where .= " AND mensualidad = '$filtro_mensualidad'";
}

// Obtener usuarios para la tabla
$sql_usuarios = "SELECT * FROM usuarios $sql_where ORDER BY nombre DESC";
$resultado_usuarios = $conexion->query($sql_usuarios);

// Verificar si hay un usuario con documento duplicado (para mostrar alerta)
if (isset($_GET['error']) && $_GET['error'] == 'documento_existente') {
    $documento_duplicado = isset($_GET['documento']) ? $_GET['documento'] : '';
}
?>
<!DOCTYPE html>
<html lang="es" translate="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400" />
    <script src="JavaScript/sweetalert2.all.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        .pregs input,
        .pregs select {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .btns {
            background-color: #ffc600;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .tablaa {
            width: 100%;
            overflow-x: auto;
            padding: 5px;
        }

        .tablaa::-webkit-scrollbar {
            height: 8px;
        }

        .tablaa::-webkit-scrollbar-thumb {
            background-color: #c0c0c0;
            border-radius: 10px;
        }

        .tablaa::-webkit-scrollbar-track {
            background-color: #f1f1f1;
        }

        #tabla {
            min-width: 1600px;
            width: 100%;
            border-collapse: collapse;
        }

        #tabla th,
        #tabla td {
            border: 1px solid #c0c0c0;
            padding: 10px;
            white-space: nowrap;
            vertical-align: middle;
        }

        #tabla th {
            background-color: #038cce;
            color: white;
        }

        #tabla tr:hover {
            background-color: #f8f9fb;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0px;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 80%;
            height: 97.4%;
            max-width: 700px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            position: relative;
            top: -60px;
        }

        .close-modal {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 30px;
            cursor: pointer;
            color: #666;
        }

        .close-modal:hover {
            color: #000;
        }

        .modal-body {
            display: flex;
            gap: 30px;
            margin-top: 20px;
        }

        .foto-usuario {
            width: 200px;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ffc600;
        }

        .datos-usuario {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .dato-item {
            margin-bottom: 10px;
        }

        .dato-label {
            font-weight: bold;
            color: #038cce;
            display: block;
            margin-bottom: 5px;
        }

        .dato-valor {
            color: #333;
        }

        .barra-busqueda {
            background: #fff;
            padding: 20px;
            height: 235px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            width: 90%;
            margin: 20px auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .barra-busqueda input,
        .barra-busqueda select {
            position: relative;
            margin-top: 5px;
            left: 450px;
            width: 285px;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .btn-buscar {
            position: relative;
            left: 550px;
            top: 15px;
            background-color: #038cce;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-buscar:hover {
            background-color: #0278b8;
        }

        .btn-ver {
            background-color: #038cce;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }

        .btn-ver:hover {
            background-color: #0278b8;
        }

        .btn-pagar {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }

        .btn-pagar:hover {
            background-color: #218838;
        }

        .btn-editar {
            background-color: #ffc107;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }

        .btn-editar:hover {
            background-color: #e0a800;
        }

        .btn-eliminar {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }

        .btn-eliminar:hover {
            background-color: #c82333;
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

        #tabla td:last-child {
            text-align: center;
        }

        /* Estilos para el botón de pago extra */
        .btn-pago-extra {
            background-color: #9c27b0;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }

        .btn-pago-extra:hover {
            background-color: #7b1fa2;
        }

        /* Estilos para los modales */
        .modal-pago-extra {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content-pago-extra {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 80%;
            max-width: 500px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }

        /* Estilos para la sección de comprobantes */
        .file-upload-area {
            border: 2px dashed #038cce;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 5px;
        }

        .file-upload-area:hover {
            background: #f8f9fa;
            border-color: #0278b8;
        }

        .comprobante-card {
            background: white;
            padding: 5px;
            margin-bottom: 10px;
            border-radius: 8px;
            border-left: 4px solid #038cce;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .comprobante-card:hover {
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }

        /* Scrollbar personalizado para lista de comprobantes */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c0c0c0;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a0a0a0;
        }

        .metodo-pago-icon {
            font-size: 20px;
            margin-right: 10px;
        }

        /* Estilos para badges de estado */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 4px;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-warning {
            background-color: #ffc107;
            color: black;
        }

        .badge-info {
            background-color: #17a2b8;
            color: white;
        }

        /* Animación para nuevos elementos */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .comprobante-card {
            animation: fadeInUp 0.3s ease-out;
        }
        #modalVerComprobantes {
            display: none !important;
        }

        /* Estilo para botón Volver */
        .btn-volver {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-left: 10px;
        }

        .btn-volver:hover {
            background-color: #5a6268;
        }

        /* Estilo para contenedor de botones en modal */
        .botones-modal {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: flex-end;
        }
        
        /* Estilos para tarjetas de contratos */
        .contrato-card {
            background: white;
            padding: 5px;
            margin-bottom: 10px;
            border-radius: 8px;
            border-left: 4px solid #20c997;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .contrato-card:hover {
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    <!-- Script para mostrar mensajes -->
    <?php
    if (isset($_GET['pago']) && $_GET['pago'] == 'exito') {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Pago registrado!',
                text: 'El pago ha sido registrado exitosamente.',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }
    
    if (isset($_GET['registro']) && $_GET['registro'] == 'exito') {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Usuario registrado!',
                text: 'El usuario ha sido registrado exitosamente.',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }

    if (isset($_GET['eliminado']) && $_GET['eliminado'] == 'exito') {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Usuario eliminado!',
                text: 'El usuario ha sido eliminado exitosamente.',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }

    if (isset($_GET['editado']) && $_GET['editado'] == 'exito') {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Usuario actualizado!',
                text: 'El usuario ha sido actualizado exitosamente.',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }

    if (isset($_GET['pago_extra']) && $_GET['pago_extra'] == 'exito') {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Pago extra registrado!',
                text: 'El pago extra ha sido registrado exitosamente.',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }

    if (isset($_GET['comprobante']) && $_GET['comprobante'] == 'exito') {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Comprobante registrado!',
                text: 'El comprobante ha sido registrado exitosamente.',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }

    if (isset($_GET['contrato']) && $_GET['contrato'] == 'exito') {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Contrato registrado!',
                text: 'El contrato ha sido registrado exitosamente.',
                confirmButtonColor: '#ffc600'
            });
        </script>";
    }

    // Mostrar SweetAlert si el documento ya existe
    if (isset($_GET['error']) && $_GET['error'] == 'documento_existente') {
        $documento_duplicado = isset($_GET['documento']) ? $_GET['documento'] : '';
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: '¡Documento ya registrado!',
                html: 'El documento <b>" . htmlspecialchars($documento_duplicado) . "</b> ya se encuentra registrado en el sistema.<br><br>Por favor, verifica el número de documento.',
                confirmButtonColor: '#ffc600',
                confirmButtonText: 'Entendido'
            });
        </script>";
    }
    ?>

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
            <li><a id="marca" href="GestionUsuarios.php"><span class="material-symbols-outlined">manage_accounts</span>Gestión de Usuarios</a></li>
            <li><a href="Ghumana.php"><span class="material-symbols-outlined">diversity_3</span>Gestión Humana</a></li>
            <li><a href="Finanzas.php"><span class="material-symbols-outlined">finance_mode</span>Finanzas</a></li>
<li>
            <a href="logout.php" style="color: #dc3545;">
                <span class="material-symbols-outlined">logout</span>
                Cerrar Sesión</a>
        </li>
        </ul>
    </nav>

    <section id="sect">
        <h1>Registro Usuarios</h1>

        <form class="pregs" action="guardarusuarios.php" method="POST" enctype="multipart/form-data" id="formRegistro">
            <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>
            <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos" required>
            <input type="number" id="cc" name="documento" placeholder="N° Documento" required>
            <input type="text" id="cuidador" name="familiar" placeholder="Familiar / Acudiente">
            <input type="text" id="ciudad" name="ciudad" placeholder="Ciudad">
            <input type="number" id="Celular" name="celular" placeholder="Teléfono">
            <input type="email" id="email" name="email" placeholder="Correo electrónico">
            <input type="date" id="ins" name="ins" placeholder="Fecha inscripción" required>
            <select id="Comunidad" name="Comunidad" required>
                <option value="">Selecciona la comunidad</option>
                <option>Alto Rendimiento</option>
                <option>Arriendo Tienda</option>
                <option>Ocasional</option>
                <option>Personalizados</option>
                <option>Internacional</option>
                <option>Fitness</option>
                <option>Esencial familiar</option>
                <option>Nutrición</option>
                <option>Liga Antioqueña</option>
                <option>Esencial familiar</option>
            </select>
            <select name="Mensualidad" id="Mensualidad" required>
                <option value="">Selecciona la mensualidad</option>
                <option>Padres Inter - $50.000</option>
                <option>Reserva cancha - $60.000</option>
                <option>Fitness - $100.000</option>
                <option>Alto Rendimiento Básico - $160.000</option>
                <option>Alto Rendimiento Fútbol - $250.000</option>
                <option>Alto Rendimiento - $750.000</option>
                <option>Personalizados - $100.000</option>
                <option>Iniciación - $100.000</option>
                <option>Iniciación (Matrícula) - $350.000</option>
                <option>Clase - $15.000</option>
                <option>Esencial familiar - $90.000</option>
            </select>
            <select id="mpago" name="mpago" required>
                <option value="">Selecciona el metodo de pago</option>
                <option>Transferencia</option>
                <option>Efectivo</option>
            </select>
            <div class="file-input-container">
                <input type="file" id="file-input" name="foto" accept="image/png, image/jpeg, image/jpg" class="custom-file-input"/>
            </div>
            <input type="submit" id="btnAgregar" class="btns" value="Agregar">
        </form>
    </section>

    <!-- Barra de búsqueda y filtros -->
    <div class="barra-busqueda">
        <form method="GET" action="">
            <input type="text" name="busqueda" placeholder="Buscar por nombre o documento" value="<?php echo htmlspecialchars($busqueda); ?>">
            <select name="filtro_comunidad">
                <option value="">Todas las comunidades</option>
                <option value="Alto Rendimiento" <?php echo $filtro_comunidad == 'Alto Rendimiento' ? 'selected' : ''; ?>>Alto Rendimiento</option>
                <option value="Arriendo Tienda" <?php echo $filtro_comunidad == 'Arriendo Tienda' ? 'selected' : ''; ?>>Arriendo Tienda</option>
                <option value="Ocasional" <?php echo $filtro_comunidad == 'Ocasional' ? 'selected' : ''; ?>>Ocasional</option>
                <option value="Personalizados" <?php echo $filtro_comunidad == 'Personalizados' ? 'selected' : ''; ?>>Personalizados</option>
                <option value="Internacional" <?php echo $filtro_comunidad == 'Internacional' ? 'selected' : ''; ?>>Internacional</option>
                <option value="Fitness" <?php echo $filtro_comunidad == 'Fitness' ? 'selected' : ''; ?>>Fitness</option>
                <option value="Esencial familiar" <?php echo $filtro_comunidad == 'Esencial familiar' ? 'selected' : ''; ?>>Esencial familiar</option>
                <option value="Nutrición" <?php echo $filtro_comunidad == 'Nutrición' ? 'selected' : ''; ?>>Nutrición</option>
                <option value="Liga Antioqueña" <?php echo $filtro_comunidad == 'Liga Antioqueña' ? 'selected' : ''; ?>>Liga Antioqueña</option>
           </select>
            <select name="filtro_mensualidad">
                <option value="">Todas las mensualidades</option>
                <option value="Padres Inter - $50.000" <?php echo $filtro_mensualidad == 'Padres Inter - $50.000' ? 'selected' : ''; ?>>Padres Inter - $50.000</option>
                <option value="Reserva cancha - $60.000" <?php echo $filtro_mensualidad == 'Reserva cancha - $60.000' ? 'selected' : ''; ?>>Reserva cancha - $60.000</option>
                <option value="Fitness - $100.000" <?php echo $filtro_mensualidad == 'Fitness - $100.000' ? 'selected' : ''; ?>>Fitness - $100.000</option>
                <option value="Alto Rendimiento Básico - $160.000" <?php echo $filtro_mensualidad == 'Alto Rendimiento Básico - $160.000' ? 'selected' : ''; ?>>Alto Rendimiento Básico - $160.000</option>
                <option value="Alto Rendimiento Fútbol - $250.000" <?php echo $filtro_mensualidad == 'Alto Rendimiento Fútbol - $250.000' ? 'selected' : ''; ?>>Alto Rendimiento Fútbol - $250.000</option>
                <option value="Alto Rendimiento - $750.000" <?php echo $filtro_mensualidad == 'Alto Rendimiento - $750.000' ? 'selected' : ''; ?>>Alto Rendimiento - $750.000</option>
                <option value="Personalizados - $100.000" <?php echo $filtro_mensualidad == 'Personalizados - $100.000' ? 'selected' : ''; ?>>Personalizados - $100.000</option>
                <option value="Iniciación - $100.000" <?php echo $filtro_mensualidad == 'Iniciación - $100.000' ? 'selected' : ''; ?>>Iniciación - $100.000</option>
                <option value="Iniciación (Matrícula) - $350.000" <?php echo $filtro_mensualidad == 'Iniciación (Matrícula) - $350.000' ? 'selected' : ''; ?>>Iniciación (Matrícula) - $350.000</option>
                <option value="Clase - $15.000" <?php echo $filtro_mensualidad == 'Clase - $15.000' ? 'selected' : ''; ?>>Clase - $15.000</option>
                <option value="Esencial familiar - $90.000" <?php echo $filtro_mensualidad == 'Esencial familiar - $90.000' ? 'selected' : ''; ?>>Esencial familiar - $90.000</option>
            </select>
            <button type="submit" class="btn-buscar">Buscar</button>
        </form>
    </div>

    <div class="tablaa">
        <table id="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Identificación</th>
                    <th>Familiar</th>
                    <th>Ciudad</th>
                    <th>Teléfono</th>
                    <th>Correo electrónico</th>
                    <th>Fecha inscripción</th>
                    <th>Comunidad</th>
                    <th>Mensualidad</th>
                    <th>Fecha Pago</th>
                    <th>Fecha Vencimiento</th>
                    <th>Alerta días</th>
                    <th>Metodo de Pago</th>
                    <th>Pagos Extras</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="casillas">
                <?php if ($resultado_usuarios && $resultado_usuarios->num_rows > 0): ?>
                    <?php while($usuario = $resultado_usuarios->fetch_assoc()): 
                        $alerta_dias = $usuario['alerta_dias'];
                        $clase_color = '';
                        
                        if ($alerta_dias <= 0) {
                            $clase_color = 'style="color: red; font-weight: bold;"';
                            $texto_dias = $alerta_dias . ' días (VENCIDO)';
                        } elseif ($alerta_dias <= 5) {
                            $clase_color = 'style="color: orange; font-weight: bold;"';
                            $texto_dias = $alerta_dias . ' días (PRÓXIMO A VENCER)';
                        } else {
                            $clase_color = 'style="color: green;"';
                            $texto_dias = $alerta_dias . ' días';
                        }
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['apellidos']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['documento']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['familiar']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['ciudad']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['celular']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['ins']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['comunidad']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['mensualidad']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['fecha_pago']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['fecha_vencimiento']); ?></td>
                            <td <?php echo $clase_color; ?>><?php echo $texto_dias; ?></td>
                            <td><?php echo htmlspecialchars($usuario['mpago']); ?></td>
                            <td>
                                <button class="btn-pago-extra" onclick="mostrarModalPagoExtra(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['nombre']); ?>', '<?php echo htmlspecialchars($usuario['apellidos']); ?>')">
                                    Agregar
                                </button>
                            </td>
                            <td>
                                <button class="btn-ver" onclick="verUsuario(<?php echo $usuario['id']; ?>)">Ver</button>
                                <button class="btn-pagar" onclick="registrarPago(<?php echo $usuario['id']; ?>)">Pagar</button>
                                <button class="btn-editar" onclick="editarUsuario(<?php echo $usuario['id']; ?>)">Editar</button>
                                <button class="btn-eliminar" onclick="eliminarUsuario(<?php echo $usuario['id']; ?>)">Eliminar</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="18" style="text-align: center;">No hay usuarios registrados</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal para ver detalles del usuario -->
    <div id="modalUsuario" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="cerrarModal()">&times;</span>
            <div id="modal-contenido">
                <!-- El contenido se cargará dinámicamente desde obtener_usuario.php -->
            </div>
        </div>
    </div>

    <!-- Modal para agregar contrato -->
    <div id="modalContrato" class="modal-pago-extra">
        <div class="modal-content-pago-extra">
            <span class="close-modal" onclick="cerrarModalContrato()">&times;</span>
            <h2>Agregar Contrato</h2>
            <form id="formContrato" method="POST" action="guardar_contrato.php" enctype="multipart/form-data">
                <input type="hidden" id="usuario_id_contrato" name="usuario_id">
                <div class="form-group">
                    <h3 id="nombre_usuario_contrato"></h3>
                </div>
                <div class="form-group">
                    <label for="nombre_contrato">Nombre del Contrato:</label>
                    <input type="text" id="nombre_contrato" name="nombre_contrato" placeholder="Ej: Contrato de servicios mensuales" required>
                </div>
                <div class="form-group">
                    <label for="archivo_contrato">Subir Contrato (PDF):</label>
                    <div class="file-upload-area" onclick="document.getElementById('archivo_contrato').click()">
                        <p>Haz clic para subir el archivo del contrato (PDF)</p>
                        <input type="file" id="archivo_contrato" name="archivo_contrato" accept=".pdf" style="display:none;" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="observaciones">Observaciones:</label>
                    <textarea id="observaciones" name="observaciones" placeholder="Observaciones adicionales..." rows="3"></textarea>
                </div>
                <div class="botones-modal">
                    <button type="button" class="btn-volver" onclick="cerrarModalContrato()">Cancelar</button>
                    <button type="submit" class="btns">Guardar Contrato</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal para agregar pago extra -->
    <div id="modalPagoExtra" class="modal-pago-extra">
        <div class="modal-content-pago-extra">
            <span class="close-modal" onclick="cerrarModalPagoExtra()">&times;</span>
            <h2>Agregar Pago Extra</h2>
            <form id="formPagoExtra" method="POST" action="guardar_pago_extra.php">
                <input type="hidden" id="usuario_id_pago" name="usuario_id">
                <div class="form-group">
                    <h3 id="nombre_usuario_pago"></h3>
                </div>
                <div class="form-group">
                    <label for="servicio_pago">Servicio:</label>
                    <select id="servicio_pago" name="servicio" required>
                        <option value="">Seleccionar servicio</option>
                        <option value="Nutrición">Nutrición</option>
                        <option value="Fisioterapia">Fisioterapia</option>
                        <option value="Iniciación (Matrícula)">Matrícula Iniciación</option>
                        <option value="Reserva cancha">Reserva Cancha</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="monto_pago">Monto:</label>
                    <input type="number" id="monto_pago" name="monto" required min="0">
                </div>
                <div class="form-group">
                    <label for="descripcion_pago">Descripción:</label>
                    <textarea id="descripcion_pago" name="descripcion" rows="3" placeholder="Ej: Pago por consulta nutricional..."></textarea>
                </div>
                <div class="form-group">
                    <label for="fecha_pago_extra">Fecha de pago:</label>
                    <input type="date" id="fecha_pago_extra" name="fecha_pago" value="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <!-- Botones del formulario -->
                <div class="botones-modal">
                    <button type="submit" class="btns">Guardar Pago Extra</button>
                    <button type="button" class="btn-volver" onclick="cerrarModalPagoExtra()">Volver</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function verUsuario(id) {
            fetch('obtener_usuario.php?id=' + id)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modal-contenido').innerHTML = data;
                    document.getElementById('modalUsuario').style.display = 'block';
                });
        }

        // Función para cambiar de pestaña
        function cambiarTab(id, tabName) {
            fetch('obtener_usuario.php?id=' + id + '&tab=' + tabName)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modal-contenido').innerHTML = data;
                });
        }

     function mostrarModalContrato(usuarioId, nombre, apellidos) {
    document.getElementById('usuario_id_contrato').value = usuarioId;
    document.getElementById('nombre_usuario_contrato').textContent = nombre + ' ' + apellidos;
    
    // Cerrar el modal de usuario y abrir el de contrato
    document.getElementById('modalUsuario').style.display = 'none';
    document.getElementById('modalContrato').style.display = 'block';
}
        function cerrarModalContrato() {
            document.getElementById('modalContrato').style.display = 'none';
            document.getElementById('formContrato').reset();
        }

        function mostrarModalPagoExtra(usuarioId, nombre, apellidos) {
            document.getElementById('usuario_id_pago').value = usuarioId;
            document.getElementById('nombre_usuario_pago').textContent = nombre + ' ' + apellidos;
            document.getElementById('modalPagoExtra').style.display = 'block';
        }

        function cerrarModalPagoExtra() {
            document.getElementById('modalPagoExtra').style.display = 'none';
        }

        function cerrarModal() {
            document.getElementById('modalUsuario').style.display = 'none';
        }

        function registrarPago(id) {
            Swal.fire({
                title: '¿Registrar pago?',
                text: "¿Estás seguro de registrar el pago de este usuario? Esto renovará su membresía por 30 días a partir de hoy.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, registrar pago',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'actualizar_pago.php?id=' + id;
                }
            });
        }

        function editarUsuario(id) {
            window.location.href = 'editar_usuario.php?id=' + id;
        }

        function eliminarUsuario(id) {
            Swal.fire({
                title: '¿Eliminar usuario?',
                text: "¡Esta acción no se puede deshacer!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'eliminar_usuario.php?id=' + id;
                }
            });
        }
        function eliminarContrato(contratoId, usuarioId) {
    Swal.fire({
        title: '¿Eliminar contrato?',
        text: '¡Esta acción no se puede deshacer!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('eliminar_contrato.php?id=' + contratoId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Contrato eliminado!',
                            text: data.message,
                            confirmButtonColor: '#ffc600'
                        }).then(() => {
                            // Recargar pestaña de contratos
                            cambiarTab(usuarioId, 'contratos');
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            confirmButtonColor: '#ffc600'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error al eliminar el contrato',
                        confirmButtonColor: '#ffc600'
                    });
                });
        }
    });
}
// Función para eliminar observación
function eliminarObservacion(observacionId, usuarioId) {
    Swal.fire({
        title: '¿Eliminar observación?',
        text: '¡Esta acción no se puede deshacer!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('eliminar_observacion.php?id=' + observacionId + '&usuario_id=' + usuarioId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Observación eliminada!',
                            text: data.message,
                            confirmButtonColor: '#ffc600'
                        }).then(() => {
                            // Recargar pestaña de observaciones
                            cambiarTab(usuarioId, 'observaciones');
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            confirmButtonColor: '#ffc600'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error al eliminar la observación',
                        confirmButtonColor: '#ffc600'
                    });
                });
        }
    });
}

// Interceptar formulario de observaciones para usar AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Esta función se ejecutará cuando se cargue el modal
    // Pero necesitamos manejarlo de forma dinámica
});

// Modificar la función cambiarTab para manejar formularios dinámicamente
function cambiarTab(id, tabName) {
    fetch('obtener_usuario.php?id=' + id + '&tab=' + tabName)
        .then(response => response.text())
        .then(data => {
            document.getElementById('modal-contenido').innerHTML = data;
            
            // Si estamos en la pestaña de observaciones, configurar el formulario para AJAX
            if (tabName === 'observaciones') {
                const formObservacion = document.getElementById('formObservacion');
                if (formObservacion) {
                    formObservacion.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        
                        fetch('guardar_observacion.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Éxito!',
                                    text: data.message,
                                    confirmButtonColor: '#ffc600'
                                }).then(() => {
                                    // Recargar la pestaña de observaciones
                                    cambiarTab(id, 'observaciones');
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message,
                                    confirmButtonColor: '#ffc600'
                                });
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error al guardar la observación',
                                confirmButtonColor: '#ffc600'
                            });
                        });
                    });
                }
            }
        });
}

        // Función para eliminar comprobante
        function eliminarComprobante(comprobanteId, usuarioId) {
            Swal.fire({
                title: '¿Eliminar comprobante?',
                text: '¡Esta acción no se puede deshacer!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('eliminar_comprobante.php?id=' + comprobanteId)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Comprobante eliminado!',
                                    text: data.message,
                                    confirmButtonColor: '#ffc600'
                                }).then(() => {
                                    // Recargar pestaña de comprobantes
                                    cambiarTab(usuarioId, 'comprobantes');
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message,
                                    confirmButtonColor: '#ffc600'
                                });
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error al eliminar el comprobante',
                                confirmButtonColor: '#ffc600'
                            });
                        });
                }
            });
        }

        function mostrarNombreArchivo(input) {
            const fileName = input.files[0] ? input.files[0].name : 'No se seleccionó ningún archivo';
            document.getElementById('nombreArchivo').textContent = fileName;
        }

        // Cerrar modales al hacer clic fuera
        window.onclick = function(event) {
            const modalUsuario = document.getElementById('modalUsuario');
            const modalContrato = document.getElementById('modalContrato');
            const modalPagoExtra = document.getElementById('modalPagoExtra');
            
            if (event.target == modalUsuario) {
                cerrarModal();
            }
            if (event.target == modalContrato) {
                cerrarModalContrato();
            }
            if (event.target == modalPagoExtra) {
                cerrarModalPagoExtra();
            }
        }
    </script>
</body>
</html>
<?php $conexion->close(); ?>
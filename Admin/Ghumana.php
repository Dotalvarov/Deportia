<?php
require_once 'verificar_sesion.php';
// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "deportia");
$conexion->set_charset("utf8");

// Obtener trabajadores activos
$sql_activos = "SELECT t.*, 
                (SELECT COUNT(*) FROM observaciones_trabajador o WHERE o.trabajador_id = t.id) as total_observaciones
                FROM trabajadores t 
                WHERE t.estado = 'activo'
                ORDER BY t.nombre";
$resultado_activos = $conexion->query($sql_activos);

// Obtener trabajadores inactivos (SOLO PARA MOSTRAR, YA NO SE USARÁ)
$sql_inactivos = "SELECT t.*, 
                  (SELECT COUNT(*) FROM observaciones_trabajador o WHERE o.trabajador_id = t.id) as total_observaciones
                  FROM trabajadores t 
                  WHERE t.estado = 'inactivo'
                  ORDER BY t.nombre";
$resultado_inactivos = $conexion->query($sql_inactivos);

// Obtener datos de trabajador específico para edición
$trabajador_editar = null;
if (isset($_GET['editar_id'])) {
    $id_editar = $conexion->real_escape_string($_GET['editar_id']);
    $sql_editar = "SELECT * FROM trabajadores WHERE id = '$id_editar'";
    $resultado_editar = $conexion->query($sql_editar);
    if ($resultado_editar->num_rows > 0) {
        $trabajador_editar = $resultado_editar->fetch_assoc();
    }
}

// Obtener datos de trabajador específico para ver perfil
$trabajador_perfil = null;
$observaciones_perfil = [];
if (isset($_GET['perfil_id'])) {
    $id_perfil = $conexion->real_escape_string($_GET['perfil_id']);
    $sql_perfil = "SELECT * FROM trabajadores WHERE id = '$id_perfil'";
    $resultado_perfil = $conexion->query($sql_perfil);
    if ($resultado_perfil->num_rows > 0) {
        $trabajador_perfil = $resultado_perfil->fetch_assoc();
        
        // Obtener todas las observaciones del trabajador
        $sql_obs_perfil = "SELECT * FROM observaciones_trabajador 
                          WHERE trabajador_id = '$id_perfil' 
                          ORDER BY fecha DESC";
        $resultado_obs_perfil = $conexion->query($sql_obs_perfil);
        if ($resultado_obs_perfil->num_rows > 0) {
            while($obs = $resultado_obs_perfil->fetch_assoc()) {
                $observaciones_perfil[] = $obs;
            }
        }
    }
}

// Función para mostrar tarjetas de trabajadores
function mostrarTrabajadores($resultado, $conexion) {
    if ($resultado && $resultado->num_rows > 0) {
        while($trabajador = $resultado->fetch_assoc()):
            // Obtener observaciones recientes
            $sql_observaciones = "SELECT * FROM observaciones_trabajador 
                                  WHERE trabajador_id = {$trabajador['id']} 
                                  ORDER BY fecha DESC 
                                  LIMIT 3";
            $resultado_obs = $conexion->query($sql_observaciones);
            
            // Preparar la foto
            $foto_html = '';
            if (!empty($trabajador['foto']) && file_exists($trabajador['foto'])) {
                $foto_html = '<img src="' . $trabajador['foto'] . '" class="foto-trabajador" alt="Foto">';
            } else {
                $iniciales = substr($trabajador['nombre'], 0, 1) . substr($trabajador['apellidos'], 0, 1);
                $foto_html = '<div class="foto-trabajador" style="background: #038cce; color: white; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold;">' 
                             . $iniciales . '</div>';
            }
?>
            <div class="tarjeta-trabajador">
                <div class="cabecera-trabajador">
                    <?php echo $foto_html; ?>
                    <h3><?php echo htmlspecialchars($trabajador['nombre'] . ' ' . $trabajador['apellidos'], ENT_QUOTES, 'UTF-8'); ?></h3>
                </div>
                
                <div class="info-trabajador">
                    <div class="info-item">
                        <strong>Cargo:</strong>
                        <?php echo htmlspecialchars($trabajador['cargo'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <div class="info-item">
                        <strong>Documento:</strong>
                        <?php echo htmlspecialchars($trabajador['documento'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <div class="info-item">
                        <strong>Teléfono:</strong>
                        <?php echo htmlspecialchars($trabajador['telefono'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <div class="info-item">
                        <strong>Salario:</strong>
                        $<?php echo number_format($trabajador['salario'], 0, ',', '.'); ?>
                    </div>
                    <div class="info-item">
                        <strong>Fecha Contratación:</strong>
                        <?php echo date('d/m/Y', strtotime($trabajador['fecha_contratacion'])); ?>
                    </div>
                    <div class="info-item">
                        <strong>Email:</strong>
                        <?php echo htmlspecialchars($trabajador['email'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
                
                <?php if ($resultado_obs && $resultado_obs->num_rows > 0): ?>
                <div class="observaciones">
                    <strong>Observaciones recientes:</strong>
                    <?php while($obs = $resultado_obs->fetch_assoc()): ?>
                        <div class="observacion-item">
                            <span class="tipo tipo-<?php echo htmlspecialchars($obs['tipo'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php 
                                $tipos = [
                                    'llamado_atencion' => 'Llamado',
                                    'llegada_tarde' => 'Tarde',
                                    'horas_extra' => 'Extra',
                                    'felicitacion' => 'Felicitación',
                                    'otro' => 'Otro'
                                ];
                                echo isset($tipos[$obs['tipo']]) ? $tipos[$obs['tipo']] : 'Otro';
                                ?>
                            </span>
                            <?php echo htmlspecialchars(substr($obs['descripcion'], 0, 50), ENT_QUOTES, 'UTF-8'); ?>...
                            <div class="fecha"><?php echo date('d/m/Y', strtotime($obs['fecha'])); ?></div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
                
                <div class="acciones-tarjeta">
                    <button class="btn-accion btn-observacion" onclick="agregarObservacion(<?php echo $trabajador['id']; ?>)">
                        Agregar Obs
                    </button>
                    <button class="btn-accion btn-perfil" onclick="verPerfil(<?php echo $trabajador['id']; ?>)">
                        Ver Perfil
                    </button>
                    <button class="btn-accion btn-editar" onclick="window.location.href='Ghumana.php?editar_id=<?php echo $trabajador['id']; ?>'">
                        Editar
                    </button>
                    <button class="btn-accion btn-eliminar" onclick="eliminarTrabajador(<?php echo $trabajador['id']; ?>)">
                        Eliminar
                    </button>
                </div>
            </div>
<?php
        endwhile;
    } else {
        echo '<div class="sin-trabajadores">No hay trabajadores en esta categoría.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es" translate="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Gestión Humana</title>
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
            user-select: none;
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

        /* Estilos para Gestión Humana */
        .contenedor-principal {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .seccion-formulario {
            flex: 1;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
        }

        .seccion-trabajadores {
            flex: 2;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
        }

        h1, h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-grid input,
        .form-grid select,
        .form-grid textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-grid textarea {
            grid-column: span 2;
            min-height: 80px;
            resize: vertical;
        }

        .btn-guardar {
            background-color: #ffc600;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            width: 100%;
        }

        .btn-guardar:hover {
            background-color: #e6b800;
        }

        .tarjetas-trabajadores {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .tarjetas-trabajadores::-webkit-scrollbar {
            width: 8px;
        }

        .tarjetas-trabajadores::-webkit-scrollbar-thumb {
            background-color: #c0c0c0;
            border-radius: 10px;
        }

        .tarjeta-trabajador {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 5px solid #038cce;
            transition: transform 0.3s ease;
        }

        .tarjeta-trabajador:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        .tarjeta-trabajador h3 {
            color: #038cce;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .info-trabajador {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }

        .info-item {
            font-size: 13px;
            line-height: 1.4;
        }

        .info-item strong {
            color: #333;
            display: block;
            font-size: 12px;
            margin-bottom: 2px;
        }

        .acciones-tarjeta {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn-accion {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            flex: 1;
            min-width: 70px;
            transition: all 0.3s;
        }

        .btn-observacion {
            background-color: #038cce;
            color: white;
        }

        .btn-observacion:hover {
            background-color: #0278b8;
        }

        .btn-perfil {
            background-color: #28a745;
            color: white;
        }

        .btn-perfil:hover {
            background-color: #218838;
        }

        .btn-editar {
            background-color: #ffc600;
            color: #333;
        }

        .btn-editar:hover {
            background-color: #e6b800;
        }

        .btn-eliminar {
            background-color: #dc3545;
            color: white;
        }

        .btn-eliminar:hover {
            background-color: #c82333;
        }

        .observaciones {
            margin-top: 15px;
            border-top: 1px solid #eee;
            padding-top: 10px;
            max-height: 150px;
            overflow-y: auto;
        }

        .observacion-item {
            background: #f8f9fa;
            padding: 6px;
            margin-bottom: 6px;
            border-radius: 4px;
            font-size: 11px;
            transition: background-color 0.3s;
        }

        .observacion-item:hover {
            background-color: #e9ecef;
        }

        .observacion-item .fecha {
            color: #666;
            font-size: 10px;
            display: block;
            margin-top: 2px;
        }

        .observacion-item .tipo {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            margin-right: 5px;
            font-weight: bold;
        }

        .tipo-llamado_atencion { background-color: #ffebee; color: #c62828; }
        .tipo-llegada_tarde { background-color: #fff3e0; color: #ef6c00; }
        .tipo-horas_extra { background-color: #e8f5e9; color: #2e7d32; }
        .tipo-felicitacion { background-color: #e3f2fd; color: #1565c0; }
        .tipo-otro { background-color: #f3e5f5; color: #7b1fa2; }

        /* Modal para observaciones */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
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
            max-width: 500px;
            position: relative;
            animation: modalFadeIn 0.3s;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-perfil {
            max-width: 700px;
        }

        .modal-editar {
            max-width: 600px;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .close-modal {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            cursor: pointer;
            color: #666;
            transition: color 0.3s;
        }

        .close-modal:hover {
            color: #000;
        }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 2px solid #eee;
            margin-bottom: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 5px;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.3s;
            flex: 1;
            text-align: center;
            font-weight: 600;
        }

        .tab.active {
            background-color: #038cce;
            color: white;
            box-shadow: 0 2px 5px rgba(3, 140, 206, 0.3);
        }

        .tab:hover:not(.active) {
            background-color: #e9ecef;
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .tab-content.active {
            display: block;
        }
        
        .sin-trabajadores {
            text-align: center;
            padding: 30px;
            color: #666;
            background: #f8f9fa;
            border-radius: 8px;
            grid-column: 1 / -1;
            font-style: italic;
        }
        
        .foto-trabajador {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffc600;
            margin-right: 10px;
            float: left;
        }
        
        .cabecera-trabajador {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            min-height: 64px;
        }
        
        .cabecera-trabajador h3 {
            flex: 1;
            margin-bottom: 0;
            line-height: 1.2;
        }
        
        .mensaje-exito {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #c3e6cb;
        }
        
        .mensaje-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #f5c6cb;
        }

        /* Estilos para perfil */
        .perfil-contenido {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
            margin-top: 20px;
        }

        .perfil-foto {
            text-align: center;
        }

        .perfil-foto img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #ffc600;
            margin-bottom: 15px;
        }

        .perfil-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }

        .info-perfil-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .info-perfil-item strong {
            display: block;
            color: #333;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .info-perfil-item span {
            color: #555;
            font-size: 15px;
        }

        .contrato-enlace {
            display: inline-block;
            background: #038cce;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 5px;
            font-size: 14px;
        }

        .contrato-enlace:hover {
            background: #0278b8;
        }

        .seccion-observaciones {
            margin-top: 30px;
            grid-column: 1 / -1;
        }

        .lista-observaciones {
            max-height: 300px;
            overflow-y: auto;
            margin-top: 10px;
        }

        .observacion-completa {
            background: white;
            border-left: 4px solid #038cce;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .observacion-completa .fecha {
            color: #666;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .observacion-completa .descripcion {
            color: #333;
            font-size: 14px;
        }

        .btn-cancelar {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
        }

        .btn-cancelar:hover {
            background-color: #5a6268;
        }

        .contenedor-botones {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <nav>
        <ul>
            <li id="Logoo"><img src="Imagenes/Menú/logo.png" alt="Logo del Gimnasio"></li>
            <li><a href="Menú.html"><span class="material-symbols-outlined">fitness_center</span>Menú</a></li>
            <li><a href="GestionUsuarios.php"><span class="material-symbols-outlined">manage_accounts</span>Gestión de Usuarios</a></li>
            <li><a id="marca" href="Ghumana.php"><span class="material-symbols-outlined">diversity_3</span>Gestión Humana</a></li>
            <li><a href="Finanzas.php"><span class="material-symbols-outlined">finance_mode</span>Finanzas</a></li>
            <li>
   <li>
            <a href="logout.php" style="color: #dc3545;">
                <span class="material-symbols-outlined">logout</span>
                Cerrar Sesión</a>
        </li>
</li>
        </ul>
    </nav>

    <div class="contenedor-principal">
        <div class="seccion-formulario">
            <h2><?php echo isset($trabajador_editar) ? 'Editar Trabajador' : 'Registrar Trabajador'; ?></h2>
            <?php
            // Mostrar mensajes de éxito/error
            if (isset($_GET['registro']) && $_GET['registro'] == 'exito') {
                echo '<div class="mensaje-exito">¡Trabajador registrado exitosamente!</div>';
            }
            
            if (isset($_GET['edicion']) && $_GET['edicion'] == 'exito') {
                echo '<div class="mensaje-exito">¡Trabajador editado exitosamente!</div>';
            }
            
            if (isset($_GET['eliminacion']) && $_GET['eliminacion'] == 'exito') {
                echo '<div class="mensaje-exito">¡Trabajador eliminado exitosamente!</div>';
            }
            
            if (isset($_GET['observacion']) && $_GET['observacion'] == 'exito') {
                echo '<div class="mensaje-exito">¡Observación guardada exitosamente!</div>';
            }
            
            if (isset($_GET['error'])) {
                echo '<div class="mensaje-error">Error: ' . htmlspecialchars($_GET['error']) . '</div>';
            }
            ?>
            
            <form id="formTrabajador" method="POST" action="<?php echo isset($trabajador_editar) ? 'editar_trabajador.php' : 'guardar_trabajador.php'; ?>" enctype="multipart/form-data">
                <?php if (isset($trabajador_editar)): ?>
                    <input type="hidden" name="id" value="<?php echo $trabajador_editar['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <input type="text" name="nombre" placeholder="Nombre" value="<?php echo isset($trabajador_editar) ? htmlspecialchars($trabajador_editar['nombre']) : ''; ?>" required>
                    <input type="text" name="apellidos" placeholder="Apellidos" value="<?php echo isset($trabajador_editar) ? htmlspecialchars($trabajador_editar['apellidos']) : ''; ?>" required>
                    <input type="text" name="documento" placeholder="Documento" value="<?php echo isset($trabajador_editar) ? htmlspecialchars($trabajador_editar['documento']) : ''; ?>" required>
                    <input type="text" name="cargo" placeholder="Cargo" value="<?php echo isset($trabajador_editar) ? htmlspecialchars($trabajador_editar['cargo']) : ''; ?>" required>
                    <input type="number" name="salario" placeholder="Salario" step="0.01" min="0" value="<?php echo isset($trabajador_editar) ? $trabajador_editar['salario'] : ''; ?>" required>
                    <input type="date" name="fecha_contratacion" value="<?php echo isset($trabajador_editar) ? $trabajador_editar['fecha_contratacion'] : ''; ?>" required>
                    <input type="tel" name="telefono" placeholder="Teléfono" value="<?php echo isset($trabajador_editar) ? htmlspecialchars($trabajador_editar['telefono']) : ''; ?>">
                    <input type="email" name="email" placeholder="Email" value="<?php echo isset($trabajador_editar) ? htmlspecialchars($trabajador_editar['email']) : ''; ?>">
                    
                    <div style="grid-column: span 2;">
                        <label style="display: block; margin-bottom: 5px; color: #333; font-weight: bold;">Foto (opcional):</label>
                        <input type="file" name="foto" accept="image/*" style="width: 100%;">
                        <?php if (isset($trabajador_editar) && !empty($trabajador_editar['foto'])): ?>
                            <small style="color: #666;">Foto actual: <?php echo basename($trabajador_editar['foto']); ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div style="grid-column: span 2;">
                        <label style="display: block; margin-bottom: 5px; color: #333; font-weight: bold;">Contrato (opcional):</label>
                        <input type="file" name="contrato" accept=".pdf,.doc,.docx" style="width: 100%;">
                        <?php if (isset($trabajador_editar) && !empty($trabajador_editar['contrato'])): ?>
                            <small style="color: #666;">Contrato actual: <?php echo basename($trabajador_editar['contrato']); ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="contenedor-botones">
                    <button type="submit" class="btn-guardar">
                        <?php echo isset($trabajador_editar) ? 'Actualizar Trabajador' : 'Guardar Trabajador'; ?>
                    </button>
                    
                    <?php if (isset($trabajador_editar)): ?>
                        <button type="button" class="btn-cancelar" onclick="window.location.href='Ghumana.php'">
                            Cancelar
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="seccion-trabajadores">
            <div class="tabs">
                <div class="tab active" onclick="cambiarTab('activos')">Trabajadores Activos (<?php echo $resultado_activos->num_rows ?? 0; ?>)</div>
            </div>

            <div id="tab-activos" class="tab-content active">
                <h2>Trabajadores Activos</h2>
                <div class="tarjetas-trabajadores" id="trabajadores-activos">
                    <?php mostrarTrabajadores($resultado_activos, $conexion); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para agregar observación -->
    <div id="modalObservacion" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="cerrarModal()">&times;</span>
            <h2>Agregar Observación</h2>
            <form id="formObservacion" method="POST" action="guardar_observacion.php">
                <input type="hidden" id="trabajador_id" name="trabajador_id">
                <div class="form-grid">
                    <input type="date" id="fecha_observacion" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
                    <select id="tipo_observacion" name="tipo" required>
                        <option value="">Seleccionar tipo</option>
                        <option value="llamado_atencion">Llamado de atención</option>
                        <option value="llegada_tarde">Llegada tarde</option>
                        <option value="horas_extra">Horas extra</option>
                        <option value="felicitacion">Felicitación</option>
                        <option value="otro">Otro</option>
                    </select>
                    <textarea id="descripcion_observacion" name="descripcion" placeholder="Descripción de la observación..." required rows="4"></textarea>
                </div>
                <button type="submit" class="btn-guardar">Guardar Observación</button>
            </form>
        </div>
    </div>

    <!-- Modal para ver perfil -->
    <?php if (isset($trabajador_perfil)): ?>
    <div id="modalPerfil" class="modal" style="display: block;">
        <div class="modal-content modal-perfil">
            <span class="close-modal" onclick="window.location.href='Ghumana.php'">&times;</span>
            <h2>Perfil del Trabajador</h2>
            
            <div class="perfil-contenido">
                <div class="perfil-foto">
                    <?php if (!empty($trabajador_perfil['foto']) && file_exists($trabajador_perfil['foto'])): ?>
                        <img src="<?php echo $trabajador_perfil['foto']; ?>" alt="Foto">
                    <?php else: ?>
                        <div style="width: 150px; height: 150px; border-radius: 50%; background: #038cce; color: white; display: flex; align-items: center; justify-content: center; font-size: 40px; font-weight: bold; margin: 0 auto 15px;">
                            <?php echo substr($trabajador_perfil['nombre'], 0, 1) . substr($trabajador_perfil['apellidos'], 0, 1); ?>
                        </div>
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($trabajador_perfil['nombre'] . ' ' . $trabajador_perfil['apellidos'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><strong><?php echo htmlspecialchars($trabajador_perfil['cargo'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                </div>
                
                <div class="perfil-info">
                    <div class="info-perfil-item">
                        <strong>Documento:</strong>
                        <span><?php echo htmlspecialchars($trabajador_perfil['documento'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    
                    <div class="info-perfil-item">
                        <strong>Teléfono:</strong>
                        <span><?php echo htmlspecialchars($trabajador_perfil['telefono'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    
                    <div class="info-perfil-item">
                        <strong>Email:</strong>
                        <span><?php echo htmlspecialchars($trabajador_perfil['email'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    
                    <div class="info-perfil-item">
                        <strong>Salario:</strong>
                        <span>$<?php echo number_format($trabajador_perfil['salario'], 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="info-perfil-item">
                        <strong>Fecha de Contratación:</strong>
                        <span><?php echo date('d/m/Y', strtotime($trabajador_perfil['fecha_contratacion'])); ?></span>
                    </div>
                    
                    <?php if (!empty($trabajador_perfil['contrato'])): ?>
                    <div class="info-perfil-item">
                        <strong>Contrato:</strong>
                        <br>
                        <a href="<?php echo $trabajador_perfil['contrato']; ?>" target="_blank" class="contrato-enlace">
                            Ver Contrato
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($observaciones_perfil)): ?>
                <div class="seccion-observaciones">
                    <h3>Observaciones</h3>
                    <div class="lista-observaciones">
                        <?php foreach ($observaciones_perfil as $obs): ?>
                        <div class="observacion-completa">
                            <div class="fecha">
                                <?php echo date('d/m/Y', strtotime($obs['fecha'])); ?> - 
                                <?php 
                                $tipos = [
                                    'llamado_atencion' => 'Llamado de atención',
                                    'llegada_tarde' => 'Llegada tarde',
                                    'horas_extra' => 'Horas extra',
                                    'felicitacion' => 'Felicitación',
                                    'otro' => 'Otro'
                                ];
                                echo isset($tipos[$obs['tipo']]) ? $tipos[$obs['tipo']] : 'Otro';
                                ?>
                            </div>
                            <div class="descripcion">
                                <?php echo htmlspecialchars($obs['descripcion'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script>
        function cambiarTab(tabName) {
            // Ocultar todos los tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Mostrar el tab seleccionado
            document.getElementById('tab-' + tabName).classList.add('active');
            event.target.classList.add('active');
            
            // Guardar el tab activo en localStorage
            localStorage.setItem('tabActivo', tabName);
        }

        function agregarObservacion(trabajadorId) {
            document.getElementById('trabajador_id').value = trabajadorId;
            document.getElementById('modalObservacion').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function verPerfil(trabajadorId) {
            window.location.href = 'Ghumana.php?perfil_id=' + trabajadorId;
        }

        function cerrarModal() {
            document.getElementById('modalObservacion').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function eliminarTrabajador(trabajadorId) {
            Swal.fire({
                title: '¿Eliminar trabajador?',
                text: "¡Esta acción eliminará permanentemente al trabajador y todas sus observaciones!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar permanentemente',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar solicitud para eliminar trabajador permanentemente
                    window.location.href = 'eliminar_trabajador.php?id=' + trabajadorId;
                }
            });
        }

        // Restaurar el tab activo al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            const tabActivo = localStorage.getItem('tabActivo');
            if (tabActivo) {
                document.querySelectorAll('.tab').forEach(tab => {
                    tab.classList.remove('active');
                });
                document.querySelectorAll('.tab-content').forEach(tab => {
                    tab.classList.remove('active');
                });
                
                document.querySelector(`.tab[onclick="cambiarTab('${tabActivo}')"]`).classList.add('active');
                document.getElementById('tab-' + tabActivo).classList.add('active');
            }
            
            // Configurar fecha mínima para el campo de fecha (hoy)
            document.getElementById('fecha_observacion').max = new Date().toISOString().split('T')[0];
        });

        // Cerrar modal al hacer clic fuera o presionar ESC
        window.onclick = function(event) {
            var modal = document.getElementById('modalObservacion');
            if (event.target == modal) {
                cerrarModal();
            }
        }
        
        window.onkeydown = function(event) {
            if (event.key === 'Escape') {
                cerrarModal();
            }
        }
        
        // Validar formulario de trabajador
        document.getElementById('formTrabajador').addEventListener('submit', function(e) {
            const salario = document.querySelector('input[name="salario"]');
            if (salario.value <= 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Salario inválido',
                    text: 'El salario debe ser mayor a 0',
                    confirmButtonColor: '#ffc600'
                });
                salario.focus();
            }
        });
        
        // Auto-ajustar altura del textarea
        const textarea = document.getElementById('descripcion_observacion');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }
    </script>
</body>
</html>
<?php
$conexion->close();
?>
<?php
require_once 'verificar_sesion.php';
$conexion = new mysqli("localhost", "root", "", "deportia");

if (isset($_GET['usuario_id'])) {
    $usuario_id = $_GET['usuario_id'];
    
    // Obtener nombre del usuario
    $sql_usuario = "SELECT nombre, apellidos FROM usuarios WHERE id = $usuario_id";
    $resultado_usuario = $conexion->query($sql_usuario);
    $usuario = $resultado_usuario->fetch_assoc();
    
    // Obtener contratos
    $sql = "SELECT * FROM contratos_usuario WHERE usuario_id = $usuario_id ORDER BY fecha_inicio DESC";
    $resultado = $conexion->query($sql);
    
    if ($resultado && $resultado->num_rows > 0) {
        while ($contrato = $resultado->fetch_assoc()) {
            ?>
            <div class="contrato-card">
                <div class="contrato-info">
                    <div>
                        <strong><?php echo htmlspecialchars($contrato['nombre_contrato']); ?></strong><br>
                        <small>Tipo: <?php echo htmlspecialchars($contrato['tipo_contrato']); ?></small><br>
                        <small>Inicio: <?php echo date('d/m/Y', strtotime($contrato['fecha_inicio'])); ?></small>
                        <?php if (!empty($contrato['fecha_fin'])): ?>
                            <br><small>Fin: <?php echo date('d/m/Y', strtotime($contrato['fecha_fin'])); ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="contrato-acciones">
                        <?php if (!empty($contrato['archivo'])): ?>
                            <button class="btn-ver-archivo" onclick="descargarContrato(<?php echo $contrato['id']; ?>)">
                                <span class="material-symbols-outlined" style="font-size: 14px;">download</span>
                                Ver PDF
                            </button>
                        <?php endif; ?>
                        <button class="btn-eliminar" onclick="eliminarContrato(<?php echo $contrato['id']; ?>)">
                            <span class="material-symbols-outlined" style="font-size: 14px;">delete</span>
                            Eliminar
                        </button>
                    </div>
                </div>
                <?php if (!empty($contrato['observaciones'])): ?>
                    <div style="margin-top: 8px; color: #555; font-size: 12px; padding: 8px; background: #f8f9fa; border-radius: 4px;">
                        <strong>Observaciones:</strong><br>
                        <?php echo nl2br(htmlspecialchars($contrato['observaciones'])); ?>
                    </div>
                <?php endif; ?>
                <div style="margin-top: 5px; font-size: 11px; color: #888;">
                    Registrado: <?php echo date('d/m/Y H:i', strtotime($contrato['fecha_creacion'])); ?>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<p class="sin-contratos">No hay contratos registrados para este usuario.</p>';
    }
} else {
    echo '<p class="sin-contratos">ID de usuario no proporcionado.</p>';
}

$conexion->close();
?>
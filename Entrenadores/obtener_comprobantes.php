<?php
require_once 'verificar_sesion.php';
$conexion = new mysqli("localhost", "root", "", "deportia");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Obtener nombre del usuario
    $sql_usuario = "SELECT nombre, apellidos FROM usuarios WHERE id = $id";
    $resultado_usuario = $conexion->query($sql_usuario);
    $usuario = $resultado_usuario->fetch_assoc();
    
    echo '<h3 style="color: #038cce; margin-bottom: 20px;">Comprobantes de: ' . htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos']) . '</h3>';
    
    // Obtener comprobantes
    $sql = "SELECT * FROM comprobantes_pago WHERE usuario_id = $id ORDER BY fecha_registro DESC";
    $resultado = $conexion->query($sql);
    
    if ($resultado && $resultado->num_rows > 0) {
        echo '<div class="lista-comprobantes">';
        
        while($comprobante = $resultado->fetch_assoc()):
        ?>
            <div class="comprobante-item">
                <div class="comprobante-header">
                    <div>
                        <span class="comprobante-metodo"><?php echo htmlspecialchars($comprobante['metodo_pago']); ?></span>
                    </div>
                    <div class="comprobante-fecha">
                        Registrado: <?php echo date('d/m/Y H:i', strtotime($comprobante['fecha_registro'])); ?>
                    </div>
                </div>
                
                <?php if (!empty($comprobante['archivo'])): ?>
                <div class="comprobante-archivo">
                    <strong>Archivo:</strong> 
                    <a href="<?php echo $comprobante['archivo']; ?>" target="_blank">
                        Ver comprobante
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($comprobante['observacion'])): ?>
                <div class="comprobante-observacion">
                    <strong>Observación:</strong><br>
                    <?php echo nl2br(htmlspecialchars($comprobante['observacion'])); ?>
                </div>
                <?php endif; ?>
            </div>
        <?php
        endwhile;
        
        echo '</div>';
        
    } else {
        echo '<p style="text-align: center; color: #666; padding: 30px;">No hay comprobantes registrados para este usuario.</p>';
    }
}

$conexion->close();
?>
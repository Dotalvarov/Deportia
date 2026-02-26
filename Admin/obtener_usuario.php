<?php
require_once 'verificar_sesion.php';

$conexion = new mysqli("localhost", "root", "", "deportia");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $tab = isset($_GET['tab']) ? $_GET['tab'] : 'informacion';
    
    // Obtener datos del usuario
    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $resultado = $conexion->query($sql);
    
    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        
        echo '<h2 style="color: #038cce; margin-bottom: 20px;">Detalles del Usuario</h2>';
        
        // Pestañas con enlaces PHP
        echo '<div class="tabs-container" style="margin-bottom: 20px;">';
        echo '<div class="tabs" style="display: flex; border-bottom: 2px solid #ffc600;">';
        
        // Pestaña Información
        $info_active = ($tab == 'informacion') ? 'active' : '';
        $info_border = ($tab == 'informacion') ? '3px solid #038cce' : 'none';
        $info_color = ($tab == 'informacion') ? '#038cce' : '#666';
        
        echo '<a href="javascript:void(0);" onclick="cambiarTab(' . $id . ', \'informacion\')" 
              style="padding: 12px 25px; text-decoration: none; border: none; background: none; 
              color: ' . $info_color . '; font-weight: bold; cursor: pointer; 
              border-bottom: ' . $info_border . ';">Información</a>';
        
        // Pestaña Contratos
        $cont_active = ($tab == 'contratos') ? 'active' : '';
        $cont_border = ($tab == 'contratos') ? '3px solid #038cce' : 'none';
        $cont_color = ($tab == 'contratos') ? '#038cce' : '#666';
        
        echo '<a href="javascript:void(0);" onclick="cambiarTab(' . $id . ', \'contratos\')" 
              style="padding: 12px 25px; text-decoration: none; border: none; background: none; 
              color: ' . $cont_color . '; font-weight: bold; cursor: pointer; 
              border-bottom: ' . $cont_border . ';">Contratos</a>';
        
        // Pestaña Comprobantes
        $comp_active = ($tab == 'comprobantes') ? 'active' : '';
        $comp_border = ($tab == 'comprobantes') ? '3px solid #038cce' : 'none';
        $comp_color = ($tab == 'comprobantes') ? '#038cce' : '#666';
        
        echo '<a href="javascript:void(0);" onclick="cambiarTab(' . $id . ', \'comprobantes\')" 
              style="padding: 12px 25px; text-decoration: none; border: none; background: none; 
              color: ' . $comp_color . '; font-weight: bold; cursor: pointer; 
              border-bottom: ' . $comp_border . ';">Comprobantes</a>';
        
        // Pestaña Observaciones (NUEVA)
        $obs_active = ($tab == 'observaciones') ? 'active' : '';
        $obs_border = ($tab == 'observaciones') ? '3px solid #038cce' : 'none';
        $obs_color = ($tab == 'observaciones') ? '#038cce' : '#666';
        
        echo '<a href="javascript:void(0);" onclick="cambiarTab(' . $id . ', \'observaciones\')" 
              style="padding: 12px 25px; text-decoration: none; border: none; background: none; 
              color: ' . $obs_color . '; font-weight: bold; cursor: pointer; 
              border-bottom: ' . $obs_border . ';">Observaciones</a>';
        
        echo '</div>';
        echo '</div>';
        
        // Contenido de las pestañas
        if ($tab == 'informacion') {
            // Pestaña 1: Información del usuario
            echo '<div id="informacion" class="tab-pane active">';
            echo '<div class="modal-body">';
            
            echo '<div style="display: flex; gap: 30px; margin-bottom: 30px;">';
            
            // Foto del usuario
            if (!empty($usuario['foto']) && file_exists($usuario['foto'])) {
                echo '<img src="' . $usuario['foto'] . '" style="width: 200px; height: 250px; object-fit: cover; border-radius: 10px; border: 2px solid #ffc600;" alt="Foto del usuario">';
            } else {
                echo '<div style="width: 200px; height: 250px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 10px; border: 2px solid #ffc600;">
                        <span style="color: #666;">Sin foto</span>
                      </div>';
            }
            
            // Datos del usuario
            echo '<div style="flex: 1; display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">';
            echo '<div class="dato-item"><span class="dato-label">Nombre:</span><span class="dato-valor">' . htmlspecialchars($usuario['nombre']) . ' ' . htmlspecialchars($usuario['apellidos']) . '</span></div>';
            echo '<div class="dato-item"><span class="dato-label">Documento:</span><span class="dato-valor">' . htmlspecialchars($usuario['documento']) . '</span></div>';
            echo '<div class="dato-item"><span class="dato-label">Familiar/Acudiente:</span><span class="dato-valor">' . htmlspecialchars($usuario['familiar']) . '</span></div>';
            echo '<div class="dato-item"><span class="dato-label">Ciudad:</span><span class="dato-valor">' . htmlspecialchars($usuario['ciudad']) . '</span></div>';
            echo '<div class="dato-item"><span class="dato-label">Teléfono:</span><span class="dato-valor">' . htmlspecialchars($usuario['celular']) . '</span></div>';
            echo '<div class="dato-item"><span class="dato-label">Email:</span><span class="dato-valor">' . htmlspecialchars($usuario['email']) . '</span></div>';
            echo '<div class="dato-item"><span class="dato-label">Fecha Inscripción:</span><span class="dato-valor">' . htmlspecialchars($usuario['ins']) . '</span></div>';
            echo '<div class="dato-item"><span class="dato-label">Comunidad:</span><span class="dato-valor">' . htmlspecialchars($usuario['comunidad']) . '</span></div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            
        } elseif ($tab == 'contratos') {
            // Pestaña 2: Contratos
            echo '<div id="contratos" class="tab-pane active">';
            echo '<div style="text-align: center; padding: 30px;">';
            echo '<h3 style="color: #038cce; margin-bottom: 20px;">Contratos del Usuario</h3>';
            echo '<button class="btns" onclick="window.parent.mostrarModalContrato(' . $id . ', \'' . htmlspecialchars($usuario['nombre']) . '\', \'' . htmlspecialchars($usuario['apellidos']) . '\')" style="margin-bottom: 20px;">';
            echo '<span class="material-symbols-outlined" style="vertical-align: middle; margin-right: 8px;">add</span>';
            echo 'Agregar Nuevo Contrato';
            echo '</button>';
            
            // Mostrar lista de contratos
            $sql_contratos = "SELECT * FROM contratos_usuario WHERE usuario_id = $id ORDER BY fecha_subida DESC";
            $resultado_contratos = $conexion->query($sql_contratos);
            
            if ($resultado_contratos && $resultado_contratos->num_rows > 0) {
                echo '<div style="max-height: 400px; overflow-y: auto; padding: 10px;">';
                while ($contrato = $resultado_contratos->fetch_assoc()) {
                    echo '<div class="contrato-card">';
                    echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">';
                    echo '<div style="width: 300px;">';
                    echo '<style="color: #333; font-size: 6px; width: 300px;">' . htmlspecialchars($contrato['nombre_contrato']) . '<br>';
                    echo '</div>';
                    echo '<div style="text-align: right;">';
                    echo '</div>';
                    echo '</div>';
                    
                    if (!empty($contrato['observaciones'])) {
                        echo '<div style="margin-top: 8px; color: #555; font-size: 13px; padding: 8px; background: #f8f9fa; border-radius: 4px;">';
                        echo '<strong>Observaciones:</strong><br>';
                        echo htmlspecialchars($contrato['observaciones']);
                        echo '</div>';
                    }
                    
                    echo '<div style="margin-top: 10px; display: flex; align-items: center; gap: 10px; padding-top: 10px; border-top: 1px dashed #ddd;">';
                    if (!empty($contrato['archivo'])) {
                        $extension = strtolower(pathinfo($contrato['archivo'], PATHINFO_EXTENSION));
                        $file_icon = '📕';
                        
                        echo '<a href="' . $contrato['archivo'] . '" target="_blank" 
                              style="color: #038cce; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; padding: 5px 10px; background: white; border: 1px solid #038cce; border-radius: 4px; font-size: 12px;">';
                        echo '<span style="font-size: 14px;">' . $file_icon . '</span>';
                        echo 'Ver contrato';
                        echo '</a>';
                    } else {
                        echo '<span style="color: #999; font-size: 12px; padding: 5px 10px; background: #f8f9fa; border-radius: 4px;">Sin archivo adjunto</span>';
                    }
                    
                    echo '<button onclick="eliminarContrato(' . $contrato['id'] . ', ' . $id . ')" 
                          style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 5px;">';
                    echo '<span style="font-size: 14px;">🗑️</span>';
                    echo 'Eliminar';
                    echo '</button>';
                    echo '</div>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo '<div style="text-align: center; padding: 40px 20px;">';
                echo '<div style="font-size: 60px; color: #ddd; margin-bottom: 20px;">📄</div>';
                echo '<h4 style="color: #666; margin-bottom: 10px;">No hay contratos registrados</h4>';
                echo '<p style="color: #999; font-size: 14px;">Agrega el primer contrato usando el botón superior</p>';
                echo '</div>';
            }
            echo '</div>';
            echo '</div>';
            
        } elseif ($tab == 'comprobantes') {
            // Pestaña 3: Comprobantes
            echo '<div id="comprobantes" class="tab-pane active">';
            echo '<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; min-height: 500px;">';
            
            // ============ COLUMNA IZQUIERDA: FORMULARIO ============
            echo '<div>';
            echo '<div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 16px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #dee2e6;">';
            echo '<h4 style="color: #333; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #ffc600;">Nuevo Comprobante</h4>';
            
            echo '<form method="POST" action="guardar_comprobante.php" enctype="multipart/form-data">';
            echo '<input type="hidden" name="usuario_id" value="' . $id . '">';
            echo '<input type="hidden" name="csrf_token" value="' . obtener_token_csrf() . '">';
            
            // Método de Pago
            echo '<div style="margin-bottom: 15px;">';
            echo '<label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Método de Pago:</label>';
            echo '<select name="metodo_pago" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; background: white;" required>';
            echo '<option value="">Seleccionar método</option>';
            echo '<option value="Efectivo">💰 Efectivo</option>';
            echo '<option value="Transferencia">🏦 Transferencia</option>';
            echo '</select>';
            echo '</div>';
            
            // Archivo
            echo '<div style="margin-bottom: 15px;">';
            echo '<label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Archivo:</label>';
            echo '<div class="file-upload-area" onclick="document.getElementById(\'fileInput\').click()">';
            echo '<span style="color: #038cce; font-size: 40px;"></span>';
            echo '<p style="color: #666; margin: 10px 0 5px 0;">Arrastra o haz clic para subir</p>';
            echo '</div>';
            echo '<input type="file" id="fileInput" name="archivo" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="display: none;" onchange="mostrarNombreArchivo(this)">';
            echo '<div id="nombreArchivo" style="margin-top: 5px; font-size: 12px; color: #666;"></div>';
            echo '</div>';
            
            // Observación
            echo '<div style="margin-bottom: 20px;">';
            echo '<label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Observación:</label>';
            echo '<textarea name="observacion" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;" 
                  placeholder="Ej: Recibido por Juan Pérez, concepto de pago..." required></textarea>';
            echo '</div>';
            
            // Botón Guardar
            echo '<button type="submit" style="width: 100%; background: linear-gradient(135deg, #038cce 0%, #0278b8 100%); color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px;">';
            echo 'Guardar Comprobante';
            echo '</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            
            // ============ COLUMNA DERECHA: LISTA DE COMPROBANTES ============
            echo '<div>';
            echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #dee2e6; height: 92%;">';
            
            // Obtener comprobantes
            $sql_comprobantes = "SELECT * FROM comprobantes_pago WHERE usuario_id = $id ORDER BY fecha_registro DESC";
            $resultado_comprobantes = $conexion->query($sql_comprobantes);
            
            if ($resultado_comprobantes && $resultado_comprobantes->num_rows > 0) {
                // Encabezado con contador
                echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #ffc600;">';
                echo '<h4 style="color: #333; margin: 0;">Comprobantes Registrados</h4>';
                echo '<span style="background: #038cce; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">' . $resultado_comprobantes->num_rows . '</span>';
                echo '</div>';
                
                // Lista de comprobantes
                echo '<div style="height: 400px; overflow-y: auto; padding-right: 10px;">';
                while ($comprobante = $resultado_comprobantes->fetch_assoc()) {
                    // Determinar icono según método de pago
                    $icono = '';
                    switch($comprobante['metodo_pago']) {
                        case 'Efectivo': $icono = '💰'; break;
                        case 'Transferencia': $icono = '🏦'; break;
                        default: $icono = '📄';
                    }
                    
                    // Tarjeta de comprobante
                    echo '<div class="comprobante-card">';
                    
                    // Encabezado de la tarjeta
                    echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">';
                    echo '<div style="display: flex; align-items: center; gap: 10px;">';
                    echo '<span style="font-size: 20px;">' . $icono . '</span>';
                    echo '<div>';
                    echo '<strong style="color: #333;">' . htmlspecialchars($comprobante['metodo_pago']) . '</strong>';
                    echo '<div style="color: #666; font-size: 12px; margin-top: 2px;">ID: ' . $comprobante['id'] . '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div style="text-align: right;">';
                    echo '<div style="color: #666; font-size: 12px;">' . date('d/m/Y', strtotime($comprobante['fecha_registro'])) . '</div>';
                    echo '<div style="color: #999; font-size: 11px;">' . date('H:i', strtotime($comprobante['fecha_registro'])) . '</div>';
                    echo '</div>';
                    echo '</div>';
                    
                    // Observación
                    if (!empty($comprobante['observacion'])) {
                        echo '<div style="margin-top: 10px; color: #555; font-size: 13px; padding: 10px; background: white; border-radius: 4px; border: 1px solid #eee;">';
                        echo '<strong style="color: #333;">Observación:</strong><br>';
                        echo htmlspecialchars($comprobante['observacion']);
                        echo '</div>';
                    }
                    
                    // Acciones
                    echo '<div style="margin-top: 10px; display: flex; align-items: center; gap: 10px; padding-top: 10px; border-top: 1px dashed #ddd;">';
                    
                    // Archivo adjunto
                    if (!empty($comprobante['archivo'])) {
                        $extension = strtolower(pathinfo($comprobante['archivo'], PATHINFO_EXTENSION));
                        $file_icon = '';
                        switch($extension) {
                            case 'pdf': $file_icon = '📕'; break;
                            case 'jpg': 
                            case 'jpeg': 
                            case 'png': $file_icon = '🖼️'; break;
                            case 'doc': 
                            case 'docx': $file_icon = '📄'; break;
                            default: $file_icon = '📎';
                        }
                        
                        echo '<a href="' . $comprobante['archivo'] . '" target="_blank" 
                              style="color: #038cce; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; padding: 5px 10px; background: white; border: 1px solid #038cce; border-radius: 4px; font-size: 12px;">';
                        echo '<span style="font-size: 14px;">' . $file_icon . '</span>';
                        echo 'Ver archivo';
                        echo '</a>';
                    } else {
                        echo '<span style="color: #999; font-size: 12px; padding: 5px 10px; background: #f8f9fa; border-radius: 4px;">Sin archivo adjunto</span>';
                    }
                    
                    // Botón eliminar
                    echo '<button onclick="eliminarComprobante(' . $comprobante['id'] . ', ' . $id . ')" 
                          style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 5px;">';
                    echo '<span style="font-size: 14px;">🗑️</span>';
                    echo 'Eliminar';
                    echo '</button>';
                    
                    echo '</div>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                // Mensaje cuando no hay comprobantes
                echo '<div style="text-align: center; padding: 40px 20px;">';
                echo '<div style="font-size: 60px; color: #ddd; margin-bottom: 20px;">📄</div>';
                echo '<h4 style="color: #666; margin-bottom: 10px;">No hay comprobantes registrados</h4>';
                echo '<p style="color: #999; font-size: 14px;">Agrega el primer comprobante usando el formulario</p>';
                echo '</div>';
            }
            
            echo '</div>';
            echo '</div>';
            
            echo '</div>';
            echo '</div>';
            
        } elseif ($tab == 'observaciones') {
            // Pestaña 4: Observaciones (NUEVA)
            echo '<div id="observaciones" class="tab-pane active">';
            echo '<div style="padding: 20px;">';
            
            // Formulario para agregar observación
            echo '<div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #dee2e6;">';
            echo '<h4 style="color: #333; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">Agregar Nueva Observación</h4>';
            echo '<form id="formObservacion" method="POST" action="guardar_observacion1.php" style="display: grid; gap: 15px;">';
            echo '<input type="hidden" name="usuario_id" value="' . $id . '">';
            echo '<input type="hidden" name="csrf_token" value="' . obtener_token_csrf() . '">';
            echo '<div>';
            echo '<textarea name="observacion" rows="4" placeholder="Escribe una observación sobre este cliente..." 
                  style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; resize: vertical; font-family: inherit;" 
                  required></textarea>';
            echo '</div>';
            echo '<div>';
            echo '<button type="submit" name="agregar_observacion" 
                  style="background-color: #28a745; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px;">
                  <span style="margin-right: 8px;">➕</span> Guardar Observación</button>';
            echo '</div>';
            echo '</form>';
            echo '</div>';
            // Lista de observaciones existentes
            echo '<h4 style="color: #333; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">Observaciones Registradas</h4>';
            
            // Obtener observaciones
            $sql_observaciones = "SELECT o.*, u.nombre as creador_nombre 
                                 FROM observaciones_clientes o 
                                 LEFT JOIN usuarios_sistema u ON o.creado_por = u.id 
                                 WHERE o.usuario_id = $id 
                                 ORDER BY o.fecha_creacion DESC";
            $resultado_observaciones = $conexion->query($sql_observaciones);
            
            if ($resultado_observaciones && $resultado_observaciones->num_rows > 0) {
                echo '<div style="max-height: 400px; overflow-y: auto; padding-right: 10px;">';
                
                while ($observacion = $resultado_observaciones->fetch_assoc()) {
                    $fecha = date('d/m/Y H:i', strtotime($observacion['fecha_creacion']));
                    
                    echo '<div class="observacion-card" style="background: white; padding: 15px; margin-bottom: 15px; border-radius: 6px; border-left: 4px solid #ffc600; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">';
                    echo '<div style="display: flex; justify-content: space-between; margin-bottom: 10px; align-items: center;">';
                    echo '<div style="display: flex; align-items: center; gap: 10px;">';
                    echo '<span style="font-size: 20px;">📝</span>';
                    echo '<div>';
                    echo '<strong style="color: #333;">' . htmlspecialchars($observacion['creador_nombre']) . '</strong>';
                    echo '<div style="color: #666; font-size: 12px; margin-top: 2px;">ID: ' . $observacion['id'] . '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div style="text-align: right;">';
                    echo '<div style="color: #666; font-size: 12px;">' . $fecha . '</div>';
                    echo '</div>';
                    echo '</div>';
                    
                    // Contenido de la observación
                    echo '<div style="color: #555; line-height: 1.5; padding: 10px; background: #f9f9f9; border-radius: 4px; border: 1px solid #eee;">';
                    echo nl2br(htmlspecialchars($observacion['observacion']));
                    echo '</div>';
                    
                    // Botón eliminar
                    echo '<div style="margin-top: 10px; text-align: right;">';
                    echo '<button onclick="eliminarObservacion(' . $observacion['id'] . ', ' . $id . ')" 
                          style="background-color: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; display: inline-flex; align-items: center; gap: 5px;">';
                    echo '<span style="font-size: 14px;">🗑️</span>';
                    echo 'Eliminar';
                    echo '</button>';
                    echo '</div>';
                    
                    echo '</div>';
                }
                
                echo '</div>';
            } else {
                echo '<div style="text-align: center; padding: 40px 20px;">';
                echo '<div style="font-size: 60px; color: #ddd; margin-bottom: 20px;">📝</div>';
                echo '<h4 style="color: #666; margin-bottom: 10px;">No hay observaciones registradas</h4>';
                echo '<p style="color: #999; font-size: 14px;">Agrega la primera observación usando el formulario superior</p>';
                echo '</div>';
            }
            
            echo '</div>';
            echo '</div>';
        }
        
    } else {
        echo '<p style="text-align: center; color: #666;">Usuario no encontrado</p>';
    }
} else {
    echo '<p style="text-align: center; color: #666;">ID de usuario no proporcionado</p>';
}

$conexion->close();
?>
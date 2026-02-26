<?php
require_once 'verificar_sesion.php';
// Iniciar buffer de salida
ob_start();

$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Obtener datos del usuario
    $sql_usuario = "SELECT * FROM usuarios WHERE id = $id";
    $resultado = $conexion->query($sql_usuario);
    
    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        
        // Fecha actual del pago
        $fecha_actual = date('Y-m-d');
        
        // Fecha de inscripción original
        $fecha_inscripcion = $usuario['ins'];
        
        // Fecha de vencimiento actual
        $fecha_vencimiento_actual = $usuario['fecha_vencimiento'];
        
        // Verificar si la fecha de vencimiento actual es futura (no ha vencido)
        $es_futuro = strtotime($fecha_vencimiento_actual) > strtotime($fecha_actual);
        
        if ($es_futuro) {
            // Si NO ha vencido, sumar 30 días a la fecha de vencimiento actual
            $nueva_fecha_vencimiento = date('Y-m-d', strtotime($fecha_vencimiento_actual . ' +30 days'));
            
            // Asegurar que mantenga relación con la fecha de inscripción
            // Calculamos la diferencia en días desde la inscripción
            $dias_desde_inscripcion = floor((strtotime($nueva_fecha_vencimiento) - strtotime($fecha_inscripcion)) / (60 * 60 * 24));
            
            // Ajustamos para que sea múltiplo de 30
            $periodos = ceil($dias_desde_inscripcion / 30);
            $nueva_fecha_vencimiento = date('Y-m-d', strtotime($fecha_inscripcion . ' + ' . ($periodos * 30) . ' days'));
        } else {
            // Si YA venció, calcular cuántos periodos completos de 30 días han pasado desde la inscripción
            $dias_desde_inscripcion = floor((strtotime($fecha_actual) - strtotime($fecha_inscripcion)) / (60 * 60 * 24));
            $periodos_pasados = floor($dias_desde_inscripcion / 30);
            
            // El próximo periodo a pagar es el siguiente
            $periodo_a_pagar = $periodos_pasados + 1;
            
            // Calcular la nueva fecha de vencimiento
            $nueva_fecha_vencimiento = date('Y-m-d', strtotime($fecha_inscripcion . ' + ' . ($periodo_a_pagar * 30) . ' days'));
            
            // Verificar si esta fecha es todavía anterior a hoy
            if (strtotime($nueva_fecha_vencimiento) < strtotime($fecha_actual)) {
                $periodo_a_pagar++;
                $nueva_fecha_vencimiento = date('Y-m-d', strtotime($fecha_inscripcion . ' + ' . ($periodo_a_pagar * 30) . ' days'));
            }
        }
        
        // Calcular días restantes
        $alerta_dias = floor((strtotime($nueva_fecha_vencimiento) - strtotime($fecha_actual)) / (60 * 60 * 24));
        
        // Actualizar fechas de pago
        $sql = "UPDATE usuarios SET 
                fecha_pago = '$fecha_actual',
                fecha_vencimiento = '$nueva_fecha_vencimiento',
                alerta_dias = '$alerta_dias'
                WHERE id = $id";
        
        if ($conexion->query($sql) === TRUE) {
            // Extraer monto de la mensualidad para contabilidad
            preg_match('/\$([\d,.]+)/', $usuario['mensualidad'], $matches);
            $monto_mensualidad = 0;
            if (isset($matches[1])) {
                $monto_mensualidad = str_replace(['.', ','], '', $matches[1]);
            }
            
            // Registrar pago en contabilidad
            $sql_contabilidad = "INSERT INTO contabilidad (tipo, plan, servicio, monto, fecha, descripcion) 
                                VALUES ('ingreso', '$usuario[comunidad]', 'mensualidad', '$monto_mensualidad', '$fecha_actual', 
                                        'Pago mensualidad de $usuario[nombre] $usuario[apellidos] - $usuario[mensualidad]')";
            $conexion->query($sql_contabilidad);
            
            // Redirigir inmediatamente a la interfaz principal
            header('Location: GestionUsuarios.php?pago=exito');
            exit();
        } else {
            // Mostrar error y redirigir
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al registrar el pago',
                    confirmButtonColor: '#ffc600'
                }).then(() => {
                    window.location.href = 'GestionUsuarios.php';
                });
            </script>";
        }
    }
} else {
    // Si no hay ID, redirigir a la interfaz principal
    header('Location: GestionUsuarios.php');
    exit();
}

$conexion->close();
ob_end_flush();
?>
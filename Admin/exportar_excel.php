<?php
require_once 'verificar_sesion.php';
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "deportia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta para obtener todos los ingresos, agrupados y con totales
$sql = "SELECT 
            DATE_FORMAT(fecha, '%Y-%m') as Mes,
            plan as Plan,
            servicio as Servicio,
            SUM(monto) as Total
        FROM contabilidad 
        WHERE tipo = 'ingreso'
        GROUP BY DATE_FORMAT(fecha, '%Y-%m'), plan, servicio
        ORDER BY Mes DESC, Plan ASC, Servicio ASC";

$resultado = $conexion->query($sql);

// También obtener totales por plan
$sql_totales_plan = "SELECT 
                        plan as Plan,
                        SUM(monto) as Total_Plan
                     FROM contabilidad 
                     WHERE tipo = 'ingreso'
                     GROUP BY plan 
                     ORDER BY Total_Plan DESC";

$resultado_totales_plan = $conexion->query($sql_totales_plan);

// Obtener totales por servicio (Nutrición y Fisioterapia)
$sql_totales_servicio = "SELECT 
                            servicio as Servicio,
                            SUM(monto) as Total_Servicio
                         FROM contabilidad 
                         WHERE tipo = 'ingreso' 
                           AND servicio IN ('Nutrición', 'Fisioterapia')
                         GROUP BY servicio";

$resultado_totales_servicio = $conexion->query($sql_totales_servicio);

// Obtener total general
$sql_total_general = "SELECT SUM(monto) as Total_General 
                      FROM contabilidad 
                      WHERE tipo = 'ingreso'";
$resultado_total = $conexion->query($sql_total_general);
$total_general = $resultado_total->fetch_assoc()['Total_General'];

// Configurar headers para descarga de archivo CSV (Excel puede abrir CSV)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=ganancias_deportia_' . date('Y-m-d') . '.csv');

// Crear el archivo de salida
$output = fopen('php://output', 'w');

// Escribir encabezado del reporte
fputcsv($output, array('REPORTE DE GANANCIAS - DEPORTIA'));
fputcsv($output, array('Fecha de generación:', date('d/m/Y H:i:s')));
fputcsv($output, array('')); // Línea en blanco

// Escribir total general
fputcsv($output, array('GANANCIAS TOTALES:', '$' . number_format($total_general, 0, ',', '.')));
fputcsv($output, array('')); // Línea en blanco

// Escribir totales por servicio (Nutrición y Fisioterapia)
fputcsv($output, array('TOTALES POR SERVICIO ESPECIAL:'));
fputcsv($output, array('Servicio', 'Total'));
if ($resultado_totales_servicio && $resultado_totales_servicio->num_rows > 0) {
    while($servicio = $resultado_totales_servicio->fetch_assoc()) {
        fputcsv($output, array(
            $servicio['Servicio'],
            '$' . number_format($servicio['Total_Servicio'], 0, ',', '.')
        ));
    }
}
fputcsv($output, array('')); // Línea en blanco

// Escribir totales por plan
fputcsv($output, array('TOTALES POR PLAN:'));
fputcsv($output, array('Plan', 'Total', '% del Total'));
if ($resultado_totales_plan && $resultado_totales_plan->num_rows > 0) {
    while($plan = $resultado_totales_plan->fetch_assoc()) {
        $porcentaje = ($total_general > 0) ? ($plan['Total_Plan'] / $total_general * 100) : 0;
        fputcsv($output, array(
            $plan['Plan'],
            '$' . number_format($plan['Total_Plan'], 0, ',', '.'),
            number_format($porcentaje, 2) . '%'
        ));
    }
}
fputcsv($output, array('')); // Línea en blanco

// Escribir detalles mensuales
fputcsv($output, array('DETALLE MENSUAL POR PLAN Y SERVICIO:'));
fputcsv($output, array('Mes', 'Plan', 'Servicio', 'Total'));

// Variables para calcular totales por mes
$mes_actual = '';
$total_mes = 0;
$totales_por_mes = array();

if ($resultado && $resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        // Acumular total por mes
        if (!isset($totales_por_mes[$fila['Mes']])) {
            $totales_por_mes[$fila['Mes']] = 0;
        }
        $totales_por_mes[$fila['Mes']] += $fila['Total'];
        
        // Escribir fila de detalle
        fputcsv($output, array(
            $fila['Mes'],
            $fila['Plan'],
            $fila['Servicio'],
            '$' . number_format($fila['Total'], 0, ',', '.')
        ));
    }
} else {
    fputcsv($output, array('No hay datos disponibles'));
}

fputcsv($output, array('')); // Línea en blanco

// Escribir resumen por mes
fputcsv($output, array('RESUMEN POR MES:'));
fputcsv($output, array('Mes', 'Total'));
foreach($totales_por_mes as $mes => $total) {
    fputcsv($output, array(
        $mes,
        '$' . number_format($total, 0, ',', '.')
    ));
}

fputcsv($output, array('')); // Línea en blanco
fputcsv($output, array('NOTAS:'));
fputcsv($output, array('1. Este reporte incluye solo ingresos/ganancias'));
fputcsv($output, array('2. Los valores están en pesos colombianos ($)'));
fputcsv($output, array('3. Filtre por plan en Excel usando la función de filtro'));
fputcsv($output, array('4. Use Tablas Dinámicas en Excel para análisis avanzado'));

// Cerrar conexión
$conexion->close();
fclose($output);
exit;
?>
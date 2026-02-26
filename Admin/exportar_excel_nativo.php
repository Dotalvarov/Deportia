<?php
require_once 'verificar_sesion.php';
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "deportia");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consultas para obtener los datos
$sql_total = "SELECT 
                SUM(monto) as total_ingresos,
                SUM(CASE WHEN servicio = 'Nutrición' THEN monto ELSE 0 END) as total_nutricion,
                SUM(CASE WHEN servicio = 'Fisioterapia' THEN monto ELSE 0 END) as total_fisioterapia
              FROM contabilidad
              WHERE tipo = 'ingreso'";

$resultado_total = $conexion->query($sql_total);
$totales = $resultado_total->fetch_assoc();

$sql_planes = "SELECT plan, SUM(monto) as total 
               FROM contabilidad 
               WHERE tipo = 'ingreso'
               GROUP BY plan 
               ORDER BY total DESC";

$resultado_planes = $conexion->query($sql_planes);

$sql_detalle = "SELECT 
                    DATE_FORMAT(fecha, '%Y-%m') as Mes,
                    plan as Plan,
                    servicio as Servicio,
                    SUM(monto) as Total
                FROM contabilidad 
                WHERE tipo = 'ingreso'
                GROUP BY DATE_FORMAT(fecha, '%Y-%m'), plan, servicio
                ORDER BY Mes DESC, Plan ASC, Servicio ASC";

$resultado_detalle = $conexion->query($sql_detalle);

// Configurar headers para descarga
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="ganancias_deportia_' . date('Y-m-d') . '.xls"');
header('Cache-Control: max-age=0');

// Iniciar contenido HTML
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }
        th {
            background-color: #038cce;
            color: white;
            font-weight: bold;
            padding: 8px;
            border: 1px solid #ddd;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .total-row {
            background-color: #28a745;
            color: white;
            font-weight: bold;
        }
        .subtitle {
            background-color: #ffc600;
            color: #333;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            font-size: 14px;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            color: #038cce;
            margin: 10px 0;
        }
    </style>
</head>
<body>

    <div class="title">REPORTE DE GANANCIAS - DEPORTIA</div>
    <div style="text-align: center; margin-bottom: 20px;">Fecha de generación: <?php echo date('d/m/Y H:i:s'); ?></div>

    <!-- Resumen General -->
    <table>
        <tr>
            <td colspan="2" class="subtitle">GANANCIAS TOTALES</td>
        </tr>
        <tr>
            <td><strong>Total General de Ganancias:</strong></td>
            <td>$<?php echo number_format($totales['total_ingresos'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td><strong>Nutrición:</strong></td>
            <td>$<?php echo number_format($totales['total_nutricion'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td><strong>Fisioterapia:</strong></td>
            <td>$<?php echo number_format($totales['total_fisioterapia'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td><strong>Otros Servicios:</strong></td>
            <td>$<?php echo number_format($totales['total_ingresos'] - $totales['total_nutricion'] - $totales['total_fisioterapia'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <!-- Totales por Plan -->
    <table>
        <tr>
            <td colspan="3" class="subtitle">TOTALES POR PLAN</td>
        </tr>
        <tr>
            <th>Plan</th>
            <th>Total</th>
            <th>% del Total</th>
        </tr>
        <?php
        $total_general = $totales['total_ingresos'];
        while($plan = $resultado_planes->fetch_assoc()): 
            $porcentaje = ($total_general > 0) ? ($plan['total'] / $total_general * 100) : 0;
        ?>
            <tr>
                <td><?php echo htmlspecialchars($plan['plan']); ?></td>
                <td>$<?php echo number_format($plan['total'], 0, ',', '.'); ?></td>
                <td><?php echo number_format($porcentaje, 2); ?>%</td>
            </tr>
        <?php endwhile; ?>
    </table>

    <!-- Detalle Mensual -->
    <table>
        <tr>
            <td colspan="4" class="subtitle">DETALLE MENSUAL POR PLAN Y SERVICIO</td>
        </tr>
        <tr>
            <th>Mes</th>
            <th>Plan</th>
            <th>Servicio</th>
            <th>Total</th>
        </tr>
        <?php
        $totales_mes = array();
        while($detalle = $resultado_detalle->fetch_assoc()):
            // Acumular total por mes
            if (!isset($totales_mes[$detalle['Mes']])) {
                $totales_mes[$detalle['Mes']] = 0;
            }
            $totales_mes[$detalle['Mes']] += $detalle['Total'];
        ?>
            <tr>
                <td><?php echo htmlspecialchars($detalle['Mes']); ?></td>
                <td><?php echo htmlspecialchars($detalle['Plan']); ?></td>
                <td><?php echo htmlspecialchars($detalle['Servicio']); ?></td>
                <td>$<?php echo number_format($detalle['Total'], 0, ',', '.'); ?></td>
            </tr>
        <?php endwhile; ?>
        
        <!-- Totales por mes -->
        <?php foreach($totales_mes as $mes => $total): ?>
            <tr class="total-row">
                <td colspan="3"><strong>TOTAL <?php echo $mes; ?></strong></td>
                <td>$<?php echo number_format($total, 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Últimos 3 meses -->
    <?php
    $sql_meses = "SELECT 
                    DATE_FORMAT(fecha, '%Y-%m') as Mes,
                    SUM(CASE WHEN servicio = 'mensualidad' THEN monto ELSE 0 END) as Mensualidades,
                    SUM(CASE WHEN servicio = 'Nutrición' THEN monto ELSE 0 END) as Nutricion,
                    SUM(CASE WHEN servicio = 'Fisioterapia' THEN monto ELSE 0 END) as Fisioterapia,
                    SUM(monto) as Total
                  FROM contabilidad 
                  WHERE tipo = 'ingreso'
                  GROUP BY DATE_FORMAT(fecha, '%Y-%m')
                  ORDER BY Mes DESC
                  LIMIT 3";
    $resultado_meses = $conexion->query($sql_meses);
    ?>
    <table>
        <tr>
            <td colspan="5" class="subtitle">COMPARATIVO ÚLTIMOS 3 MESES</td>
        </tr>
        <tr>
            <th>Mes</th>
            <th>Mensualidades</th>
            <th>Nutrición</th>
            <th>Fisioterapia</th>
            <th>Total</th>
        </tr>
        <?php
        while($mes = $resultado_meses->fetch_assoc()):
        ?>
            <tr>
                <td><?php echo htmlspecialchars($mes['Mes']); ?></td>
                <td>$<?php echo number_format($mes['Mensualidades'], 0, ',', '.'); ?></td>
                <td>$<?php echo number_format($mes['Nutricion'], 0, ',', '.'); ?></td>
                <td>$<?php echo number_format($mes['Fisioterapia'], 0, ',', '.'); ?></td>
                <td>$<?php echo number_format($mes['Total'], 0, ',', '.'); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <!-- Notas -->
    <table>
        <tr>
            <td colspan="5" class="subtitle">NOTAS</td>
        </tr>
        <tr>
            <td colspan="5">
                1. Este reporte incluye solo ingresos/ganancias<br>
                2. Los valores están en pesos colombianos ($)<br>
                3. Use los filtros de Excel para analizar por plan<br>
                4. Los totales pueden no coincidir por redondeo de decimales
            </td>
        </tr>
    </table>

</body>
</html>
<?php
$conexion->close();
exit;
?>
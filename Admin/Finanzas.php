<?php
require_once 'verificar_sesion.php';

// Conexión y consultas deben estar aquí, después de verificar sesión
$conexion = new mysqli("localhost", "root", "", "deportia");
$conexion->set_charset("utf8");

// Obtener fecha actual y meses anteriores
$fecha_actual = date('Y-m');
$mes_anterior_1 = date('Y-m', strtotime('-1 month'));
$mes_anterior_2 = date('Y-m', strtotime('-2 months'));

// Totales generales SOLO INGRESOS
$sql_total = "SELECT 
                SUM(monto) as total_ingresos,
                SUM(CASE WHEN servicio = 'Nutrición' THEN monto ELSE 0 END) as total_nutricion,
                SUM(CASE WHEN servicio = 'Fisioterapia' THEN monto ELSE 0 END) as total_fisioterapia
              FROM contabilidad
              WHERE tipo = 'ingreso'";

$resultado = $conexion->query($sql_total);
$totales = $resultado->fetch_assoc();

// Totales por mes SOLO INGRESOS
$sql_meses = "SELECT 
                DATE_FORMAT(fecha, '%Y-%m') as mes,
                SUM(CASE WHEN servicio = 'mensualidad' THEN monto ELSE 0 END) as total_mensualidades,
                SUM(CASE WHEN servicio = 'Nutrición' THEN monto ELSE 0 END) as total_nutricion,
                SUM(CASE WHEN servicio = 'Fisioterapia' THEN monto ELSE 0 END) as total_fisioterapia,
                SUM(monto) as total_general
              FROM contabilidad 
              WHERE tipo = 'ingreso' 
              GROUP BY DATE_FORMAT(fecha, '%Y-%m')
              ORDER BY mes DESC 
              LIMIT 3";

$resultado_meses = $conexion->query($sql_meses);
$datos_meses = array();
while($fila = $resultado_meses->fetch_assoc()) {
    $datos_meses[] = $fila;
}

// Totales por plan SOLO INGRESOS
$sql_planes = "SELECT plan, SUM(monto) as total 
               FROM contabilidad 
               WHERE tipo = 'ingreso' 
               GROUP BY plan 
               ORDER BY total DESC";

$resultado_planes = $conexion->query($sql_planes);

// Datos para gráficos
$labels = [];
$mensualidades = [];
$nutricion = [];
$fisioterapia = [];

foreach($datos_meses as $mes) {
    $labels[] = $mes['mes'];
    $mensualidades[] = $mes['total_mensualidades'];
    $nutricion[] = $mes['total_nutricion'];
    $fisioterapia[] = $mes['total_fisioterapia'];
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Finanzas - Ganancias</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400" />
    <script src="JavaScript/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        /* Estilos para Finanzas */
        .contenedor-finanzas {
            padding: 20px;
        }

        .resumen-mensual {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .tarjetas-resumen {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .tarjeta-resumen {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border-top: 4px solid #038cce;
        }

        .tarjeta-resumen h3 {
            color: #333;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .tarjeta-resumen .monto {
            font-size: 24px;
            font-weight: bold;
            color: #038cce;
        }

        .tarjeta-resumen.ingresos { border-top-color: #28a745; }
        .tarjeta-resumen.ingresos .monto { color: #28a745; }

        .graficos-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .grafico {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
        }

        .grafico h3 {
            color: #333;
            margin-bottom: 20px;
        }

        .canvas-container {
            height: 300px;
            position: relative;
        }

        .tabla-finanzas {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        .tabla-finanzas table {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-finanzas th,
        .tabla-finanzas td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .tabla-finanzas th {
            background-color: #038cce;
            color: white;
        }

        .tabla-finanzas tr:hover {
            background-color: #f5f5f5;
        }

        .filtros {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .filtros input,
        .filtros select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .btn-filtrar {
            background-color: #ffc600;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-exportar {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s;
        }
        
        .btn-exportar:hover {
            background-color: #218838;
        }
        
        .encabezado-exportar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .botones-exportacion {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .btn-exportar-csv {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s;
        }
        
        .btn-exportar-csv:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>
    <nav>
        <ul>
            <li id="Logoo"><img src="Imagenes/Menú/logo.png" alt="Logo del Gimnasio"></li>
            <li><a href="Menú.html"><span class="material-symbols-outlined">fitness_center</span>Menú</a></li>
            <li><a href="GestionUsuarios.php"><span class="material-symbols-outlined">manage_accounts</span>Gestión de Usuarios</a></li>
            <li><a href="Ghumana.php"><span class="material-symbols-outlined">diversity_3</span>Gestión Humana</a></li>
            <li><a id="marca" href="Finanzas.php"><span class="material-symbols-outlined">finance_mode</span>Finanzas</a></li>
            <li>
                <a href="logout.php" style="color: #dc3545;">
                    <span class="material-symbols-outlined">logout</span>
                    Cerrar Sesión
                </a>
            </li>
        </ul>
    </nav>

    <div class="contenedor-finanzas">
        <div class="encabezado-exportar">
            <h2>Ganancias - Reporte Financiero</h2>
            <div class="botones-exportacion">
                <button class="btn-exportar-csv" onclick="exportarCSV()">
                    <span class="material-symbols-outlined">download</span>
                    Exportar CSV
                </button>
                <button class="btn-exportar" onclick="exportarExcel()">
                    <span class="material-symbols-outlined">download</span>
                    Exportar Excel (XLSX)
                </button>
            </div>
        </div>
        
        <div class="resumen-mensual">
            <h2>Resumen de Ganancias</h2>
            <div class="tarjetas-resumen">
                <div class="tarjeta-resumen ingresos">
                    <h3>Ganancias Totales</h3>
                    <div class="monto">$<?php echo number_format($totales['total_ingresos'], 0, ',', '.'); ?></div>
                </div>
                <div class="tarjeta-resumen">
                    <h3>Nutrición</h3>
                    <div class="monto">$<?php echo number_format($totales['total_nutricion'], 0, ',', '.'); ?></div>
                </div>
                <div class="tarjeta-resumen">
                    <h3>Fisioterapia</h3>
                    <div class="monto">$<?php echo number_format($totales['total_fisioterapia'], 0, ',', '.'); ?></div>
                </div>
                <div class="tarjeta-resumen">
                    <h3>Otros Servicios</h3>
                    <div class="monto">$<?php echo number_format($totales['total_ingresos'] - $totales['total_nutricion'] - $totales['total_fisioterapia'], 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>

        <div class="graficos-container">
            <div class="grafico">
                <h3>Comparación Últimos 3 Meses</h3>
                <div class="canvas-container">
                    <canvas id="graficoComparacion"></canvas>
                </div>
            </div>
            
            <div class="grafico">
                <h3>Distribución por Servicio</h3>
                <div class="canvas-container">
                    <canvas id="graficoDistribucion"></canvas>
                </div>
            </div>
        </div>

        <div class="tabla-finanzas">
            <h3>Ganancias por Plan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Total</th>
                        <th>% del Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $conexion = new mysqli("localhost", "root", "", "deportia");
                    $conexion->set_charset("utf8");
                    $resultado_planes = $conexion->query($sql_planes);
                    $total_general = $totales['total_ingresos'];
                    
                    while($plan = $resultado_planes->fetch_assoc()): 
                        $porcentaje = ($total_general > 0) ? ($plan['total'] / $total_general * 100) : 0;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($plan['plan'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>$<?php echo number_format($plan['total'], 0, ',', '.'); ?></td>
                            <td><?php echo number_format($porcentaje, 2); ?>%</td>
                        </tr>
                    <?php endwhile; ?>
                    <?php $conexion->close(); ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Gráfico de comparación
        var ctxComparacion = document.getElementById('graficoComparacion').getContext('2d');
        var graficoComparacion = new Chart(ctxComparacion, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels, JSON_UNESCAPED_UNICODE); ?>,
                datasets: [
                    {
                        label: 'Mensualidades',
                        data: <?php echo json_encode($mensualidades); ?>,
                        backgroundColor: 'rgba(255, 198, 0, 0.8)',
                        borderColor: 'rgba(255, 198, 0, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Nutrición',
                        data: <?php echo json_encode($nutricion); ?>,
                        backgroundColor: 'rgba(3, 140, 206, 0.8)',
                        borderColor: 'rgba(3, 140, 206, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Fisioterapia',
                        data: <?php echo json_encode($fisioterapia); ?>,
                        backgroundColor: 'rgba(40, 167, 69, 0.8)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': $' + context.raw.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Gráfico de distribución
        var ctxDistribucion = document.getElementById('graficoDistribucion').getContext('2d');
        var graficoDistribucion = new Chart(ctxDistribucion, {
            type: 'doughnut',
            data: {
                labels: ['Mensualidades', 'Nutrición', 'Fisioterapia', 'Otros'],
                datasets: [{
                    data: [
                        <?php echo $totales['total_ingresos'] - $totales['total_nutricion'] - $totales['total_fisioterapia']; ?>,
                        <?php echo $totales['total_nutricion']; ?>,
                        <?php echo $totales['total_fisioterapia']; ?>,
                        0
                    ],
                    backgroundColor: [
                        'rgba(255, 198, 0, 0.8)',
                        'rgba(3, 140, 206, 0.8)',
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(108, 117, 125, 0.8)'
                    ],
                    borderColor: [
                        'rgba(255, 198, 0, 1)',
                        'rgba(3, 140, 206, 1)',
                        'rgba(40, 167, 69, 1)',
                        'rgba(108, 117, 125, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || 0;
                                var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                var percentage = Math.round((value / total) * 100);
                                return label + ': $' + value.toLocaleString() + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });

        // Función para exportar a CSV
        function exportarCSV() {
            window.location.href = 'exportar_excel.php';
        }

        function exportarExcel() {
            window.location.href = 'exportar_excel_nativo.php';
        }
    </script>
</body>
</html>
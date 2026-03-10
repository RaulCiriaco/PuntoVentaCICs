<?php
session_start();
include "../config/conexion.php";

// === DATOS GENERALES ===
$sqlGeneral = "
    SELECT 
        SUM(v.Total) AS GananciaTotal,
        SUM(dv.Cantidad) AS ProductosTotales
    FROM Ventas v
    JOIN detalleventa dv ON v.IdVenta = dv.IdVenta
";
$general = $conn->query($sqlGeneral)->fetch_assoc();
$gananciaTotal = $general['GananciaTotal'] ?? 0;
$productosTotales = $general['ProductosTotales'] ?? 0;

// === VENTAS DIARIAS ===
$sqlDiario = "
    SELECT 
        DATE(v.Fecha) AS Dia,
        SUM(dv.Cantidad) AS ProductosVendidos,
        SUM(v.Total) AS TotalDia
    FROM Ventas v
    JOIN detalleventa dv ON v.IdVenta = dv.IdVenta
    GROUP BY Dia
    ORDER BY Dia DESC
";
$resDiario = $conn->query($sqlDiario);

// === VENTAS SEMANALES ===
$sqlSemanal = "
    SELECT 
        YEAR(v.Fecha) AS Año,
        WEEK(v.Fecha, 1) AS Semana,
        SUM(dv.Cantidad) AS ProductosVendidos,
        SUM(v.Total) AS TotalSemana
    FROM Ventas v
    JOIN detalleventa dv ON v.IdVenta = dv.IdVenta
    GROUP BY Año, Semana
    ORDER BY Año DESC, Semana DESC
";
$resSemanal = $conn->query($sqlSemanal);

// === VENTAS MENSUALES ===
$sqlMensual = "
    SELECT 
        YEAR(v.Fecha) AS Año,
        MONTH(v.Fecha) AS Mes,
        SUM(dv.Cantidad) AS ProductosVendidos,
        SUM(v.Total) AS TotalMes
    FROM Ventas v
    JOIN detalleventa dv ON v.IdVenta = dv.IdVenta
    GROUP BY Año, Mes
    ORDER BY Año DESC, Mes DESC
";
$resMensual = $conn->query($sqlMensual);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes de Ventas</title>
   <style>
@keyframes fondoAnimado {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    background-color: #f4f0f8;
    display: flex;
    flex-direction: column;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
    color: #000000;
}

.resumen {
    background: linear-gradient(90deg, #a03cc2, #d063d9);
    padding: 30px;
    width: 100%;
    text-align: center;
    position: relative;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

.resumen h2,
.resumen p {
    margin: 0;
    color: #000;
    font-size: 30px;
    font-weight: bold;
}

.resumen p {
    font-size: 20px;
}

.container {
    max-width: 1350px;
    margin: 40px auto;
    padding: 40px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(160, 60, 194, 0.1);
}

.reportes-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px;
}

.reporte {
    flex: 1;
    min-width: 300px;
}

h3 {
    background: #a03cc2;
    color: white;
    padding: 14px;
    border-radius: 6px;
    text-align: center;
    font-size: 22px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: white;
    box-shadow: 0 0 8px rgba(160, 60, 194, 0.05);
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid #a03cc2;
}

th, td {
    padding: 14px;
    text-align: center;
    font-size: 18px;
    border: 1px solid #a03cc2;
    color: #000000;
}

th {
    background: #a03cc2;
    color: white;
}

tr:nth-child(even) {
    background: #f1e7f6;
}

tr:hover {
    background: #e1bee7;
}

.volver {
    display: inline-block;
    background: linear-gradient(to right, #a03cc2, #d063d9);
    color: white;
    font-weight: bold;
    font-size: 16px;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    margin-top: 20px;
    transition: background 0.3s, transform 0.2s;
    font-family: 'Segoe UI', sans-serif;
}

.volver:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.05);
}

@media screen and (max-width: 768px) {
    .reportes-container {
        flex-direction: column;
    }

    table, th, td {
        font-size: 16px;
    }

    .resumen h2 {
        font-size: 26px;
    }
}

</style>

</head>
<body>

    <div class="resumen">
        <h2>📊 Resumen General de Ventas</h2>
        <p><strong>Total Ganancias:</strong> $<?= number_format($gananciaTotal, 2) ?></p>
        <p><strong>Total Productos Vendidos:</strong> <?= $productosTotales ?></p>
    </div>

    <div class="container">
        <div class="reportes-container">
            <!-- 🔹 Ventas Diarias -->
            <div class="reporte">
                <h3>📅 Ventas Diarias</h3>
                <table>
                    <tr><th>Fecha</th><th>Productos Vendidos</th><th>Total del Día</th></tr>
                    <?php while ($row = $resDiario->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['Dia'] ?></td>
                            <td><?= $row['ProductosVendidos'] ?></td>
                            <td>$<?= number_format($row['TotalDia'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <!-- 🔹 Ventas Semanales -->
            <div class="reporte">
                <h3>📈 Ventas Semanales</h3>
                <table>
                    <tr><th>Año</th><th>Semana</th><th>Productos Vendidos</th><th>Total</th></tr>
                    <?php while ($row = $resSemanal->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['Año'] ?></td>
                            <td><?= $row['Semana'] ?></td>
                            <td><?= $row['ProductosVendidos'] ?></td>
                            <td>$<?= number_format($row['TotalSemana'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <!-- 🔹 Ventas Mensuales -->
            <div class="reporte">
                <h3>📆 Ventas Mensuales</h3>
                <table>
                    <tr><th>Año</th><th>Mes</th><th>Productos Vendidos</th><th>Total</th></tr>
                    <?php while ($row = $resMensual->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['Año'] ?></td>
                            <td><?= str_pad($row['Mes'], 2, "0", STR_PAD_LEFT) ?></td>
                            <td><?= $row['ProductosVendidos'] ?></td>
                            <td>$<?= number_format($row['TotalMes'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>

        <a href="dashboard_admin.php" class="volver">🏠 Regresar al Inicio</a>           
    </div>
</body>
</html>

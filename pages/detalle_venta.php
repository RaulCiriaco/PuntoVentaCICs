<?php
session_start();
include "../config/conexion.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id_venta']) || !is_numeric($_GET['id_venta'])) {
    echo "ID de venta no válido.";
    exit();
}

$idVenta = intval($_GET['id_venta']);

// Consultar datos generales de la venta con info del usuario
$sqlVenta = "
    SELECT v.IdVenta, v.Fecha, v.Total, u.Nombre AS Usuario
    FROM ventas v
    INNER JOIN usuarios u ON v.IdUsuario = u.IdUsuario
    WHERE v.IdVenta = ?
";

$stmtVenta = $conn->prepare($sqlVenta);
$stmtVenta->bind_param("i", $idVenta);
$stmtVenta->execute();
$resultVenta = $stmtVenta->get_result();

if ($resultVenta->num_rows === 0) {
    echo "Venta no encontrada.";
    exit();
}

$venta = $resultVenta->fetch_assoc();
$stmtVenta->close();

// Consultar productos vendidos en detalleventa
$sqlDetalle = "
    SELECT dv.Cantidad, dv.Precio, dv.Subtotal, p.Nombre
    FROM detalleventa dv
    INNER JOIN productos p ON dv.IdProducto = p.IdProducto
    WHERE dv.IdVenta = ?
";

$stmtDetalle = $conn->prepare($sqlDetalle);
$stmtDetalle->bind_param("i", $idVenta);
$stmtDetalle->execute();
$resultDetalle = $stmtDetalle->get_result();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Detalle de Venta #<?php echo $venta['IdVenta']; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3eaff;
            color: #3b0a45;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            background: #6a1b9a;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(106, 27, 154, 0.4);
            color: white;
            margin: 0 auto;
        }
        h2, h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            color: white;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #9c27b0;
            text-align: left;
        }
        th {
            background-color: #7e3ea3;
        }
        tfoot td {
            font-weight: bold;
            font-size: 1.1rem;
        }
        a.back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #e1bee7;
            text-decoration: none;
            font-weight: 600;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Detalle de Venta #<?php echo $venta['IdVenta']; ?></h2>

    <p><strong>Fecha:</strong> <?php echo htmlspecialchars($venta['Fecha']); ?></p>
    <p><strong>Usuario:</strong> <?php echo htmlspecialchars($venta['Usuario']); ?></p>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $resultDetalle->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['Nombre']); ?></td>
                    <td><?php echo $row['Cantidad']; ?></td>
                    <td>$<?php echo number_format($row['Precio'], 2); ?></td>
                    <td>$<?php echo number_format($row['Subtotal'], 2); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;">Total:</td>
                <td>$<?php echo number_format($venta['Total'], 2); ?></td>
            </tr>
        </tfoot>
    </table>

    <a href="dashboard.php" class="back-link">← Volver al Dashboard</a>
</div>
</body>
</html>

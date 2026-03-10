<?php
include "../config/conexion.php";
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Consulta para incluir todos los productos, vendidos o no
$sqlProductos = "
    SELECT 
        p.IdProducto,
        p.Nombre,
        p.Descripcion,
        p.Precio,
        p.Stock,
        p.Categoria,
        p.Imagen,
        COALESCE(SUM(dv.Cantidad), 0) AS TotalVendido
    FROM productos p
    LEFT JOIN detalleventa dv ON p.IdProducto = dv.IdProducto
    GROUP BY p.IdProducto, p.Nombre, p.Descripcion, p.Precio, p.Stock, p.Categoria, p.Imagen
    ORDER BY TotalVendido DESC
";

$resultProductos = $conn->query($sqlProductos);
$productoMasVendido = ($resultProductos->num_rows > 0) ? $resultProductos->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas</title>
    <style>
   body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f0f8;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    color: #000;
}

.container {
    width: 90%;
    max-width: 1100px;
    background: #fff;
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(160, 60, 194, 0.15);
    text-align: center;
}

h2 {
    color: #000;
    font-size: 32px;
    margin-bottom: 24px;
    font-weight: 700;
}

.top-info {
    background: linear-gradient(to right, #a03cc2, #d063d9);
    color: #000;
    padding: 14px 20px;
    font-size: 18px;
    font-weight: bold;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 6px 12px rgba(160, 60, 194, 0.25);
}

.grid-productos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 24px;
}

.producto {
    background: #fff;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 6px 12px rgba(160, 60, 194, 0.1);
    text-align: center;
    border: 2px solid #a03cc2;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.producto:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 18px rgba(160, 60, 194, 0.2);
}

.producto img {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    margin-bottom: 14px;
    border: 3px solid #a03cc2;
}

.stars {
    color: gold;
    font-size: 22px;
    margin-top: 10px;
}

.volver {
    display: inline-block;
    background: linear-gradient(to right, #a03cc2, #d063d9);
    color: #fff;
    font-weight: bold;
    font-size: 16px;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none;
    margin-top: 30px;
    transition: background 0.3s, transform 0.2s;
}

.volver:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.05);
}


    </style>
</head>
<body>

<div class="container">
    <h2>Historial de Ventas</h2>

    <?php if ($productoMasVendido): ?>
        <div class="top-info">
            🔥 Producto más vendido: <strong><?php echo htmlspecialchars($productoMasVendido['Nombre']); ?></strong>  
            Cantidad vendida: <strong><?php echo intval($productoMasVendido['TotalVendido']); ?></strong>
        </div>
    <?php endif; ?>

    <?php $resultProductos->data_seek(0); // Reiniciamos el puntero para incluir todos los productos ?>

    <div class="grid-productos">
        <?php while ($producto = $resultProductos->fetch_assoc()): ?>
            <div class="producto">
                <img src="<?php echo $producto['Imagen'] ? "../assets/imagenes_productos/".$producto['Imagen'] : 'https://via.placeholder.com/120x120?text=Sin+Imagen'; ?>" alt="<?php echo htmlspecialchars($producto['Nombre']); ?>" />
                
                <div class="info-producto">
                    <h3><?php echo htmlspecialchars($producto['Nombre']); ?></h3>
                    <div class="stars"><?php echo str_repeat("⭐", min(5, (int) (intval($producto['TotalVendido']) / 10))); ?></div>
                    <p><strong>Precio:</strong> $<?php echo number_format($producto['Precio'], 2); ?></p>
                    <p><strong>Stock:</strong> <?php echo intval($producto['Stock']); ?></p>
                    <p class="vendido">Total vendido: <?php echo intval($producto['TotalVendido']); ?></p>
                    <div class="stars"><?php echo str_repeat("⭐", (int) min(5, intval($producto['TotalVendido']) / 10)); ?></div>

                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <a href="dashboard_admin.php" class="volver">🏠 Regresar al Inicio</a>
</div>

</body>
</html>

<?php
session_start();
include "../config/conexion.php";

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id_producto = $_GET['id'];
$sql = "SELECT * FROM Productos WHERE IdProducto = $id_producto";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('Producto no encontrado.'); window.location.href='dashboard.php';</script>";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles del Producto</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        .detalle-container { max-width: 500px; margin: auto; padding: 20px; border-radius: 10px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .detalle-container img { max-width: 100%; height: auto; border-radius: 10px; }
        .btn { background-color: #6200ea; color: white; padding: 10px; border: none; cursor: pointer; text-decoration: none; display: block; margin-top: 10px; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="detalle-container">
        <h2><?php echo htmlspecialchars($row['Nombre']); ?></h2>
        <img src="../assets/imagenes_productos/<?php echo htmlspecialchars($row['Imagen']); ?>" alt="<?php echo htmlspecialchars($row['Nombre']); ?>">
        <p><strong>Precio:</strong> $<?php echo htmlspecialchars($row['Precio']); ?></p>
        <p><?php echo htmlspecialchars($row['Descripcion']); ?></p>

        <form action="carrito.php" method="POST">
            <input type="hidden" name="id_producto" value="<?php echo $row['IdProducto']; ?>">
            <button type="submit" class="btn">Agregar al carrito</button>
        </form>

        <a href="dashboard.php" class="btn">Volver</a>
    </div>
</body>
</html>

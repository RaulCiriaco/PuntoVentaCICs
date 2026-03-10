<?php
session_start();
include "../config/conexion.php"; // Conexión a la base de datos

// Verificar que el usuario esté identificado y que haya productos en el carrito
if (!isset($_SESSION['usuario']) || !isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header("Location: dashboard.php");
    exit();
}

$carrito = $_SESSION['carrito'];
$errores = [];

// Verificar stock disponible
foreach ($carrito as $item) {
    $id = intval($item['id']);
    $cantidad = intval($item['cantidad']);

    $sql = "SELECT Stock, Nombre FROM Productos WHERE IdProducto = $id";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        if ($cantidad > $row['Stock']) {
            $errores[] = "No hay suficiente stock para el producto: " . $row['Nombre'];
        }
    } else {
        $errores[] = "Producto con ID $id no encontrado.";
    }
}

if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<script>alert('Error: $error'); window.location.href='dashboard.php';</script>";
    }
    exit();
}

// Calcular total
$total = 0;
foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

$pago = 0;
$cambio = 0;
$compra_finalizada = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pago'])) {
    $pago = floatval($_POST['pago']);

    if ($pago < $total) {
        echo "<script>alert('El pago es insuficiente. Total a pagar: $total'); window.history.back();</script>";
        exit();
    }

    $cambio = $pago - $total;

    // Iniciar transacción
    $conn->begin_transaction();

    try {
        // Obtener ID del usuario directamente de la sesión
        $idUsuario = $_SESSION['usuario']['id'];

        // Insertar en tabla ventas
        $fecha = date('Y-m-d');
        $stmt = $conn->prepare("INSERT INTO ventas (IdUsuario, Fecha, Total) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $idUsuario, $fecha, $total);
        $stmt->execute();
        $idVenta = $conn->insert_id;
        $stmt->close();

        // Insertar en detalleventa y actualizar stock
        foreach ($carrito as $item) {
            $idProducto = intval($item['id']);
            $cantidad = intval($item['cantidad']);
            $precio = floatval($item['precio']);
            $subtotal = $precio * $cantidad;

            // Insertar detalleventa
            $stmt = $conn->prepare("INSERT INTO detalleventa (IdVenta, IdProducto, Cantidad, Precio, Subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidd", $idVenta, $idProducto, $cantidad, $precio, $subtotal);
            $stmt->execute();
            $stmt->close();

            // Actualizar stock
            $conn->query("UPDATE Productos SET Stock = Stock - $cantidad WHERE IdProducto = $idProducto");
        }

        // Confirmar transacción
        $conn->commit();

        // Guardar datos para el comprobante PDF en sesión
        $_SESSION['compra_realizada'] = [
            'carrito' => $carrito,
            'total' => $total,
            'pago' => $pago,
            'cambio' => $cambio,
            'id_venta' => $idVenta,
            'fecha' => $fecha
        ];

        // Limpiar carrito
        $_SESSION['carrito'] = [];

        $compra_finalizada = true;

    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error al procesar la venta: " . $e->getMessage() . "'); window.location.href='dashboard.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra</title>
    <style>
     @keyframes fondoAnimado {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

body {
    font-family: 'Segoe UI', sans-serif;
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
    background-color: rgba(255, 255, 255, 0.95);
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    max-width: 500px;
    text-align: center;
    border: 3px solid #a03cc2;
    color: #000;
}

h2 {
    color: #000; /* "Resumen del carrito" */
    margin-bottom: 20px;
}

ul {
    list-style: none;
    padding-left: 0;
    margin-bottom: 20px;
}

ul li {
    background: #f1e7f6;
    margin-bottom: 8px;
    padding: 12px;
    border-radius: 10px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    color: #000;
}

p.total,
p.payment,
p.change {
    font-size: 1.2rem;
    font-weight: bold;
    color: #000;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    color: #000;
}

label {
    color: #000; /* "Ingrese el pago recibido" */
    font-weight: bold;
}

input[type="number"] {
    padding: 14px;
    border-radius: 8px;
    border: 2px solid #a03cc2;
    font-size: 1rem;
    text-align: center;
    width: 100%;
    background: #f4f0f8;
    color: #000;
}

button,
.btn-download {
    background: linear-gradient(to right, #a03cc2, #d063d9);
    border: none;
    padding: 16px;
    color: white; /* Texto blanco solo en botones */
    font-weight: bold;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s;
    font-size: 16px;
}

button:hover,
.btn-download:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.02);
}

.success-message {
    background: #f1e7f6;
    color: #000;
    text-align: center;
    font-weight: 700;
    padding: 15px;
    border-radius: 10px;
    margin-top: 20px;
}

.volver {
    display: inline-block;
    background: linear-gradient(to right, #a03cc2, #d063d9);
    color: white;
    font-weight: bold;
    font-size: 16px;
    padding: 14px 24px;
    border-radius: 10px;
    text-decoration: none;
    margin-top: 20px;
    transition: background 0.3s ease, transform 0.2s;
}

.volver:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.02);
}


    </style>
</head>
<body>

<div class="container">
    <?php if (!$compra_finalizada): ?>
        <h2>Resumen del Carrito</h2>
        <ul>
            <?php foreach ($carrito as $item): ?>
                <li><span><?php echo htmlspecialchars($item['nombre']); ?> x<?php echo $item['cantidad']; ?></span><span>$<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></span></li>
            <?php endforeach; ?>
        </ul>

        <p class="total">Total a pagar: $<?php echo number_format($total, 2); ?></p>

        <form method="POST">
            <label for="pago" style="color: #4a148c; font-weight: bold;">Ingrese pago recibido ($):</label>
            <input type="number" name="pago" id="pago" step="0.01" min="<?php echo $total; ?>" required />
            <button type="submit">Finalizar Compra</button>
        </form>

        <a href="dashboard.php" class="volver">← Volver al Dashboard</a>

    <?php else: ?>
        <h2>Compra Finalizada</h2>
        <ul>
            <?php foreach ($carrito as $item): ?>
                <li><span><?php echo htmlspecialchars($item['nombre']); ?> x<?php echo $item['cantidad']; ?></span><span>$<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></span></li>
            <?php endforeach; ?>
        </ul>

        <p class="total">Total: $<?php echo number_format($total, 2); ?></p>
        <p class="payment">Pago recibido: $<?php echo number_format($pago, 2); ?></p>
        <p class="change">Cambio: $<?php echo number_format($cambio, 2); ?></p>

        <p class="success-message">¡Compra realizada con éxito! 🎉</p>

        <a href="generar_ticket_pdf.php" target="_blank">
            <button class="btn-download">Descargar Comprobante</button>
        </a>

        <a href="dashboard.php" class="volver">Volver al Dashboard</a>
    <?php endif; ?>
</div>

</body>
</html>

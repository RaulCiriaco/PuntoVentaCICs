<?php
session_start();
include "../config/conexion.php"; // Conexión a la base de datos

// Validar que la sesión de usuario esté definida y sea un array
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];  // Ahora es un array
$rol = $usuario['rol'];

// Obtener categorías disponibles
$sql_categorias = "SELECT DISTINCT Categoria FROM Productos";
$result_categorias = $conn->query($sql_categorias);

// Inicializar carrito si no está definido
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Agregar o actualizar producto en el carrito sin recargar
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_producto'], $_POST['cantidad'], $_POST['stock'])) {
    $id = intval($_POST['id_producto']);
    $cantidad = intval($_POST['cantidad']);
    $stock = intval($_POST['stock']);

    if ($cantidad > 0) {
        if ($cantidad <= $stock) {
            $sql = "SELECT * FROM Productos WHERE IdProducto = ? LIMIT 1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $producto = $result->fetch_assoc();

                $_SESSION['carrito'][$id] = [
                    'id' => $id,
                    'nombre' => $producto['Nombre'],
                    'precio' => $producto['Precio'],
                    'imagen' => $producto['Imagen'],
                    'cantidad' => $cantidad,
                    'stock' => $producto['Stock'] // Validar siempre contra la BD
                ];
            }
        } else {
            echo "<script>alert('No puedes agregar más productos de los que hay en stock. Máximo disponible: $stock');</script>";
        }
    } else {
        unset($_SESSION['carrito'][$id]); // Si la cantidad es 0, eliminar del carrito
    }

    header("Location: dashboard.php");
    exit();
}

// Eliminar producto del carrito
if (isset($_GET['eliminar'])) {
    $id_eliminar = intval($_GET['eliminar']);
    unset($_SESSION['carrito'][$id_eliminar]);
    header("Location: dashboard.php");
    exit();
}

// Vaciar carrito
if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
  @keyframes fondoAnimado {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

:root {
    --primary: #a03cc2;
    --primary-light: #d287e4;
    --bg: #f8f5fa;
    --text: #000;
    --shadow: rgba(160, 60, 194, 0.15);
    --radius: 20px;
}

body {
    font-family: 'Segoe UI', 'Helvetica Neue', sans-serif;
    background: var(--bg);
    margin: 0;
    padding: 60px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: var(--text);
    animation: fondoAnimado 20s ease infinite;
    background: linear-gradient(120deg, #f9f6fd, #ffffff);
    background-size: 200% 200%;
}

.container {
    display: flex;
    justify-content: space-between;
    padding: 40px;
    background: #ffffff;
    border-radius: var(--radius);
    box-shadow: 0 20px 60px var(--shadow);
    width: 100%;
    max-width: 1300px;
    gap: 40px;
    backdrop-filter: blur(4px);
}

.productos {
    width: 70%;
}

.carrito-container {
    width: 30%;
    background: #faf9fb;
    padding: 30px;
    border-radius: var(--radius);
    box-shadow: 0 15px 40px var(--shadow);
    color: var(--text);
}

.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 20px;
}

.search-box,
.filter-select {
    padding: 16px 20px;
    border: 1.5px solid #e0d5e8;
    border-radius: var(--radius);
    width: 48%;
    font-size: 16px;
    transition: border 0.3s ease, box-shadow 0.3s ease;
    background: #ffffff;
    box-shadow: inset 0 2px 4px rgba(160, 60, 194, 0.05);
    color: var(--text);
}

.search-box:focus,
.filter-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(160, 60, 194, 0.15);
    outline: none;
}

.producto-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-start;
    gap: 30px;
}

.producto {
    background: #fff;
    padding: 26px;
    border-radius: calc(var(--radius) - 4px);
    box-shadow: 0 10px 30px var(--shadow);
    width: 230px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border 0.3s ease;
    border: 2px solid transparent;
    color: var(--text);
}

.producto:hover {
    transform: translateY(-10px);
    border: 2px solid var(--primary);
    box-shadow: 0 20px 45px rgba(160, 60, 194, 0.25);
}

.producto img {
    width: 130px;
    height: 130px;
    object-fit: cover;
    border-radius: 14px;
    border: 2px solid var(--primary);
    margin-bottom: 16px;
}

h1, h2, h3 {
    color: var(--text);
    margin: 0 0 20px 0;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.btn {
    background: linear-gradient(to right, var(--primary), var(--primary-light));
    color: white;
    padding: 12px 24px;
    border: none;
    cursor: pointer;
    border-radius: var(--radius);
    font-size: 15px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(160, 60, 194, 0.25);
}

.btn:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.06);
    box-shadow: 0 6px 16px rgba(160, 60, 194, 0.3);
}

.btn-cancelar {
    background: linear-gradient(to right, #e53970, #f48fb1);
    box-shadow: 0 4px 10px rgba(229, 57, 112, 0.25);
    color: white;
}

.btn-cancelar:hover {
    background: linear-gradient(to right, #ad1457, #ec407a);
    transform: scale(1.06);
}

.btn-salir {
    margin-top: 24px;
    color: var(--primary);
    text-decoration: underline;
    cursor: pointer;
    font-weight: bold;
    display: inline-block;
    font-size: 15px;
    transition: color 0.3s ease;
}

.btn-salir:hover {
    color: #8e32b9;
}

.carrito-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
    border-bottom: 1px solid #e1d1eb;
    font-size: 15px;
    color: var(--text);
}

.carrito-item input {
    width: 50px;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 10px;
    padding: 6px;
    font-size: 15px;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
    transition: all 0.2s;
    color: var(--text);
}

.carrito-item input:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(160, 60, 194, 0.15);
}



</style>

</head>
<body>
    <div class="container">
        <div class="productos">
            <div class="top-bar">
                <h2>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?>!</h2>
                <div>
                    <input type="text" id="search" class="search-box" placeholder="Buscar productos..." onkeyup="buscarProductos()">
                    <select id="categoria" class="filter-select" onchange="buscarProductos()">
                        <option value="">Todas las categorías</option>
                        <?php
                        while ($categoria = $result_categorias->fetch_assoc()) {
                            echo "<option value='" . htmlspecialchars($categoria['Categoria']) . "'>" . htmlspecialchars($categoria['Categoria']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <h2>Lista de productos disponibles</h2>
            <div class="producto-container" id="productos">
                <?php
                $sql = "SELECT * FROM Productos";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='producto' data-nombre='" . strtolower($row['Nombre']) . "' data-categoria='" . strtolower($row['Categoria']) . "'>";
                        echo "<img src='../assets/imagenes_productos/" . htmlspecialchars($row['Imagen']) . "' alt='" . htmlspecialchars($row['Nombre']) . "'>";
                        echo "<h4>" . htmlspecialchars($row['Nombre']) . "</h4>";
                        echo "<p>Precio: $" . htmlspecialchars($row['Precio']) . "</p>";
                        echo "<p>Stock disponible: " . htmlspecialchars($row['Stock']) . "</p>";
                        echo "<form action='dashboard.php' method='POST'>";
                        echo "<input type='hidden' name='id_producto' value='" . $row['IdProducto'] . "'>";
                        echo "<input type='hidden' name='stock' value='" . $row['Stock'] . "'>";
                        echo "<input type='number' name='cantidad' min='1' max='" . $row['Stock'] . "' value='1'>";
                        echo "<button type='submit' class='btn'>Agregar al carrito</button>";
                        echo "</form>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No hay productos disponibles.</p>";
                }
                ?>
            </div>
        </div>

        <div class="carrito-container">
            <h3>🛒 Mi Carrito (<?php echo array_sum(array_column($_SESSION['carrito'], 'cantidad')); ?> productos)</h3>
            <?php
            foreach ($_SESSION['carrito'] as $item) {
                echo "<div class='carrito-item'>";
                echo "<p><strong>" . htmlspecialchars($item['nombre']) . "</strong> - $" . $item['precio'] . " (x" . $item['cantidad'] . ")</p>";
                echo "<a href='dashboard.php?eliminar=" . $item['id'] . "' class='btn'>❌ Eliminar</a>";
                echo "</div>";
            }
            ?>
            <a href="ticket.php" class="btn">Finalizar compra</a>
            <a href="dashboard.php?vaciar=true" class="btn">Vaciar Carrito</a>
            <a href="logout.php" style="color:rgb(180, 4, 211); display: block; text-align: center; margin-top: 15px;">Cerrar Sesión</a>
        </div>
    </div>
</body>
<script>
    function buscarProductos() {
        let inputNombre = document.getElementById('search').value.toLowerCase();
        let inputCategoria = document.getElementById('categoria').value;
        let productos = document.querySelectorAll('.producto');

        productos.forEach(producto => {
            let nombre = producto.querySelector('h4').innerText.toLowerCase();
            let categoria = producto.dataset.categoria;

            if ((nombre.includes(inputNombre) || inputNombre === '') &&
                (categoria === inputCategoria || inputCategoria === '')) {
                producto.style.display = "block";
            } else {
                producto.style.display = "none";
            }
        });
    }
</script>
</html>

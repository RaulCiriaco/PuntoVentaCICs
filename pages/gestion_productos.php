<?php
session_start();
include "../config/conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

// Eliminar producto
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Productos WHERE IdProducto = $id") ?
        print "<script>alert('Producto eliminado correctamente.'); window.location.href='gestion_productos.php';</script>" :
        print "<script>alert('Error al eliminar el producto.'); window.location.href='gestion_productos.php';</script>";
}

// Editar producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_id'])) {
    $id = $_POST['edit_id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria'];

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $imagen_nombre = time() . "_" . preg_replace('/\s+/', '_', $_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../assets/imagenes_productos/" . $imagen_nombre);
        $conn->query("UPDATE Productos SET Imagen='$imagen_nombre' WHERE IdProducto = $id");
    }

    $sql = "UPDATE Productos SET Nombre='$nombre', Descripcion='$descripcion', Precio='$precio', Stock='$stock', Categoria='$categoria' WHERE IdProducto = $id";
    $conn->query($sql) ?
        print "<script>alert('Producto actualizado correctamente.'); window.location.href='gestion_productos.php';</script>" :
        print "<script>alert('Error al actualizar el producto.'); window.location.href='gestion_productos.php';</script>";
}

// Agregar producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['edit_id'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria'];

    $imagen_nombre = "default.png";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $imagen_nombre = time() . "_" . preg_replace('/\s+/', '_', $_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../assets/imagenes_productos/" . $imagen_nombre);
    }

    $sql = "INSERT INTO Productos (Nombre, Descripcion, Precio, Stock, Categoria, Imagen) VALUES ('$nombre', '$descripcion', '$precio', '$stock', '$categoria', '$imagen_nombre')";
    $conn->query($sql) ?
        print "<script>alert('Producto agregado exitosamente.'); window.location.href='gestion_productos.php';</script>" :
        print "<script>alert('Error al guardar el producto. Verifica los campos.'); window.location.href='gestion_productos.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="styles.css">
    <style>
/* ===== RESET GENERAL ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f2f8;
    color: #1e1e1e;
    min-height: 100vh;
    padding: 40px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

/* ===== CONTENEDOR PRINCIPAL ===== */
.main-container {
    width: 100%;
    max-width: 1300px;
    display: flex;
    flex-direction: column;
    gap: 40px;
}

/* ===== BÚSQUEDA Y FILTROS ===== */
.search-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.search-container input,
.search-container select {
    padding: 14px 20px;
    border: 1px solid #ccc;
    border-radius: 12px;
    font-size: 16px;
    background-color: #fff;
    color: #333;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    transition: border-color 0.2s ease;
}

.search-container input:focus,
.search-container select:focus {
    border-color: #a03cc2;
    outline: none;
}

/* ===== DISTRIBUCIÓN DE CONTENIDO ===== */
.contenido-principal {
    display: flex;
    flex-direction: column;
    gap: 40px;
    flex-wrap: wrap;
}

@media (min-width: 768px) {
    .contenido-principal {
        flex-direction: row;
    }
}

.formulario-lateral {
    flex: 1;
    max-width: 400px;
    width: 100%;
}

.productos-seccion {
    flex: 5;
    width: 100%;
}

/* ===== ESTILO DE CONTENEDORES ===== */
.container {
    background-color: #ffffff;
    border-radius: 18px;
    border: 1px solid #dedede;
    box-shadow: 0 6px 24px rgba(0, 0, 0, 0.06);
    padding: 32px 28px;
    transition: box-shadow 0.3s ease;
}

.container:hover {
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
}

.container h3 {
    font-size: 26px;
    font-weight: 700; /* Aumentamos el grosor de la letra */
    color: #333;
    margin-bottom: 24px;
}

/* ===== FORMULARIO DE AGREGAR ===== */
.container.agregar form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.container.agregar input,
.container.agregar textarea,
.container.agregar select {
    padding: 14px 16px;
    border: 1px solid #ccc;
    border-radius: 12px;
    font-size: 15px;
    background-color: #fdfdfd;
    color: #333;
    transition: border-color 0.2s ease;
}

.container.agregar input:focus,
.container.agregar textarea:focus,
.container.agregar select:focus {
    border-color: #a03cc2;
    outline: none;
}

/* ===== TARJETAS DE PRODUCTOS ===== */
.productos-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 28px;
}

.producto {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
    padding: 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.producto:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
}

.producto img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 14px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
}

/* ===== BOTONES ===== */
.botones-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 16px;
}

.btn,
.btn-cancelar,
.btn-regresar {
    background: linear-gradient(to right, #9933cc, #cc66dd);
    color: #fff;
    padding: 14px 24px;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-transform: uppercase;
}

.btn:hover,
.btn-cancelar:hover,
.btn-regresar:hover {
    transform: scale(1.05);
    background: linear-gradient(to right, #872eb8, #be4fd1);
}

/* ===== MODAL ===== */
.modal {
    display: none;
    position: fixed;
    top: 0; 
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 20px;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.25);
    padding: 40px;
    width: 90%;
    max-width: 650px;
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
}

.modal-content h3 {
    grid-column: 1 / -1;
    text-align: center;
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 16px;
}

.modal-content input,
.modal-content textarea,
.modal-content select {
    padding: 14px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 12px;
    background-color: #f9f9f9;
    transition: border-color 0.2s ease;
}

.modal-content input:focus,
.modal-content textarea:focus,
.modal-content select:focus {
    border-color: #a03cc2;
    outline: none;
}


</style>

</head>
<body>
<div class="main-container">
    <!-- Área de búsqueda arriba -->
    <div class="search-container">
    <div class="btn-regresar-container">
        <button class="btn-regresar" onclick="window.location.href='dashboard_admin.php';">
            🏠 Regresar al Inicio
        </button>
    </div>
        <input type="text" id="search" placeholder="Buscar producto..." onkeyup="buscarProductos()">
        <select id="categoria" onchange="buscarProductos()">
            <option value="">Todas las categorías</option>
            <?php
            $result = $conn->query("SELECT DISTINCT Categoria FROM Productos");
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($row['Categoria']) . "'>" . htmlspecialchars($row['Categoria']) . "</option>";
            }
            ?>
        </select>
    </div>
    

    <div class="contenido-principal">
        <!-- Formulario agregar -->
        <div class="container agregar formulario-lateral">
            <h3>Agregar Producto</h3>
            <form action="gestion_productos.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="nombre" placeholder="Nombre" required>
                <textarea name="descripcion" placeholder="Descripción" required></textarea>
                <input type="number" name="precio" step="0.01" placeholder="Precio" required>
                <input type="number" name="stock" placeholder="Stock" required>
                <input type="text" name="categoria" placeholder="Categoría" required>
                <input type="file" name="imagen" accept="image/*">
                <button type="submit" class="btn">Agregar Producto</button>
            </form>
        </div>

        <!-- Lista de productos -->
        <div class="container productos-seccion">
            <h3>Lista de Productos</h3>
            <div class="productos-container">
                <?php
                $result = $conn->query("SELECT * FROM Productos");
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='producto' data-categoria='" . htmlspecialchars($row['Categoria']) . "'>";
                    echo "<img src='../assets/imagenes_productos/" . htmlspecialchars($row['Imagen']) . "'>";
                    echo "<h4>" . htmlspecialchars($row['Nombre']) . "</h4>";
                    echo "<p>Stock: " . htmlspecialchars($row['Stock']) . "</p>";
                    echo "<p>Precio: $" . htmlspecialchars($row['Precio']) . "</p>";
                    echo "<button class='btn' onclick='editarProducto(\"{$row['IdProducto']}\", \"{$row['Nombre']}\", \"{$row['Descripcion']}\", \"{$row['Precio']}\", \"{$row['Stock']}\", \"{$row['Categoria']}\")'>Editar</button>";
                    echo "<a href='gestion_productos.php?delete=" . htmlspecialchars($row['IdProducto']) . "' class='btn btn-cancelar'>Eliminar</a>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
    

    <!-- Modal para editar producto -->
    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <h3>Editar Producto</h3>
            <form action="gestion_productos.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" id="edit_id">
                <input type="text" name="nombre" id="edit_nombre" placeholder="Nombre" required>
                <textarea name="descripcion" id="edit_descripcion" placeholder="Descripción" required></textarea>
                <input type="number" name="precio" id="edit_precio" step="0.01" placeholder="Precio" required>
                <input type="number" name="stock" id="edit_stock" placeholder="Stock" required>
                <input type="text" name="categoria" id="edit_categoria" placeholder="Categoría" required>
                <input type="file" name="imagen" accept="image/*">
                <button type="submit" class="btn">Guardar cambios</button>
                <button type="button" class="btn btn-cancelar" onclick="cerrarModal()">Cancelar</button>
            </form>
        </div>
    </div>
</div>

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

function editarProducto(id, nombre, descripcion, precio, stock, categoria) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nombre').value = nombre;
    document.getElementById('edit_descripcion').value = descripcion;
    document.getElementById('edit_precio').value = precio;
    document.getElementById('edit_stock').value = stock;
    document.getElementById('edit_categoria').value = categoria;
    document.getElementById('modalEditar').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('modalEditar').style.display = 'none';
}
</script>
</body>
</html>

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
   body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #4a148c; /* fondo principal */
    margin: 0;
    padding: 30px;
    display: flex;
    justify-content: center;
    align-items: start;
    min-height: 100vh;
    color: #212121;
}

.main-container {
    width: 100%;
    max-width: 1300px;
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.search-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.search-container input,
.search-container select {
    padding: 12px 18px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    background-color: #fff;
    color: #333;
}

.search-container input::placeholder {
    color: #999;
}

.contenido-principal {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.formulario-lateral {
    flex: 1;
    max-width: 350px;
}

.productos-seccion {
    flex: 5;
    max-width: 1000px;
}

.container {
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    padding: 24px;
    border: 1px solid #e0e0e0;
    color: #212121;
}

.container h3 {
    font-size: 22px;
    margin-bottom: 16px;
    color: #4a148c;
}

.container.agregar form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.container.agregar input,
.container.agregar textarea,
.container.agregar select {
    padding: 14px 16px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 15px;
    background: #f9f9f9;
    color: #333;
}

.productos-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 24px;
}

.producto {
    background-color: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: all 0.2s ease-in-out;
    display: flex;
    flex-direction: column;
    align-items: center;
    border: 1px solid #ddd;
    color: #212121;
}

.producto:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
}

.producto img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
}

.botones-container {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 10px;
}

.btn {
    background-color: #7b1fa2;
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.btn:hover {
    background-color: #6a1b9a;
    transform: scale(1.04);
}

.btn-cancelar {
    background-color: #d81b60;
}

.btn-cancelar:hover {
    background-color: #ad1457;
}

.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 16px;
    width: 90%;
    max-width: 600px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    display: grid;
    gap: 16px;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    border: 1px solid #ccc;
    color: #212121;
}

.modal-content h3 {
    grid-column: 1 / -1;
    text-align: center;
    font-size: 20px;
    margin-bottom: 8px;
    color: #4a148c;
}

.modal-content input,
.modal-content textarea,
.modal-content select {
    padding: 12px;
    font-size: 15px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background-color: #f9f9f9;
    color: #212121;
}

.btn-regresar {
    background-color: #7b1fa2;
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.btn-regresar:hover {
    background-color: #6a1b9a;
    transform: scale(1.05);
}

.btn-regresar svg {
    width: 20px;
    height: 20px;
    fill: white;
}

</style>

</head>
<body>
<div class="main-container">
    <!-- Área de búsqueda arriba -->
    <div class="search-container">
    <div class="btn-regresar-container">
        <button class="btn-regresar" onclick="window.history.back();">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2L10.59 3.41 16.17 9H4v2h12.17l-5.58 5.59L12 22l9-9-9-9z"/></svg>
            Regresar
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
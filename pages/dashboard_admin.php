<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <style>
 * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    background-color: #f5f3f9;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    color: #2d2d2d;
}

.container {
    background-color: #ffffff;
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(160, 60, 194, 0.12);
    width: 90%;
    max-width: 1150px;
    padding: 60px 40px;
    text-align: center;
}

h1 {
    font-size: 40px;
    color: #1f1f1f;
    margin-bottom: 12px;
    font-weight: 700;
}

h3 {
    font-size: 22px;
    margin-bottom: 40px;
    color: #555;
    font-weight: 500;
}

.categorias {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 32px;
}

.categoria {
    width: 240px;
    border: 1.5px solid #c288d8;
    border-radius: 18px;
    padding: 26px 20px;
    text-align: center;
    background-color: #fafafa;
    transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
    cursor: pointer;
    color: #2a2a2a;
    box-shadow: 0 4px 10px rgba(160, 60, 194, 0.06);
}

.categoria:hover {
    background-color: #f0e4f7;
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(160, 60, 194, 0.2);
}

.categoria img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 14px;
    margin-bottom: 18px;
    border: 2px solid #a03cc2;
}

.categoria h4 {
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

.cerrar-sesion {
    margin-top: 60px;
    padding: 14px 32px;
    border: none;
    border-radius: 12px;
    font-size: 17px;
    font-weight: bold;
    color: #ffffff;
    background: linear-gradient(to right, #a03cc2, #d063d9);
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.cerrar-sesion:hover {
    background: linear-gradient(to right, #9228b0, #bf4fc9);
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .categoria {
        width: 100%;
    }

    h1 {
        font-size: 30px;
    }

    h3 {
        font-size: 18px;
    }
}



    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></h1>
        <h3>Panel de administración</h3>

        <div class="categorias">
            <div class="categoria" onclick="window.location.href='gestion_productos.php'">
                <img src="../assets/dashboard_admin/gestion_prod.jpeg" alt="Gestión de Productos">
                <h4>Gestión de Productos</h4>
            </div>
            <div class="categoria" onclick="window.location.href='reportes.php'">
                <img src="../assets/dashboard_admin/reports.png" alt="Reportes">
                <h4>Reportes</h4>
            </div>
            <div class="categoria" onclick="window.location.href='ventas.php'">
                <img src="../assets/dashboard_admin/ventaas.png" alt="Ventas">
                <h4>Ventas</h4>
            </div>
            <div class="categoria" onclick="window.location.href='roles.php'">
                <img src="../assets/dashboard_admin/users.png" alt="Usuarios">
                <h4>Usuarios</h4>
            </div>
        </div>

        <form action="logout.php" method="post">
            <button type="submit" class="cerrar-sesion">Cerrar sesión</button>
        </form>
    </div>
</body>
</html>

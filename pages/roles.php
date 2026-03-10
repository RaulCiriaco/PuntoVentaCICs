<?php
session_start();
include "../config/conexion.php";

// Control de sesión: solo Admin puede acceder
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$mensaje = "";

// Procesar el cambio de rol
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_usuario'], $_POST['nuevo_rol'])) {
    $id_usuario = intval($_POST['id_usuario']);
    $nuevo_rol = $_POST['nuevo_rol'] === 'Admin' ? 'Admin' : 'Empleado'; // Solo estos dos roles permitidos

    $stmt = $conn->prepare("UPDATE Usuarios SET Rol = ? WHERE ID_Usuario = ?");
    if (!$stmt) {
        die("Error en la preparación de la consulta: " . $conn->error);
    }
    $stmt->bind_param("si", $nuevo_rol, $id_usuario);
    if ($stmt->execute()) {
        $mensaje = "Rol actualizado correctamente.";
    } else {
        $mensaje = "Error al actualizar el rol: " . $stmt->error;
    }
    $stmt->close();
}

// Obtener la lista de usuarios
$result = $conn->query("SELECT ID_Usuario, Nombre, Apellidos, Correo_Electronico, Rol FROM Usuarios ORDER BY Nombre ASC");
if (!$result) {
    die("Error en la consulta SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Roles de Usuarios</title>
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
    width: 90%;
    max-width: 1100px;
    background: #fff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(160, 60, 194, 0.15);
    text-align: center;
}

h2 {
    color: #000;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 24px;
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(160, 60, 194, 0.1);
    margin-top: 20px;
    border: 2px solid #a03cc2;
}

th, td {
    padding: 16px 14px;
    font-size: 17px;
    text-align: center;
    border: 1px solid #a03cc2;
    color: #000;
}

th {
    background: linear-gradient(to right, #a03cc2, #d063d9);
    color: #fff;
    font-weight: 600;
    letter-spacing: 0.5px;
}

tr:nth-child(even) {
    background-color: #f8f2fb;
}

tr:hover {
    background-color: #f1e7f6;
    transition: background 0.3s;
}

select {
    padding: 8px 12px;
    border-radius: 8px;
    border: 2px solid #a03cc2;
    font-size: 16px;
    background: #fff;
    color: #000;
    transition: border 0.3s;
}

select:focus {
    border-color: #8e32b9;
    outline: none;
}

button {
    background: linear-gradient(to right, #a03cc2, #d063d9);
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-size: 16px;
    transition: background 0.3s, transform 0.2s;
}

button:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.05);
}

.mensaje {
    margin: 20px 0;
    padding: 14px;
    background-color: #f1e7f6;
    border-left: 5px solid #a03cc2;
    border-radius: 8px;
    font-weight: 600;
    color: #000;
    text-align: left;
}

.boton-regresar {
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

.boton-regresar:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.05);
}



    </style>
</head>
<body>

<div class="container">
    <h2>Roles de Usuarios</h2>

    <?php if ($mensaje): ?>
        <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID Usuario</th>
                <th>Nombre Completo</th>
                <th>Correo Electrónico</th>
                <th>Rol Actual</th>
                <th>Asignar Nuevo Rol</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($usuario = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $usuario['ID_Usuario'] ?></td>
                <td><?= htmlspecialchars($usuario['Nombre'] . ' ' . $usuario['Apellidos']) ?></td>
                <td><?= htmlspecialchars($usuario['Correo_Electronico']) ?></td>
                <td><?= htmlspecialchars($usuario['Rol']) ?></td>
                <td>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="id_usuario" value="<?= $usuario['ID_Usuario'] ?>" />
                        <select name="nuevo_rol" required>
                            <option value="Admin" <?= $usuario['Rol'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="Empleado" <?= $usuario['Rol'] === 'Empleado' ? 'selected' : '' ?>>Empleado</option>
                        </select>
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="dashboard_admin.php" class="boton-regresar">🏠 Regresar al Inicio</a>
</div>

</body>
</html>

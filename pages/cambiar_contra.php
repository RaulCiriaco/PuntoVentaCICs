<?php
session_start();
include "../config/conexion.php";

// Verificamos que el usuario haya pasado la verificación previa
if (!isset($_SESSION['correo_recuperacion'])) {
    header("Location: recuperacion.php");
    exit();
}

$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nueva_contraseña = $_POST['nueva_contraseña'] ?? '';
    $confirmar_contraseña = $_POST['confirmar_contraseña'] ?? '';

    if (empty($nueva_contraseña) || empty($confirmar_contraseña)) {
        $error = "Por favor, completa ambos campos.";
    } elseif ($nueva_contraseña !== $confirmar_contraseña) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $correo = $_SESSION['correo_recuperacion'];
        $hash_password = password_hash($nueva_contraseña, PASSWORD_DEFAULT);

        $sql = "UPDATE Usuarios SET Contraseña = ? WHERE Correo_Electronico = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $hash_password, $correo);
            if ($stmt->execute()) {
                $exito = "Contraseña actualizada correctamente. Ya puedes <a href='login.php'>iniciar sesión</a>.";
                unset($_SESSION['correo_recuperacion']);
            } else {
                $error = "Error al actualizar la contraseña. Inténtalo más tarde.";
            }
            $stmt->close();
        } else {
            $error = "Error en la consulta a la base de datos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f3f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(106,27,154,0.3);
            width: 350px;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: linear-gradient(to right, #a03cc2, #d063d9);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #8e24aa;
        }
        .error {
            color: red;
            margin-top: 15px;
        }
        .success {
            color: green;
            margin-top: 15px;
        }
        a {
            color: #6a1b9a;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Cambiar Contraseña</h2>

    <?php if ($exito): ?>
        <p class="success"><?= $exito ?></p>
    <?php else: ?>
        <form method="POST">
            <input type="password" name="nueva_contraseña" placeholder="Nueva contraseña" required>
            <input type="password" name="confirmar_contraseña" placeholder="Confirmar contraseña" required>
            <button type="submit">Actualizar Contraseña</button>
        </form>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
</div>
</body>
</html>

<?php
include "../config/conexion.php";
session_start();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];

    $sql = "SELECT ID_Usuario, Nombre, Rol, Contraseña FROM Usuarios WHERE Correo_Electronico='$correo'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($contraseña, $row['Contraseña'])) {
            $_SESSION['usuario'] = [
                'id' => $row['ID_Usuario'],
                'nombre' => $row['Nombre'],
                'rol' => $row['Rol']
            ];

            if ($_SESSION['usuario']['rol'] === 'Admin') {
                echo "<script>alert('¡Inicio de sesión exitoso! Redirigiendo...'); window.location.href='dashboard_admin.php';</script>";
            } else {
                echo "<script>alert('¡Inicio de sesión exitoso! Redirigiendo...'); window.location.href='dashboard.php';</script>";
            }
            exit();
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de sesión</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            background-color: #f6f6f6;
        }

        .container {
            display: flex;
            width: 100%;
        }

        .left {
            width: 50%;
            background: url('../assets/img/fondo.jpeg') no-repeat center center;
            background-size: cover;
        }

        .right {
            width: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: white;
        }

        .right h1 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .right p {
            font-size: 16px;
            margin-bottom: 30px;
        }

        form {
            width: 80%;
            max-width: 400px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            text-align: left;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 2px solid #a03cc2;
            border-radius: 10px;
            margin-bottom: 20px;
            outline: none;
        }

        input::placeholder {
            color: #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #a03cc2, #d063d9);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: linear-gradient(to right, #8e32b9, #c154ce);
        }

        .forgot, .register {
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
        }

        .register a {
            font-weight: bold;
            text-decoration: none;
            color: black;
        }

        .register a:hover {
            color: #8e32b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left"></div>
        <div class="right">
            <h1>Inicio de sesión</h1>
            <p>Inicia sesión con tu cuenta de <strong>cliente</strong></p>
            <form action="login.php" method="POST">
                <label for="correo">Usuario</label>
                <input type="email" name="correo" id="correo" placeholder="Pablo Noguez" required>

                <label for="contraseña">Contraseña</label>
                <input type="password" name="contraseña" id="contraseña" placeholder="Introduce tu contraseña" required>

                <div class="forgot">
                    <a href="recuperacion.php">¿Haz olvidado tu contraseña?</a>
                </div>

                <button type="submit">Iniciar sesión</button>
            </form>

            <div class="register">
                <p>¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
            </div>
        </div>
    </div>
</body>
</html>

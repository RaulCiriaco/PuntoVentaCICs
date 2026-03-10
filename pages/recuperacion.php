<?php
session_start();
include "../config/conexion.php";

$mostrarFormularioRespuesta = false;
$error = "";
$correo = "";
$preguntaSecreta = "";

// Paso 1: El usuario ingresa el correo para mostrar la pregunta secreta
if (isset($_POST['enviarCorreo'])) {
    $correo = $conn->real_escape_string($_POST['correo']);

    if (empty($correo)) {
        $error = "Por favor, ingresa tu correo electrónico.";
    } else {
        // Buscar usuario por correo
        $sql = "SELECT PreguntaSecreta FROM Usuarios WHERE Correo_Electronico = '$correo'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $preguntaSecreta = $row['PreguntaSecreta'];
            $mostrarFormularioRespuesta = true;
        } else {
            $error = "No se encontró un usuario con ese correo.";
        }
    }
}

// Paso 2: El usuario responde la pregunta secreta para recuperar la contraseña
if (isset($_POST['verificarRespuesta'])) {
    $correo = $conn->real_escape_string($_POST['correo']);
    $respuesta = strtolower(trim($_POST['respuesta']));
    $respuestaHash = hash('sha256', $respuesta);

    // Validar respuesta secreta
    $sql = "SELECT * FROM Usuarios WHERE Correo_Electronico = '$correo' AND RespuestaSecreta = '$respuestaHash'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Respuesta correcta, mostrar formulario para cambiar contraseña
        $_SESSION['correo_recuperacion'] = $correo;
        header("Location: cambiar_contra.php");
        exit();
    } else {
        $error = "Respuesta secreta incorrecta.";
        // Obtener de nuevo la pregunta secreta para mostrar
        $sql = "SELECT PreguntaSecreta FROM Usuarios WHERE Correo_Electronico = '$correo'";
        $res = $conn->query($sql);
        if ($res && $res->num_rows > 0) {
            $preguntaSecreta = $res->fetch_assoc()['PreguntaSecreta'];
            $mostrarFormularioRespuesta = true;
        } else {
            $error = "No se encontró el usuario o la información está incompleta.";
            $mostrarFormularioRespuesta = false;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Cuenta</title>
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
    background-color: #f5f3f9;
}

.container {
    background-color: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    text-align: center;
    width: 400px;
    max-width: 90%;
    margin: auto;
}

h2 {
    color: black;
    margin-bottom: 20px;
}

label {
    font-weight: bold;
    text-align: left;
    display: block;
    margin-top: 10px;
    margin-bottom: 5px;
    color: black;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 2px solid #a03cc2;
    border-radius: 10px;
    outline: none;
    font-size: 16px;
    box-sizing: border-box;
    color: black;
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
    font-size: 16px;
    margin-top: 15px;
}

button:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
}

p, .error {
    color: black;
    margin-top: 15px;
}

.buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
}


    </style>
</head>
<body>
    <div class="container">
        <h2>Recuperar Cuenta</h2>

        <?php if (!$mostrarFormularioRespuesta): ?>
            <form method="POST" action="">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($correo) ?>" required>

                <div class="buttons">
                    <button type="button" onclick="window.location.href='login.php';">Volver al Inicio</button>
                    <button type="submit" name="enviarCorreo">Enviar</button>
                </div>
            </form>
        <?php else: ?>
            <form method="POST" action="">
                <p><strong>Pregunta secreta:</strong></p>
                <p><?= htmlspecialchars($preguntaSecreta) ?></p>
                <input type="hidden" name="correo" value="<?= htmlspecialchars($correo) ?>">
                <label for="respuesta">Respuesta:</label>
                <input type="text" id="respuesta" name="respuesta" placeholder="Tu respuesta" required>

                <div class="buttons">
                    <button type="submit" name="verificarRespuesta">Verificar</button>
                </div>
            </form>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>


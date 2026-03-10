<?php
include "../config/conexion.php"; // Conexión a la base de datos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellidos = $conn->real_escape_string($_POST['apellidos']);
    $correo = $conn->real_escape_string($_POST['correo']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);
    $rol = $conn->real_escape_string($_POST['rol']);
    $pregunta = $conn->real_escape_string($_POST['pregunta']);
    // Respuesta secreta en minúsculas, sin espacios al inicio o final, hasheada
    $respuesta = hash('sha256', strtolower(trim($_POST['respuesta'])));

    $sql = "INSERT INTO Usuarios 
        (Nombre, Apellidos, Correo_Electronico, Telefono, Contraseña, Rol, PreguntaSecreta, RespuestaSecreta) 
        VALUES 
        ('$nombre', '$apellidos', '$correo', '$telefono', '$contraseña', '$rol', '$pregunta', '$respuesta')";

    if ($conn->query($sql) === TRUE) {
        header("Location: login.php?registro_exitoso=true");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registro</title>
    <style>
   /* RESET Y BASE */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f0f8; /* Fondo pastel suave */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    padding: 20px;
    color: #333;
}

/* CONTENEDOR PRINCIPAL */
.container {
    background-color: #ffffffef;
    padding: 48px 40px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(160, 60, 194, 0.1);
    text-align: center;
    width: 100%;
    max-width: 400px;
    transition: all 0.3s ease-in-out;
}

/* TÍTULOS */
h2 {
    color: #a03cc2;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 24px;
}

/* ENTRADAS Y SELECT */
input,
select {
    width: 100%;
    padding: 12px 14px;
    margin-top: 10px;
    border: 2px solid #a03cc2;
    border-radius: 10px;
    font-size: 16px;
    background-color: #fdfcff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

input:focus,
select:focus {
    border-color: #8e32b9;
    box-shadow: 0 0 0 3px rgba(160, 60, 194, 0.1);
    outline: none;
}

/* ETIQUETAS */
label {
    font-weight: 600;
    text-align: left;
    display: block;
    margin-top: 16px;
    margin-bottom: 6px;
    color: #a03cc2;
    font-size: 15px;
}

/* BOTÓN */
button {
    background: linear-gradient(to right, #a03cc2, #d063d9);
    color: #fff;
    padding: 14px;
    border: none;
    font-weight: 600;
    border-radius: 10px;
    margin-top: 24px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
    transition: background 0.3s ease, transform 0.2s ease;
}

button:hover {
    background: linear-gradient(to right, #8e32b9, #c154ce);
    transform: scale(1.03);
}

/* TEXTO SECUNDARIO */
p {
    margin-top: 20px;
    font-size: 14px;
    color: #555;
}

/* ENLACES */
a {
    color: #a03cc2;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s ease;
}

a:hover {
    color: #d063d9;
}



    </style>
</head>
<body>
    <div class="container">
        <h2>Registro de Usuario</h2>
        <form action="registro.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required />
            <input type="text" name="apellidos" placeholder="Apellidos" required />
            <input type="email" name="correo" placeholder="Correo Electrónico" required />
            <input type="text" name="telefono" placeholder="Teléfono" required />
            <input type="password" name="contraseña" placeholder="Contraseña" required />
            <select name="rol" required>
                <option value="">-- Selecciona un rol --</option>
                <option value="Empleado">Empleado</option>
                <option value="Admin">Admin</option>
            </select>

            <label for="pregunta">Pregunta Secreta:</label>
            <input type="text" id="pregunta" name="pregunta" placeholder="Ej: Nombre de tu mascota" required />

            <label for="respuesta">Respuesta Secreta:</label>
            <input type="text" id="respuesta" name="respuesta" placeholder="Tu respuesta" required />

            <button style="background-color: #6200ea; color: white; padding: 12px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;" onclick="window.location.href='login.php';">
                Volver al Inicio
            </button>

            <button type="submit">Registrarse</button>
        </form>

        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</body>
</html>


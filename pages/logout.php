<?php
session_start();
session_destroy(); // Eliminar todas las sesiones activas

echo "<script>
        alert('Cerrando su sesión...');
        window.location.href='login.php';
      </script>";
exit();
?>

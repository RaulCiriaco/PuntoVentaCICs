
# 🖥️ Sistema de Punto de Venta - CIBER y Papelería CICS

## 📋 Descripción
Sistema de punto de venta diseñado específicamente para administrar un negocio de ciber café y papelería. Permite gestionar ventas, inventario, usuarios y reportes de manera eficiente.

## 🚀 Características Principales
- **Gestión de Ventas**: Procesamiento rápido de ventas con interfaz intuitiva
- **Control de Inventario**: Seguimiento en tiempo real de productos de papelería y tiempo de servicios de ciber
- **Módulo de Usuarios**: Diferentes niveles de acceso (Administrador, Empleado)
- **Reportes**: Generación de reportes de ventas diarias, semanales y mensuales
- **Gestión de Tiempos**: Control de tiempo para servicios de ciber

## 💻 Tecnologías Utilizadas
- **Backend**: PHP (Lenguaje principal)
- **Base de Datos**: MySQL (Gestión de datos)
- **Frontend**: HTML5, CSS3, JavaScript
- **Servidor Local**: XAMPP (Apache, MySQL)
- **Puerto MySQL**: 3309

## 🔧 Requisitos del Sistema
- XAMPP (o cualquier servidor con PHP 7.4+ y MySQL 5.7+)
- Navegador web moderno (Chrome, Firefox, Edge)
- Memoria RAM: 2GB mínimo
- Espacio en disco: 100MB

## ⚙️ Instalación

### 1. Instalar XAMPP
Descarga e instala XAMPP desde [https://www.apachefriends.org/](https://www.apachefriends.org/)

### 2. Configurar Puerto MySQL
Asegúrate que MySQL en XAMPP use el puerto 3309:
- Abre XAMPP Control Panel
- En MySQL, haz clic en "Config"
- Abre el archivo `my.ini`
- Busca la línea `port=3306` y cámbiala a `port=3309`
- Reinicia MySQL

### 3. Clonar el Proyecto
```bash
# Navega al directorio htdocs de XAMPP
cd C:\xampp\htdocs\

# Clona el repositorio
git clone https://github.com/RaulCiriaco/PuntoVentaCICs.git SISCics
# O copia manualmente los archivos a C:\xampp\htdocs\SISCics\
```

### 4. Configurar Base de Datos (OBLIGATORIO)
El proyecto incluye un archivo SQL con la estructura y datos iniciales. **Debes importarlo para que el sistema funcione correctamente.**

El archivo de base de datos se encuentra en la raíz del proyecto:
```
C:\xampp\htdocs\SISCics\punto_venta.sql
```

**Pasos para importar la base de datos:**

1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Haz clic en **"Nueva"** para crear una base de datos
3. Nómbrala: **`punto_venta`** (exactamente igual)
4. Selecciona `utf8mb4_general_ci` como cotejamiento
5. Haz clic en **"Crear"**
6. Selecciona la base de datos `punto_venta` creada
7. Ve a la pestaña **"Importar"**
8. Haz clic en **"Seleccionar archivo"** y busca `punto_venta.sql` en la raíz del proyecto
9. Haz clic en **"Continuar"** o **"Importar"**

**La base de datos incluye:**
- ✅ Estructura completa de tablas (`usuarios`, `productos`, `ventas`, `detalleventa`)
- ✅ Datos de prueba para comenzar
- ✅ Usuarios preconfigurados
- ✅ Productos de ejemplo
- ✅ Ventas de prueba

### 5. Configurar Conexión
Verifica el archivo `config/conexion.php`:
```php
<?php
$host = "localhost";
$username = "root";
$password = '';  // Vacío por defecto en XAMPP
$dbname = "punto_venta";
$port = 3309;

$conn = new mysqli($host, $username, $password, $dbname, $port);
?>
```

### 6. Iniciar el Sistema
1. Inicia Apache y MySQL en XAMPP
2. Accede vía navegador: `http://localhost/SISCics/`

## 👥 Usuarios Preconfigurados (después de importar la BD)

| Rol       | Correo Electrónico       | Contraseña (hasheada) |
|-----------|-------------------------|----------------------|
| Admin     | admin@ejemplo.com       | (ver nota)           |
| Admin     | adminP@gmail.com        | (ver nota)           |
| Empleado  | raul@ejemplo.com        | (ver nota)           |
| Empleado  | ciriacoral1567@gmail.com | (ver nota)          |

**Nota:** Las contraseñas están encriptadas con `password_hash()`. Puedes usar el sistema de recuperación o crear un nuevo usuario desde la base de datos.

## 🛠️ Instalación de Librerías Adicionales

### FPDF para generar facturas y reportes

El sistema utiliza la librería **FPDF** para generar documentos PDF (facturas, tickets, reportes). Para instalarla:

1. Descarga la última versión de FPDF desde su sitio web oficial:
   [http://www.fpdf.org/](http://www.fpdf.org/)
2. Descomprime el archivo ZIP descargado.
3. Copia la carpeta resultante (por ejemplo, `fpdf/`) y pégala dentro de la raíz de tu proyecto (`C:\xampp\htdocs\SISCics\`).
4. La estructura final debe contener la carpeta `SISCics/fpdf/` con el archivo `fpdf.php` en su interior.

¡Listo! El sistema podrá empezar a generar archivos PDF automáticamente.

## 📊 Estructura de la Base de Datos

### Principales Tablas
- **usuarios**: Almacena información de usuarios del sistema
- **productos**: Catálogo de productos de papelería
- **ventas**: Registro de ventas realizadas
- **detalleventa**: Detalle de cada venta (productos, cantidades, subtotales)

## 🔐 Seguridad
- Contraseñas encriptadas con `password_hash()`
- Sesiones PHP para control de acceso
- Validación de datos en servidor y cliente
- Protección contra SQL injection

## 🛠️ Solución de Problemas Comunes

### Puerto 3309 ocupado
1. Cambia el puerto en XAMPP
2. Actualiza el archivo `conexion.php`
3. Reinicia servicios

### Error "Base de datos no encontrada"
- Verifica que creaste la base de datos con el nombre exacto `punto_venta`
- Confirma que importaste el archivo `punto_venta.sql`
- Revisa que el puerto en `conexion.php` sea 3309

## 🤝 Contribuciones
Las contribuciones son bienvenidas. Por favor:
1. Fork el proyecto
2. Crea una rama para tu feature
3. Commit tus cambios
4. Push a la rama
5. Abre un Pull Request

## 📄 Licencia
Este proyecto está bajo la Licencia MIT

## ✨ Créditos
Desarrollado por Raúl Ciriaco Castillo
- 📧 Email: ciriacoral1567@gmail.com

---

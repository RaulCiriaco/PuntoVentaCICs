# 🖥️ Sistema de Punto de Venta - CIBER y Papelería CICS

## 📋 Descripción
Sistema de punto de venta diseñado específicamente para administrar un negocio de ciber café y papelería. Permite gestionar ventas, inventario, usuarios y reportes de manera eficiente.

## 🚀 Características Principales
- **Gestión de Ventas**: Procesamiento rápido de ventas con interfaz intuitiva
- **Control de Inventario**: Seguimiento en tiempo real de productos de papelería y tiempo de servicios de ciber
- **Módulo de Usuarios**: Diferentes niveles de acceso (Administrador, Cajero)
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
git clone [URL_DEL_REPOSITORIO] SISCics
# O copia manualmente los archivos a C:\xampp\htdocs\SISCics\
```

### 4. Configurar Base de Datos
1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Crea una nueva base de datos llamada `punto_venta`
3. Importa el archivo `config/database.sql`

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
3. Credenciales por defecto:
   - **Usuario**: admin
   - **Contraseña**: admin123

## 🛠️ Configuración Adicional

## 🛠️ Instalación de Librerías Adicionales

### FPDF para generar facturas y reportes

El sistema utiliza la librería **FPDF** para generar documentos PDF (facturas, tickets, reportes). Para instalarla:

1.  Descarga la última versión de FPDF desde su sitio web oficial:
    [http://www.fpdf.org/](http://www.fpdf.org/)
2.  Descomprime el archivo ZIP descargado.
3.  Copia la carpeta resultante (por ejemplo, `fpdf/`) y pégala dentro de la raíz de tu proyecto (`C:\xampp\htdocs\SISCics\`).
4.  La estructura final debe contener la carpeta `SISCics/fpdf/` con el archivo `fpdf.php` en su interior.

¡Listo! El sistema podrá empezar a generar archivos PDF automáticamente.

### Solución de Problemas Comunes

#### Error de conexión a MySQL
```bash
# Verifica que MySQL esté corriendo en el puerto correcto
netstat -ano | findstr :3309
```

#### Puerto 3309 ocupado
1. Cambia el puerto en XAMPP
2. Actualiza el archivo conexion.php
3. Reinicia servicios

## 📊 Estructura de la Base de Datos

### Principales Tablas
- **usuarios**: Almacena información de usuarios del sistema
- **productos**: Catálogo de productos de papelería
- **servicios**: Servicios de ciber (tiempo, impresiones)
- **ventas**: Registro de ventas realizadas
- **detalle_ventas**: Detalle de cada venta
- **inventario**: Control de stock

## 👥 Roles de Usuario
- **Administrador**: Acceso total al sistema
- **Cajero**: Solo puede realizar ventas
- **Supervisor**: Puede ver reportes y gestionar inventario

## 🔐 Seguridad
- Contraseñas encriptadas con password_hash()
- Sesiones PHP para control de acceso
- Validación de datos en servidor y cliente
- Protección contra SQL injection

## 📱 Capturas de Pantalla

*Pantalla Administrador*
![alt text](image.png)

![alt text](image-1.png)

![alt text](image-2.png)

![alt text](image-3.png)

*Pantalla Cliente*

![alt text](image-4.png)

![alt text](image-5.png)

*Pantalla Comprobante (PDF)*

![alt text](image-6.png)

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
- 📧 Email: [ciriacoral1567@gmail.com]


## 📞 Soporte
Para reportar problemas o sugerencias:
- Abre un issue en el repositorio
- Contacta al desarrollador

## 🚀 Próximas Actualizaciones
- [ ] Módulo de facturación electrónica
- [ ] Reportes gráficos con Chart.js
- [ ] Aplicación móvil complementaria
- [ ] Respaldo automático de base de datos
- [ ] Integración con impresoras térmicas

---
**Nota**: Este sistema está optimizado para resolución 1366x768 o superior. Se recomienda usar Chrome o Firefox para mejor experiencia.
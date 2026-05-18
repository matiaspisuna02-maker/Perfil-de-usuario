# Sistema de Perfil de Usuario

Sistema web desarrollado en PHP y MySQL que permite el registro, inicio de sesión (Login) y la administración del perfil de un usuario, incluyendo la modificación de sus datos básicos y el cambio de contraseña. Cuenta con un diseño moderno de modo oscuro con efecto *glassmorphism*.

## Características
- **Registro de usuarios:** Validación de campos y control de duplicados de correo o cédula.
- **Autenticación segura:** Encriptación de contraseñas utilizando BCRYPT (`password_hash`).
- **Manejo de sesiones:** Restricción de acceso a páginas protegidas si no se ha iniciado sesión.
- **Perfil de usuario:** Visualización y actualización de información personal.
- **Seguridad:** Cambio seguro de contraseña requiriendo la contraseña actual.
- **Diseño Moderno:** Interfaz estilizada con CSS.

## Requisitos
Para ejecutar este proyecto de forma local, necesitarás:
- **Servidor Web:** Apache incluido en el paquete XAMPP.
- **PHP:** Versión 7.4 o superior.
- **Base de Datos:** MySQL incluida en el paquete XAMPP.
- **Navegador Web:** Navegador moderno (Chrome, Firefox, Edge, Safari).

## Pasos para Instalar y Probar Localmente

Sigue estos pasos para desplegar el proyecto localmente (el ejemplo asume el uso de XAMPP):

1. **Ubicar el proyecto en el servidor local:**
   - Copia la carpeta completa del proyecto (`Sistema_perfil_de_usuario`) y pégala dentro del directorio público de tu servidor web.
   - En XAMPP, la ruta suele ser `C:\xampp\htdocs\` en Windows, o `/opt/lampp/htdocs/` en Linux.

2. **Crear la Base de Datos:**
   - Inicia los servicios de Apache y MySQL desde el panel de control de tu entorno local.
   - Abre phpMyAdmin en tu navegador (`http://localhost/phpmyadmin`) o usa tu cliente de base de datos preferido.
   - Crea una base de datos nueva con el nombre `sistema_web`.
   - Ejecuta el siguiente script SQL para crear la tabla de `usuarios` necesaria para el sistema:

   ```sql
   CREATE DATABASE IF NOT EXISTS sistema_web;
   USE sistema_web;

   CREATE TABLE `usuarios` (
     `id_usuario` INT AUTO_INCREMENT PRIMARY KEY,
     `cedula` VARCHAR(20) NOT NULL UNIQUE,
     `nombre` VARCHAR(100) NOT NULL,
     `correo` VARCHAR(100) NOT NULL UNIQUE,
     `password` VARCHAR(255) NOT NULL,
     `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
   ```

3. **Verificar la Conexión a la BD:**
   - Abre el archivo `conexion.php` y asegúrate de que las credenciales de la base de datos correspondan a tu configuración local. Por defecto, en entornos como XAMPP, los datos son:
     - Host: `localhost`
     - Base de datos: `sistema_web`
     - Usuario: `root`
     - Contraseña: `""` (vacío)

4. **Ejecutar el Sistema:**
   - Abre tu navegador web e ingresa a la siguiente URL: 
     `http://localhost/Sistema_perfil_de_usuario/`
   - El sistema te llevará a la pantalla de Inicio de Sesión (`index.php`).
   - Puedes ir a "Regístrate aquí" para crear tu primer usuario de prueba y luego acceder al panel de perfil.

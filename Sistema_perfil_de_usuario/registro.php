<?php
require 'conexion.php';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = trim($_POST['cedula']);
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    // Validaciones básicas de servidor
    if (!empty($cedula) && !empty($nombre) && filter_var($correo, FILTER_VALIDATE_EMAIL) && !empty($password)) {
        
        // Verificar duplicados (Cédula o Correo)
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? OR cedula = ?");
        $stmt->execute([$correo, $cedula]);
        
        if ($stmt->fetch()) {
            $mensaje = "La cédula o el correo ya se encuentran registrados.";
        } else {
            // Hashear contraseña de forma segura con BCRYPT
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            
            // Notar que id_usuario y fecha_registro no se envían, los genera MySQL
            $stmt = $pdo->prepare("INSERT INTO usuarios (cedula, nombre, correo, password) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$cedula, $nombre, $correo, $passwordHash])) {
                $mensaje = "<span style='color:green;'>Registro exitoso. <a href='index.php'>Inicia sesión aquí</a></span>";
            } else {
                $mensaje = "Error al registrar el usuario.";
            }
        }
    } else {
        $mensaje = "Por favor, llene todos los campos correctamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Formulario de Registro</h2>
    <?php if(!empty($mensaje)) echo "<p>$mensaje</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="cedula" placeholder="Cédula (ej. 17XXXXXX)" required><br><br>
        <input type="text" name="nombre" placeholder="Nombre Completo" required><br><br>
        <input type="email" name="correo" placeholder="Correo Electrónico" required><br><br>
        <input type="password" name="password" placeholder="Contraseña" required><br><br>
        <button type="submit">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
</body>
</html>
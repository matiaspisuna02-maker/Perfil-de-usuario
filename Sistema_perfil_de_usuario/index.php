<?php
session_start();
require 'conexion.php';
$error = '';

// Redirección automática si el usuario ya inició sesión
if (isset($_SESSION['usuario_id'])) {
    header("Location: perfil.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    if (filter_var($correo, FILTER_VALIDATE_EMAIL) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();

        // Verificar la contraseña usando password_verify
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Asignación de variables de sesión
            $_SESSION['usuario_id'] = $usuario['id_usuario']; 
            $_SESSION['usuario_cedula'] = $usuario['cedula'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_correo'] = $usuario['correo'];
            $_SESSION['usuario_fecha_registro'] = $usuario['fecha_registro']; 
            
            header("Location: perfil.php");
            exit;
        } else {
            $error = "Credenciales incorrectas o usuario no encontrado.";
        }
    } else {
        $error = "Por favor, ingrese un formato de correo y contraseña válidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login de Acceso</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="">
        <input type="email" name="correo" placeholder="Correo Electrónico" required><br><br>
        <input type="password" name="password" placeholder="Contraseña" required><br><br>
        <button type="submit">Ingresar</button>
    </form>
    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</body>
</html>
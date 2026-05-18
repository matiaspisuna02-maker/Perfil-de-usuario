<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$mensaje = '';
$id_usuario = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass_actual = $_POST['pass_actual'];
    $pass_nueva = $_POST['pass_nueva'];
    $pass_confirmar = $_POST['pass_confirmar'];

    if (!empty($pass_actual) && !empty($pass_nueva) && !empty($pass_confirmar)) {
        if ($pass_nueva !== $pass_confirmar) {
            $mensaje = "La nueva contraseña y su confirmación no coinciden.";
        } else {
            // Extraer el hash almacenado utilizando la llave primaria de la sesión
            $stmt = $pdo->prepare("SELECT password FROM usuarios WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            $usuario = $stmt->fetch();

            // Validar la contraseña actual digitada con el hash de la BD
            if ($usuario && password_verify($pass_actual, $usuario['password'])) {
                // Encriptar la nueva clave
                $nueva_hash = password_hash($pass_nueva, PASSWORD_BCRYPT);
                
                $stmt_update = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id_usuario = ?");
                if ($stmt_update->execute([$nueva_hash, $id_usuario])) {
                    $mensaje = "<span style='color:green;'>Contraseña modificada con éxito.</span>";
                }
            } else {
                $mensaje = "La contraseña actual introducida es incorrecta.";
            }
        }
    } else {
        $mensaje = "Por favor, complete todos los campos de contraseñas.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguridad - Cambiar Contraseña</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Cambiar Contraseña de Acceso</h2>
    <nav>
        <a href="perfil.php">Volver al Perfil</a> | 
        <a href="logout.php">Cerrar Sesión</a>
    </nav>
    <hr>
    <?php if(!empty($mensaje)) echo "<p style='color:red;'>$mensaje</p>"; ?>
    <form method="POST" action="">
        <input type="password" name="pass_actual" placeholder="Contraseña Actual" required><br><br>
        <input type="password" name="pass_nueva" placeholder="Nueva Contraseña" required><br><br>
        <input type="password" name="pass_confirmar" placeholder="Confirmar Nueva Contraseña" required><br><br>
        <button type="submit">Actualizar Contraseña</button>
    </form>
</body>
</html>
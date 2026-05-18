<?php
session_start();
require 'conexion.php';

// Filtro de seguridad: Si no hay ID de sesión, denegar acceso
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$mensaje = '';
$id_usuario = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevo_nombre = trim($_POST['nombre']);
    $nuevo_correo = trim($_POST['correo']);

    if (!empty($nuevo_nombre) && filter_var($nuevo_correo, FILTER_VALIDATE_EMAIL)) {
        // Validar que el nuevo correo no le pertenezca ya a OTRO usuario diferente
        $stmt_check = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? AND id_usuario != ?");
        $stmt_check->execute([$nuevo_correo, $id_usuario]);
        
        if ($stmt_check->fetch()) {
            $mensaje = "<span style='color:red;'>El correo ingresado ya está en uso por otra cuenta.</span>";
        } else {
            // Actualizar datos mediante consultas preparadas referenciadas por id_usuario
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id_usuario = ?");
            if ($stmt->execute([$nuevo_nombre, $nuevo_correo, $id_usuario])) {
                // Sincronizar de inmediato los cambios con la sesión activa
                $_SESSION['usuario_nombre'] = $nuevo_nombre;
                $_SESSION['usuario_correo'] = $nuevo_correo;
                $mensaje = "<span style='color:green;'>Datos actualizados correctamente.</span>";
            } else {
                $mensaje = "<span style='color:red;'>Error al intentar guardar los cambios.</span>";
            }
        }
    } else {
        $mensaje = "<span style='color:red;'>Los campos contienen formatos inválidos.</span>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil Privado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Bienvenido/a, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></h2>
    
    <p>
        <strong>ID de Usuario:</strong> <?php echo htmlspecialchars($_SESSION['usuario_id']); ?><br>
        <strong>Cédula de Identidad:</strong> <?php echo htmlspecialchars($_SESSION['usuario_cedula']); ?><br>
        <strong>Miembro desde:</strong> <?php echo htmlspecialchars($_SESSION['usuario_fecha_registro']); ?>
    </p>

    <nav>
        <b>Mi Perfil</b> | 
        <a href="cambiar_password.php">Cambiar Contraseña</a> | 
        <a href="logout.php">Cerrar Sesión</a>
    </nav>
    <hr>

    <h3>Actualizar Información Básica</h3>
    <?php if(!empty($mensaje)) echo "<p>$mensaje</p>"; ?>
    <form method="POST" action="">
        <label>Nombre Completo:</label><br>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>" required><br><br>
        
        <label>Correo Electrónico:</label><br>
        <input type="email" name="correo" value="<?php echo htmlspecialchars($_SESSION['usuario_correo']); ?>" required><br><br>
        
        <button type="submit">Guardar Cambios</button>
    </form>
</body>
</html>
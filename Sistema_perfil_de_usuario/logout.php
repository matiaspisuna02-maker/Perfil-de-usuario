<?php
session_start();

// Limpiar todas las variables globales de sesión
$_SESSION = array();

// Forzar la expiración de la cookie de sesión del navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir el identificador de sesión en el servidor
session_destroy();

// Redireccionar al login
header("Location: index.php");
exit;
?>
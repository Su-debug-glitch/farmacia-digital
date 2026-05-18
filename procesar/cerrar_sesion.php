<?php
/* ============================================================
 * Este script se encarga de cerrar la sesión del usuario.
 * Elimina todas las variables de sesión, destruye la sesión
 * y redirige al usuario a la página de inicio de sesión.
 * ============================================================
 */

session_start();

$_SESSION = [];
session_unset();
session_destroy();

header('Location: ../admin/admin_login.php');
exit;
?>
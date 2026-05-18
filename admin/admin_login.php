<?php
/* 
 * Página de acceso para administradores.
 * Permite a los administradores iniciar sesión para acceder al panel de administración.
 */

session_start();

if (isset($_SESSION['admin_id'])) {
    header('Location: admin_panel.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso admin</title>
    <link rel="stylesheet" href="../css/admin-login.css">
</head>
<body>
    <main class="login">
        <h1 class="login__title">Acceso admin</h1>
        <p class="login__text">Introduce tus credenciales para entrar al panel de administración.</p>

        <form action="../procesar/admin_login.php" method="POST" autocomplete="off">
            <div class="form__group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>

            <div class="form__group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn">Entrar</button>

            <?php if (isset($_GET['error'])): ?>
                <p class="error"><?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
        </form>
    </main>
</body>
</html>
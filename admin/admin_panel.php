<?php
/* 
 * Panel de administración para gestionar pedidos y otras funciones internas.
 * Solo accesible para administradores autenticados.
 */

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$adminUsuario = $_SESSION['admin_usuario'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración</title>
    <link rel="stylesheet" href="../css/admin-panel.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar__title">Panel de administración</div>

        <div class="topbar__right">
            <span class="topbar__user">
                Sesión iniciada como: <?php echo htmlspecialchars($adminUsuario, ENT_QUOTES, 'UTF-8'); ?>
            </span>
            <a class="topbar__logout" href="../procesar/cerrar_sesion.php">Cerrar sesión</a>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <h1>Gestión interna</h1>
            <p>Desde aquí podrás consultar y gestionar los pedidos de medicación y ampliar después el panel con nuevas funciones administrativas.</p>
        </section>

        <section class="grid">
            <article class="card">
                <h2>Pedidos de medicación</h2>
                <p>Consulta los pedidos recibidos, revisa su estado y accede al detalle de cada solicitud.</p>
                <a href="pedidos.php">Ver pedidos</a>
            </article>

            <article class="card">
                <h2>Citas</h2>
                <p>Espacio reservado para la futura gestión de citas solicitadas desde la parte pública.</p>
                <a href="citas.php">Ver citas</a>
            </article>

            <article class="card">
                <h2>Administradores</h2>
                <p>Sección preparada para ampliar en el futuro la gestión de accesos del área administrativa.</p>
                <a href="#">Próximamente</a>
            </article>
        </section>
    </main>
</body>
</html>
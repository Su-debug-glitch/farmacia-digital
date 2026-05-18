<?php
/* 
 * Página para consultar las solicitudes de cita registradas desde la parte pública.
 * Permite a los administradores revisar el detalle de cada solicitud y gestionar su estado.
 */

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

require_once '../conexion.php';

$sql = "
    SELECT
        id,
        nombre,
        telefono,
        motivo,
        fecha_hora,
        comentarios,
        estado,
        created_at
    FROM citas
    ORDER BY fecha_hora DESC, id DESC
";

$resultado = $conn->query($sql);

if (!$resultado) {
    die('Error al cargar las citas: ' . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas</title>
    <link rel="stylesheet" href="../css/citas.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar__title">Administración · Citas</div>
        <nav class="topbar__nav">
            <a href="admin_panel.php">Volver al panel</a>
            <a href="../procesar/cerrar_sesion.php">Cerrar sesión</a>
        </nav>
    </header>

    <main class="container">
        <section class="page-header">
            <h1>Solicitudes de cita</h1>
            <p>Aquí puedes consultar y gestionar las solicitudes de cita enviadas desde la parte pública de la aplicación.</p>
        </section>

        <?php if ($resultado->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Paciente</th>
                            <th>Teléfono</th>
                            <th>Motivo</th>
                            <th>Fecha y hora</th>
                            <th>Comentarios</th>
                            <th>Estado</th>
                            <th>Creada</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($cita = $resultado->fetch_assoc()): ?>
                            <?php
                                $estado = $cita['estado'];
                                $claseEstado = 'estado';

                                if ($estado === 'pendiente') $claseEstado .= ' estado--pendiente';
                                if ($estado === 'confirmada') $claseEstado .= ' estado--confirmada';
                                if ($estado === 'cancelada') $claseEstado .= ' estado--cancelada';
                            ?>
                            <tr>
                                <td><?php echo (int)$cita['id']; ?></td>
                                <td><?php echo htmlspecialchars($cita['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($cita['telefono'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($cita['motivo'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($cita['fecha_hora'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php echo ($cita['comentarios'] !== null && $cita['comentarios'] !== '')
                                        ? nl2br(htmlspecialchars($cita['comentarios'], ENT_QUOTES, 'UTF-8'))
                                        : '-'; ?>
                                </td>
                                <td>
                                    <span class="<?php echo $claseEstado; ?>">
                                        <?php echo htmlspecialchars($estado, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($cita['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="acciones">
                                    <a href="ver_cita.php?id=<?php echo (int)$cita['id']; ?>">Ver detalle</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty">
                No hay citas registradas todavía.
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
<?php
$conn->close();
?>
<?php
/* 
 * Página para consultar los pedidos de medicación registrados desde la parte pública.
 * Permite a los administradores revisar el detalle de cada pedido y gestionar su estado.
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
        tsi,
        nombre,
        telefono,
        comentarios,
        fecha_pedido,
        fecha_listo,
        estado
    FROM pedidos_recelect
    ORDER BY fecha_pedido DESC, id DESC
";

$resultado = $conn->query($sql);

if (!$resultado) {
    die('Error al cargar los pedidos: ' . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos de medicación</title>
    <link rel="stylesheet" href="../css/pedidos.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar__title">Administración · Pedidos</div>
        <nav class="topbar__nav">
            <a href="admin_panel.php">Volver al panel</a>
            <a href="../procesar/cerrar_sesion.php">Cerrar sesión</a>
        </nav>
    </header>

    <main class="container">
        <section class="page-header">
            <h1>Pedidos de medicación</h1>
            <p>Aquí puedes consultar los pedidos registrados desde la parte pública de la aplicación.</p>
        </section>

        <?php if ($resultado->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Paciente</th>
                            <th>TSI</th>
                            <th>Teléfono</th>
                            <th>Fecha pedido</th>
                            <th>Fecha listo</th>
                            <th>Estado</th>
                            <th>Comentarios</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($pedido = $resultado->fetch_assoc()): ?>
                            <?php
                                $estado = $pedido['estado'];
                                $claseEstado = 'estado';

                                if ($estado === 'recibido') $claseEstado .= ' estado--recibido';
                                if ($estado === 'preparando') $claseEstado .= ' estado--preparando';
                                if ($estado === 'listo') $claseEstado .= ' estado--listo';
                                if ($estado === 'entregado') $claseEstado .= ' estado--entregado';
                            ?>
                            <tr>
                                <td><?php echo (int)$pedido['id']; ?></td>
                                <td><?php echo htmlspecialchars($pedido['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($pedido['tsi'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($pedido['telefono'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($pedido['fecha_pedido'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php echo $pedido['fecha_listo'] ? htmlspecialchars($pedido['fecha_listo'], ENT_QUOTES, 'UTF-8') : '-'; ?>
                                </td>
                                <td>
                                    <span class="<?php echo $claseEstado; ?>">
                                        <?php echo htmlspecialchars($estado, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo $pedido['comentarios'] !== null && $pedido['comentarios'] !== '' 
                                        ? htmlspecialchars($pedido['comentarios'], ENT_QUOTES, 'UTF-8') 
                                        : '-'; ?>
                                </td>
                                <td class="acciones">
                                    <a href="ver_pedido.php?id=<?php echo (int)$pedido['id']; ?>">Ver detalle</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty">
                No hay pedidos registrados todavía.
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
<?php
$conn->close();
?>
<?php
/* 
 * Página para consultar el detalle de una cita específica.
 * Permite a los administradores revisar la información de la solicitud y actualizar su estado.
 */

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

require_once '../conexion.php';

$idPedido = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($idPedido <= 0) {
    die('Pedido no válido.');
}

/* CABECERA DEL PEDIDO */
$sqlPedido = "
    SELECT
        id,
        tsi,
        nombre,
        telefono,
        comentarios,
        fecha_pedido,
        fecha_listo,
        estado,
        paciente_id
    FROM pedidos_recelect
    WHERE id = ?
    LIMIT 1
";

$stmtPedido = $conn->prepare($sqlPedido);

if (!$stmtPedido) {
    die('Error al preparar la consulta del pedido: ' . $conn->error);
}

$stmtPedido->bind_param("i", $idPedido);
$stmtPedido->execute();
$resultadoPedido = $stmtPedido->get_result();

if (!$resultadoPedido || $resultadoPedido->num_rows === 0) {
    $stmtPedido->close();
    $conn->close();
    die('No se ha encontrado el pedido solicitado.');
}

$pedido = $resultadoPedido->fetch_assoc();
$stmtPedido->close();

/* DETALLE DEL PEDIDO */
$sqlDetalle = "
    SELECT
        id,
        medicamento_nombre,
        dosis,
        tratamiento_id
    FROM pedidos_detalle
    WHERE pedido_id = ?
    ORDER BY id ASC
";

$stmtDetalle = $conn->prepare($sqlDetalle);

if (!$stmtDetalle) {
    die('Error al preparar la consulta del detalle: ' . $conn->error);
}

$stmtDetalle->bind_param("i", $idPedido);
$stmtDetalle->execute();
$resultadoDetalle = $stmtDetalle->get_result();

// Carga las líneas de detalle del pedido en un array para mostrarlas en la página.
$detalles = [];
if ($resultadoDetalle) {
    while ($fila = $resultadoDetalle->fetch_assoc()) {
        $detalles[] = $fila;
    }
}

$stmtDetalle->close();

$mensaje = $_GET['mensaje'] ?? '';
$error = $_GET['error'] ?? '';

$estadosValidos = ['recibido', 'preparando', 'listo', 'entregado'];

// Función para asignar clases CSS según el estado del pedido.
function claseEstado($estado) {
    $base = 'estado';
    if ($estado === 'recibido') return $base . ' estado--recibido';
    if ($estado === 'preparando') return $base . ' estado--preparando';
    if ($estado === 'listo') return $base . ' estado--listo';
    if ($estado === 'entregado') return $base . ' estado--entregado';
    return $base;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del pedido</title>
    <link rel="stylesheet" href="../css/ver-pedido.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar__title">Administración · Detalle del pedido</div>
        <nav class="topbar__nav">
            <a href="pedidos.php">Volver a pedidos</a>
            <a href="admin_panel.php">Panel</a>
            <a href="../procesar/cerrar_sesion.php">Cerrar sesión</a>
        </nav>
    </header>

    <main class="container">
        <section class="page-header">
            <h1>Pedido #<?php echo (int)$pedido['id']; ?></h1>
            <p>Consulta la información del pedido, su detalle y actualiza el estado cuando sea necesario.</p>
        </section>

        <?php if ($mensaje !== ''): ?>
            <div class="notice notice--ok">
                <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="notice notice--error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <section class="grid">
            <div class="card">
                <h2>Información del pedido</h2>

                <div class="info-list">
                    <div class="info-item">
                        <strong>Paciente</strong>
                        <span><?php echo htmlspecialchars($pedido['nombre'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>TSI</strong>
                        <span><?php echo htmlspecialchars($pedido['tsi'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>Teléfono</strong>
                        <span><?php echo htmlspecialchars($pedido['telefono'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>Fecha del pedido</strong>
                        <span><?php echo htmlspecialchars($pedido['fecha_pedido'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>Fecha listo</strong>
                        <span>
                            <?php echo $pedido['fecha_listo'] ? htmlspecialchars($pedido['fecha_listo'], ENT_QUOTES, 'UTF-8') : '-'; ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <strong>Estado actual</strong>
                        <span class="<?php echo claseEstado($pedido['estado']); ?>">
                            <?php echo htmlspecialchars($pedido['estado'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <strong>Comentarios</strong>
                        <span>
                            <?php
                            echo ($pedido['comentarios'] !== null && $pedido['comentarios'] !== '')
                                ? nl2br(htmlspecialchars($pedido['comentarios'], ENT_QUOTES, 'UTF-8'))
                                : '-';
                            ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Actualizar estado</h2>

                <form action="../procesar/actualizar_estado_pedido.php" method="POST">
                    <input type="hidden" name="pedido_id" value="<?php echo (int)$pedido['id']; ?>">

                    <div class="form__group">
                        <label for="estado">Nuevo estado</label>
                        <select name="estado" id="estado" required>
                            <?php foreach ($estadosValidos as $estado): ?>
                                <option value="<?php echo htmlspecialchars($estado, ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php echo ($pedido['estado'] === $estado) ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($estado); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn--primary">Guardar cambios</button>
                </form>
            </div>
        </section>

        <section class="card" style="margin-top: 20px;">
            <h2>Detalle de la medicación</h2>

            <?php if (!empty($detalles)): ?>
                <div class="detalle-lista">
                    <?php foreach ($detalles as $detalle): ?>
                        <div class="detalle-item">
                            <h3><?php echo htmlspecialchars($detalle['medicamento_nombre'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><strong>Dosis:</strong> <?php echo htmlspecialchars($detalle['dosis'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <p><strong>ID tratamiento:</strong> <?php echo (int)$detalle['tratamiento_id']; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No hay líneas de detalle asociadas a este pedido.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
<?php
$conn->close();
?>
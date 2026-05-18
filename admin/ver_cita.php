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

$idCita = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($idCita <= 0) {
    die('Cita no válida.');
}
// Consulta la información de la cita solicitada para mostrarla en la página de detalle.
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
    WHERE id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die('Error al preparar la consulta: ' . $conn->error);
}

$stmt->bind_param("i", $idCita);
$stmt->execute();
$resultado = $stmt->get_result();

if (!$resultado || $resultado->num_rows === 0) {
    $stmt->close();
    $conn->close();
    die('No se ha encontrado la cita solicitada.');
}

$cita = $resultado->fetch_assoc();
$stmt->close();

$mensaje = $_GET['mensaje'] ?? '';
$error = $_GET['error'] ?? '';

$estadosValidos = ['pendiente', 'confirmada', 'cancelada'];

// Función para asignar clases CSS según el estado de la cita.
function claseEstadoCita($estado) {
    $base = 'estado';
    if ($estado === 'pendiente') return $base . ' estado--pendiente';
    if ($estado === 'confirmada') return $base . ' estado--confirmada';
    if ($estado === 'cancelada') return $base . ' estado--cancelada';
    return $base;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de la cita</title>
    <link rel="stylesheet" href="../css/ver-cita.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar__title">Administración · Detalle de la cita</div>
        <nav class="topbar__nav">
            <a href="citas.php">Volver a citas</a>
            <a href="admin_panel.php">Panel</a>
            <a href="../procesar/cerrar_sesion.php">Cerrar sesión</a>
        </nav>
    </header>

    <main class="container">
        <section class="page-header">
            <h1>Cita #<?php echo (int)$cita['id']; ?></h1>
            <p>Consulta la información de la solicitud y actualiza su estado cuando sea necesario.</p>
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
                <h2>Información de la cita</h2>

                <div class="info-list">
                    <div class="info-item">
                        <strong>Nombre</strong>
                        <span><?php echo htmlspecialchars($cita['nombre'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>Teléfono</strong>
                        <span><?php echo htmlspecialchars($cita['telefono'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>Motivo</strong>
                        <span><?php echo htmlspecialchars($cita['motivo'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>Fecha y hora</strong>
                        <span><?php echo htmlspecialchars($cita['fecha_hora'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="info-item">
                        <strong>Estado actual</strong>
                        <span class="<?php echo claseEstadoCita($cita['estado']); ?>">
                            <?php echo htmlspecialchars($cita['estado'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <strong>Comentarios</strong>
                        <span>
                            <?php
                            echo ($cita['comentarios'] !== null && $cita['comentarios'] !== '')
                                ? nl2br(htmlspecialchars($cita['comentarios'], ENT_QUOTES, 'UTF-8'))
                                : '-';
                            ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <strong>Fecha de creación</strong>
                        <span><?php echo htmlspecialchars($cita['created_at'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Actualizar estado</h2>

                <form action="../procesar/actualizar_estado_cita.php" method="POST">
                    <input type="hidden" name="cita_id" value="<?php echo (int)$cita['id']; ?>">

                    <div class="form__group">
                        <label for="estado">Nuevo estado</label>
                        <select name="estado" id="estado" required>
                            <?php foreach ($estadosValidos as $estado): ?>
                                <option value="<?php echo htmlspecialchars($estado, ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php echo ($cita['estado'] === $estado) ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($estado); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn--primary">Guardar cambios</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
<?php
$conn->close();
?>
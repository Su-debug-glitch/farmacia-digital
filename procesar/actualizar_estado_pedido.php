<?php
/* ============================================================
 * Este script se encarga de actualizar el estado de un pedido.
 * Solo los administradores pueden acceder a este proceso.
 * ============================================================
 */

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin/admin_login.php');
    exit;
}

require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/pedidos.php');
    exit;
}

// Obtenemos y limpiamos los datos del formulario
$pedidoId = isset($_POST['pedido_id']) ? (int)$_POST['pedido_id'] : 0;
$estado = trim($_POST['estado'] ?? '');

$estadosValidos = ['recibido', 'preparando', 'listo', 'entregado'];

if ($pedidoId <= 0) {
    header('Location: ../admin/pedidos.php');
    exit;
}

if (!in_array($estado, $estadosValidos, true)) {
    header('Location: ../admin/ver_pedido.php?id=' . $pedidoId . '&error=' . urlencode('Estado no válido.'));
    exit;
}

/* Si el estado pasa a "listo", guardamos fecha_listo con NOW().
   En cualquier otro caso, no la tocamos. */
if ($estado === 'listo') {
    $sql = "
        UPDATE pedidos_recelect
        SET estado = ?, fecha_listo = NOW()
        WHERE id = ?
        LIMIT 1
    ";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        header('Location: ../admin/ver_pedido.php?id=' . $pedidoId . '&error=' . urlencode('Error al preparar la actualización.'));
        exit;
    }

    $stmt->bind_param("si", $estado, $pedidoId);
} else {
    // Consulta para actualizar el estado del pedido sin modificar fecha_listo
    $sql = "
        UPDATE pedidos_recelect
        SET estado = ?
        WHERE id = ?
        LIMIT 1
    ";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        header('Location: ../admin/ver_pedido.php?id=' . $pedidoId . '&error=' . urlencode('Error al preparar la actualización.'));
        exit;
    }

    $stmt->bind_param("si", $estado, $pedidoId);
}
// Ejecutamos la consulta y verificamos que se ha actualizado correctamente
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();

    header('Location: ../admin/ver_pedido.php?id=' . $pedidoId . '&error=' . urlencode('No se pudo actualizar el estado.'));
    exit;
}

$stmt->close();
$conn->close();
// Redirigimos de vuelta a la página de detalles del pedido con un mensaje de éxito
header('Location: ../admin/ver_pedido.php?id=' . $pedidoId . '&mensaje=' . urlencode('Estado actualizado correctamente.'));
exit;
?>
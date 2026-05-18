<?php
/* ============================================================
 * Este script se encarga de actualizar el estado de una cita.
 * Solo los administradores pueden acceder a este proceso.
 * ============================================================
 */

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin/admin_login.php');
    exit;
}

require_once '../conexion.php';

// Solo aceptamos POST para evitar que se muestren errores en la URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/citas.php');
    exit;
}

// Obtenemos y limpiamos los datos del formulario
$citaId = isset($_POST['cita_id']) ? (int)$_POST['cita_id'] : 0;
$estado = trim($_POST['estado'] ?? '');

$estadosValidos = ['pendiente', 'confirmada', 'cancelada'];

if ($citaId <= 0) {
    header('Location: ../admin/citas.php');
    exit;
}

if (!in_array($estado, $estadosValidos, true)) {
    header('Location: ../admin/ver_cita.php?id=' . $citaId . '&error=' . urlencode('Estado no válido.'));
    exit;
}

// Consulta para actualizar el estado de la cita
$sql = "
    UPDATE citas
    SET estado = ?
    WHERE id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

// Verificamos que la preparación de la consulta ha ido bien
if (!$stmt) {
    header('Location: ../admin/ver_cita.php?id=' . $citaId . '&error=' . urlencode('Error al preparar la actualización.'));
    exit;
}

$stmt->bind_param("si", $estado, $citaId);

// Ejecutamos la consulta y verificamos que se ha actualizado correctamente
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();

    header('Location: ../admin/ver_cita.php?id=' . $citaId . '&error=' . urlencode('No se pudo actualizar el estado.'));
    exit;
}

$stmt->close();
$conn->close();

// Redirigimos de vuelta a la página de detalles de la cita con un mensaje de éxito
header('Location: ../admin/ver_cita.php?id=' . $citaId . '&mensaje=' . urlencode('Estado actualizado correctamente.'));
exit;
?>
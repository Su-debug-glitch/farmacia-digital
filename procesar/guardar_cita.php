<?php
/* ==================
    Archivo para guardar una nueva cita. 
    Recibe datos por POST, los valida y los inserta en la base de datos.
    Devuelve una respuesta JSON indicando éxito o error.
 ================== */

header('Content-Type: application/json; charset=utf-8');

require_once '../conexion.php';

// Solo aceptamos POST para evitar que se muestren errores en la URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Acceso no válido.'
    ]);
    exit;
}

// Obtener y limpiar los datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$motivo = trim($_POST['motivo'] ?? '');
$fecha_hora = trim($_POST['fecha_hora'] ?? '');
$comentarios = trim($_POST['comentarios'] ?? '');

// Validar que se hayan ingresado los campos obligatorios
if ($nombre === '' || $telefono === '' || $motivo === '' || $fecha_hora === '') {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Completa todos los campos obligatorios.'
    ]);
    exit;
}

$timestamp = strtotime($fecha_hora);

if ($timestamp === false) {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'La fecha u hora no es válida.'
    ]);
    exit;
}

$fecha_hora_mysql = date('Y-m-d H:i:s', $timestamp);

/* Si 'comentarios' viene vacío, lo convertimos a NULL */
$comentarios = ($comentarios === '') ? null : $comentarios;

// Insertar la nueva cita en la base de datos
$sql = "
    INSERT INTO citas (nombre, telefono, motivo, fecha_hora, comentarios, estado)
    VALUES (?, ?, ?, ?, ?, 'pendiente')
";

$stmt = $conn->prepare($sql);

// Verificar que la preparación de la consulta ha ido bien
if (!$stmt) {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Error al preparar la consulta: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("sssss", $nombre, $telefono, $motivo, $fecha_hora_mysql, $comentarios);

// Ejecutar la consulta y verificar que se ha insertado correctamente
if (!$stmt->execute()) {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'No se pudo guardar la cita: ' . $stmt->error
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$insert_id = $conn->insert_id;

 // Cerrar la conexión y la declaración
$stmt->close();
$conn->close();

// Devolver una respuesta JSON indicando que la cita se ha guardado correctamente
echo json_encode([
    'ok' => true,
    'mensaje' => 'Cita guardada correctamente.',
    'id' => $insert_id
]);
exit;
?>
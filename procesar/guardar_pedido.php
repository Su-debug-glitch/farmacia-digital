<?php
/* ============================================================
 * Este script se encarga de procesar el formulario de pedido.
 * Valida los datos recibidos, verifica que el paciente exista
 * y que los tratamientos seleccionados sean válidos. Luego
 * guarda el pedido y sus detalles en la base de datos.
 * Devuelve una respuesta JSON indicando el resultado del proceso.
 * ============================================================
 */

// Mostrar errores para depuración (en producción, esto debería estar desactivado)
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Acceso no válido.'
    ]);
    exit;
}

$tsi = $_POST['tsi'] ?? '';
$tsi = trim($tsi);
$tsi = str_replace(["\r", "\n", "\t"], '', $tsi);

$comentarios = trim($_POST['comentarios'] ?? '');
$tratamientos = $_POST['tratamientos'] ?? [];

// Validamos que se haya ingresado el TSI y que se hayan seleccionado tratamientos
if ($tsi === '') {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Debes indicar el TSI.'
    ]);
    exit;
}

if (!is_array($tratamientos) || count($tratamientos) === 0) {
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Debes seleccionar al menos un tratamiento.'
    ]);
    exit;
}

// Iniciamos una transacción para asegurar la integridad de los datos
try {
    $conn->begin_transaction();

    $sqlPaciente = "SELECT id, nombre, telefono FROM pacientes WHERE tsi = ? LIMIT 1";
    $stmtPaciente = $conn->prepare($sqlPaciente);

    if (!$stmtPaciente) {
        throw new Exception('Error al preparar paciente: ' . $conn->error);
    }
    // Ejecutamos la consulta para obtener el paciente por TSI
    $stmtPaciente->bind_param("s", $tsi);
    $stmtPaciente->execute();
    $resPaciente = $stmtPaciente->get_result();

    if (!$resPaciente || $resPaciente->num_rows === 0) {
        throw new Exception('No se ha encontrado ningún paciente con ese TSI.');
    }
    // Obtenemos los datos del paciente encontrado
    $paciente = $resPaciente->fetch_assoc();
    $pacienteId = (int)$paciente['id'];
    $nombrePaciente = $paciente['nombre'] ?? '';
    $telefonoPaciente = $paciente['telefono'] ?? '';

    $stmtPaciente->close();

    // Preparamos la consulta para insertar el pedido
    $sqlPedido = "
        INSERT INTO pedidos_recelect
        (tsi, nombre, telefono, comentarios, fecha_pedido, fecha_listo, estado, paciente_id)
        VALUES (?, ?, ?, ?, NOW(), NULL, 'preparando', ?)
    ";
    $stmtPedido = $conn->prepare($sqlPedido);

    if (!$stmtPedido) {
        throw new Exception('Error al preparar pedido: ' . $conn->error);
    }

    $stmtPedido->bind_param("ssssi", $tsi, $nombrePaciente, $telefonoPaciente, $comentarios, $pacienteId);

    // Ejecutamos la consulta para insertar el pedido y verificar que se ha insertado correctamente
    if (!$stmtPedido->execute()) {
        throw new Exception('Error al insertar pedido: ' . $stmtPedido->error);
    }

    $pedidoId = $conn->insert_id;
    $stmtPedido->close();

    // Preparamos las consultas para obtener los tratamientos y guardar los detalles del pedido
    $sqlTratamiento = "
        SELECT 
            t.id,
            t.estado,
            t.fecha_fin,
            t.dispensable_desde,
            t.dispensable_hasta,
            m.nombre,
            m.dosis
        FROM tratamientos t
        INNER JOIN medicamentos m ON t.medicamento_id = m.id
        WHERE t.id = ? AND t.paciente_id = ?
        LIMIT 1
    ";
    $stmtTratamiento = $conn->prepare($sqlTratamiento);

    if (!$stmtTratamiento) {
        throw new Exception('Error al preparar tratamiento: ' . $conn->error);
    }

    $sqlDetalle = "
        INSERT INTO pedidos_detalle
        (medicamento_nombre, dosis, pedido_id, tratamiento_id)
        VALUES (?, ?, ?, ?)
    ";
    $stmtDetalle = $conn->prepare($sqlDetalle);

    if (!$stmtDetalle) {
        throw new Exception('Error al preparar detalle: ' . $conn->error);
    }

    $hoy = date('Y-m-d');
    $insertados = 0;

    // Recorremos los tratamientos seleccionados y guardamos los detalles del pedido
    foreach ($tratamientos as $tratamientoId) {
        $tratamientoId = (int)$tratamientoId;

        if ($tratamientoId <= 0) {
            continue;
        }

        $stmtTratamiento->bind_param("ii", $tratamientoId, $pacienteId);
        $stmtTratamiento->execute();
        $resTratamiento = $stmtTratamiento->get_result();

        if (!$resTratamiento || $resTratamiento->num_rows === 0) {
            continue;
        }

        $fila = $resTratamiento->fetch_assoc();

        $estadoBD = strtolower(trim($fila['estado'] ?? ''));
        $fechaFin = $fila['fecha_fin'];
        $dispensableDesde = $fila['dispensable_desde'];
        $dispensableHasta = $fila['dispensable_hasta'];

        $noDisponible = false;

        // Verificamos si el tratamiento está finalizado o no es dispensable en la fecha actual
        if ($estadoBD === 'finalizado') $noDisponible = true;
        if (!empty($fechaFin) && $fechaFin < $hoy) $noDisponible = true;
        if (!empty($dispensableDesde) && $dispensableDesde > $hoy) $noDisponible = true;
        if (!empty($dispensableHasta) && $dispensableHasta < $hoy) $noDisponible = true;

        if ($noDisponible) {
            continue;
        }

        $medicamentoNombre = $fila['nombre'] ?? '';
        $dosis = $fila['dosis'] ?? '';

        $stmtDetalle->bind_param("ssii", $medicamentoNombre, $dosis, $pedidoId, $tratamientoId);

        if (!$stmtDetalle->execute()) {
            throw new Exception('Error al insertar detalle: ' . $stmtDetalle->error);
        }

        $insertados++;
    }

    // Cerramos las declaraciones
    $stmtTratamiento->close();
    $stmtDetalle->close();

    // Verificamos que se haya insertado al menos un detalle del pedido
    if ($insertados === 0) {
        throw new Exception('No se ha guardado ningún detalle del pedido.');
    }

    $conn->commit();

    // Devolvemos una respuesta JSON indicando que el pedido se ha registrado correctamente
    echo json_encode([
        'ok' => true,
        'mensaje' => 'Pedido registrado correctamente.',
        'pedido_id' => $pedidoId
    ]);

} catch (Exception $e) {
    $conn->rollback();

    echo json_encode([
        'ok' => false,
        'mensaje' => $e->getMessage()
    ]);
}

$conn->close();
?>
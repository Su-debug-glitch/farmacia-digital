<?php
/* ============================================================
 * Este script se encarga de procesar el pedido de medicación
 * enviado por el paciente. Valida los datos, verifica que el
 * paciente exista, guarda el pedido y sus detalles en la base
 * de datos, y devuelve una respuesta JSON indicando el resultado.
 * ============================================================
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<p class="form__error form__error--visible">Acceso no válido.</p>';
    exit;
}

// Limpiamos y validamos el TSI
$tsi = $_POST['tsi'] ?? '';
$tsi = trim($tsi);
$tsi = str_replace(["\r", "\n", "\t"], '', $tsi);

if ($tsi === '') {
    echo '<p class="form__error form__error--visible">Debes introducir el TSI.</p>';
    exit;
}

if (strlen($tsi) > 30) {
    echo '<p class="form__error form__error--visible">El TSI no puede superar los 30 caracteres.</p>';
    exit;
}

// Consulta para obtener los tratamientos del paciente con ese TSI
$sql = "
    SELECT
        t.id,
        t.fecha_inicio,
        t.fecha_fin,
        t.dispensable_desde,
        t.dispensable_hasta,
        t.estado,
        m.nombre,
        m.forma,
        m.dosis,
        m.descripcion
    FROM pacientes p
    INNER JOIN tratamientos t ON p.id = t.paciente_id
    INNER JOIN medicamentos m ON t.medicamento_id = m.id
    WHERE p.tsi = ?
    ORDER BY t.dispensable_desde ASC, m.nombre ASC
";

$stmt = $conn->prepare($sql);

// Verificamos que la preparación de la consulta ha ido bien
if (!$stmt) {
    echo '<p class="form__error form__error--visible">Error al preparar la consulta: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') . '</p>';
    exit;
}

$stmt->bind_param("s", $tsi);
$stmt->execute();
$resultado = $stmt->get_result();

// Verificamos que se han encontrado tratamientos para ese TSI
if (!$resultado || $resultado->num_rows === 0) {
    echo '<p class="modal__text">No se han encontrado tratamientos para este TSI.</p>';
    $stmt->close();
    $conn->close();
    exit;
}

$hoy = date('Y-m-d');

echo '<h4 class="resultado-medicacion__title">Tus tratamientos</h4>';

// Recorremos los tratamientos encontrados y los mostramos con su estado
while ($fila = $resultado->fetch_assoc()) {
    $idTratamiento = (int)$fila['id'];

    $nombre = htmlspecialchars($fila['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
    $formato = htmlspecialchars($fila['formato'] ?? '', ENT_QUOTES, 'UTF-8');
    $dosis = htmlspecialchars($fila['dosis'] ?? '', ENT_QUOTES, 'UTF-8');
    $descripcion = htmlspecialchars($fila['descripcion'] ?? '', ENT_QUOTES, 'UTF-8');

    $fechaFin = $fila['fecha_fin'];
    $dispensableDesde = $fila['dispensable_desde'];
    $dispensableHasta = $fila['dispensable_hasta'];
    $estadoBD = strtolower(trim($fila['estado'] ?? ''));

    $clase = 'tratamiento--disponible';
    $textoEstado = 'Disponible hoy para recoger';
    $disabled = '';

    if ($estadoBD === 'finalizado' || (!empty($fechaFin) && $fechaFin < $hoy)) {
        $clase = 'tratamiento--finalizado';
        $textoEstado = 'Tratamiento finalizado';
        $disabled = 'disabled';
    } elseif (!empty($dispensableDesde) && $dispensableDesde > $hoy) {
        $clase = 'tratamiento--futuro';
        $textoEstado = 'Disponible a partir del ' . date('d/m/Y', strtotime($dispensableDesde));
        $disabled = 'disabled';
    } elseif (!empty($dispensableHasta) && $dispensableHasta < $hoy) {
        $clase = 'tratamiento--fuera-periodo';
        $textoEstado = 'Plazo de recogida superado';
        $disabled = 'disabled';
    }

    echo '
    <div class="tratamiento ' . $clase . '">
        <label class="tratamiento__label">
            <input type="checkbox" name="tratamientos[]" value="' . $idTratamiento . '" ' . $disabled . '>
            <span>
                <strong>' . $nombre . ' ' . $dosis . '</strong><br>
                ' . $formato;

    if ($descripcion !== '') {
        echo ' - ' . $descripcion;
    }

    echo '<br>' . htmlspecialchars($textoEstado, ENT_QUOTES, 'UTF-8') . '
            </span>
        </label>
    </div>';
}

// Si hemos llegado hasta aquí, es que se han mostrado tratamientos disponibles o no. Mostramos el formulario para enviar el pedido.
echo '
<div class="form__group">
    <label for="comentariosPedido">Comentarios (opcional)</label>
    <textarea id="comentariosPedido" name="comentariosPedido" rows="3"
        placeholder="Por ejemplo: pasaré a recogerlo por la tarde"></textarea>
</div>

<div class="modal__actions">
    <button type="button" class="btn btn--secondary" id="volverMedicacionBtn">
        Volver
    </button>
    <button type="button" class="btn btn--primary" id="enviarPedidoBtn">
        Enviar pedido
    </button>
</div>
';

// Cerramos la declaración y la conexión
$stmt->close();
$conn->close();
?>

<?php
/* ==================
    Archivo de login para el admin. 
    Verifica credenciales y establece sesión.
 ================== */

session_start();

// Si ya hay una sesión de admin, redirigir al panel
if (isset($_SESSION['admin_id'])) {
    header('Location: ../admin/admin_panel.php');
    exit;
}

require_once '../conexion.php';

// Solo aceptamos POST para evitar que se muestren errores en la URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/admin_login.php');
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

// Validar que se hayan ingresado ambos campos
if ($usuario === '' || $password === '') {
    header('Location: ../admin/admin_login.php?error=' . urlencode('Completa usuario y contraseña.'));
    exit;
}

// Consulta para obtener el admin por usuario
$sql = "SELECT id, usuario, password_hash FROM admin WHERE usuario = ? LIMIT 1";
$stmt = $conn->prepare($sql);

// Verificar que la preparación de la consulta ha ido bien
if (!$stmt) {
    header('Location: ../admin/admin_login.php?error=' . urlencode('Error interno al preparar el login.'));
    exit;
}

// Ejecutar la consulta con el usuario proporcionado
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

// Verificar que se ha encontrado un admin con ese usuario
if (!$resultado || $resultado->num_rows === 0) {
    $stmt->close();
    header('Location: ../admin/admin_login.php?error=' . urlencode('Usuario o contraseña incorrectos.'));
    exit;
}

// Obtener los datos del admin encontrado
$admin = $resultado->fetch_assoc();
$stmt->close();

// Verificar la contraseña usando password_verify
if (!password_verify($password, $admin['password_hash'])) {
    header('Location: ../admin/admin_login.php?error=' . urlencode('Usuario o contraseña incorrectos.'));
    exit;
}

// Si las credenciales son correctas, establecemos sesión segura para el admin
session_regenerate_id(true);
$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_usuario'] = $admin['usuario'];

$conn->close();

// Redirigir al panel de administración
header('Location: ../admin/admin_panel.php');
exit;
?>
<?php
// Mostrar errores para desarrollo (quitar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Iniciar sesión para usar $_SESSION
session_start();

// Cargar configuración y crear conexión a BD
require_once __DIR__.'/../config/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Función para limpiar texto y evitar XSS
function limpiar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

// Solo permitir método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("HTTP/1.1 405 Method Not Allowed");
    exit("Método no permitido.");
}

// Validar token CSRF
if (empty($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Solicitud no válida (CSRF detectado).");
}

// Limpiar inputs
$folio    = limpiar($_POST['folio'] ?? '');
$area     = limpiar($_POST['area'] ?? '');
$colonia  = limpiar($_POST['colonia'] ?? '');
$calle    = limpiar($_POST['calle'] ?? '');
$numero   = limpiar($_POST['numero'] ?? '');
$telefono = limpiar($_POST['telefono'] ?? '');

// Validar campos obligatorios
if (!$folio || !$area || !$colonia || !$calle || !$numero || !$telefono) {
    die("Todos los campos son obligatorios.");
}

// Validar formato teléfono (solo números, espacios, + y -)
if (!preg_match('/^[0-9+\-\s]+$/', $telefono)) {
    die("Formato de teléfono inválido.");
}

// Preparar inserción con sentencia preparada para evitar SQL Injection
$stmt = $conn->prepare("
    INSERT INTO capturas (folio, area, colonia, calle, numero, telefono)
    VALUES (?, ?, ?, ?, ?, ?)
");
if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}
$stmt->bind_param("ssssss", $folio, $area, $colonia, $calle, $numero, $telefono);

// Ejecutar inserción
if ($stmt->execute()) {
    // Registrar auditoría
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';

    $stmt_aud = $conn->prepare("
        INSERT INTO auditoria (folio, ip, user_agent)
        VALUES (?, ?, ?)
    ");
    if ($stmt_aud) {
        $stmt_aud->bind_param("sss", $folio, $ip, $user_agent);
        $stmt_aud->execute();
        $stmt_aud->close();
    }

    // Renovar token CSRF para evitar reutilización
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    // Cerrar stmt y conexión
    $stmt->close();
    $conn->close();

    // Redirigir para evitar reenvío del formulario
    header("Location: gracias.php");
    exit;

} else {
    if ($conn->errno === 1062) { // Código error duplicado (unique)
        echo "El folio ya existe.";
    } else {
        echo "Error al guardar los datos: " . $conn->error;
    }
    $stmt->close();
    $conn->close();
}

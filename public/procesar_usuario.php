<?php
require_once __DIR__.'/../core/seguridad.php';
require_once __DIR__.'/../core/roles.php';
require_once __DIR__.'/../config/conexion.php';

iniciarSesionSegura();
requiereLogin();

if ($_SESSION['rol'] !== 'admin') {
    die('No tienes permiso para crear usuarios.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: crear_usuario.php');
    exit;
}

verificarCSRF($_POST['csrf_token'] ?? '');

$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';
$rol_nombre = $_POST['rol'] ?? '';

if (empty($usuario) || empty($password) || empty($rol_nombre)) {
    die('Todos los campos son obligatorios.');
}

$roles_permitidos = ['admin', 'editor', 'usuario', 'capturista'];
if (!in_array($rol_nombre, $roles_permitidos)) {
    die('Rol no válido.');
}

$sql = "SELECT id FROM roles WHERE nombre = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $rol_nombre);
$stmt->execute();
$result = $stmt->get_result();
if (!$rol = $result->fetch_assoc()) {
    die('Rol no encontrado.');
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (usuario, password, rol_id) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $usuario, $hash, $rol['id']);

if ($stmt->execute()) {
    echo "Usuario creado correctamente. <a href='crear_usuario.php'>Crear otro</a> | <a href='admin.php'>Panel</a>";
} else {
    echo "Error al crear usuario: " . $stmt->error;
}
?>
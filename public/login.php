<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    require_once __DIR__.'/../config/conexion.php';
    require_once __DIR__.'/../core/roles.php';
    require_once __DIR__.'/../core/seguridad.php';

    iniciarSesionSegura();

    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$usuario || !$password) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos']);
        exit;
    }

    $sql = "SELECT u.id, u.usuario, u.password, r.nombre AS rol_nombre FROM usuarios u
            JOIN roles r ON u.rol_id = r.id WHERE u.usuario = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception('Error en la consulta: ' . $conn->error);
    }

    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['usuario_id'] = $row['id'];
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['rol'] = $row['rol_nombre'];

            $redirect = getRedirectByRole($row['rol_nombre']);

            echo json_encode([
                "success" => true,
                "rol" => $row['rol_nombre'],
                "usuario" => $row['usuario'],
                "redirect" => $redirect
            ]);
            exit;
        }
    }

    echo json_encode(["success" => false, "message" => "Usuario o contraseña incorrectos"]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error en el servidor",
        "error" => $e->getMessage()
    ]);
}
?>
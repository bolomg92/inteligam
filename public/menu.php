<?php
require_once __DIR__.'/../core/seguridad.php';
require_once __DIR__.'/../core/roles.php';

iniciarSesionSegura();

if (!usuarioLogueado()) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

$rol = $_SESSION['rol'];
$menu = getMenuByRole($rol);

echo json_encode(['success' => true, 'menu' => $menu]);
?>
<?php
require_once __DIR__.'/../core/seguridad.php';
require_once __DIR__.'/../core/roles.php';
require_once __DIR__.'/../core/helpers.php';
require_once __DIR__.'/../config/conexion.php';

iniciarSesionSegura();
requiereLogin();

if ($_SESSION['rol'] !== 'admin') {
    header('Location: index.html');
    exit;
}

$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="estilos.css" />
</head>
<body>
    <h2>Crear nuevo usuario</h2>
    <form id="crearUsuarioForm" method="POST" action="procesar_usuario.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf_token); ?>">
        <label>Usuario:</label>
        <input type="text" name="usuario" required minlength="3" />
        <label>Contraseña:</label>
        <input type="password" name="password" required minlength="6" />
        <label>Rol:</label>
        <select name="rol" required>
            <option value="admin">Admin</option>
            <option value="editor">Editor</option>
            <option value="usuario">Usuario</option>
            <option value="capturista" selected>Capturista</option>
        </select>
        <button type="submit">Crear Usuario</button>
    </form>
    <p><a href="admin.php">Volver al panel</a></p>

<script>
document.getElementById('crearUsuarioForm').addEventListener('submit', e => {
    const form = e.target;
    if (form.usuario.value.trim().length < 3) {
        alert('Usuario mínimo 3 caracteres');
        form.usuario.focus();
        e.preventDefault();
        return;
    }
    if (form.password.value.length < 6) {
        alert('Contraseña mínimo 6 caracteres');
        form.password.focus();
        e.preventDefault();
        return;
    }
});
</script>
</body>
</html>

<?php
require_once __DIR__.'/../core/seguridad.php';
require_once __DIR__.'/../core/helpers.php';

iniciarSesionSegura();
requiereLogin();

if (!in_array($_SESSION['rol'],['capturista', 'admin'])) {
    header('Location: index.html');
    exit;
}

// 🔹 Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Panel Capturista</title>
    <link rel="stylesheet" href="estilos.css" />
</head>
<body class="panel-page">
<div id="sidebar">Cargando menú...</div>
<main>
    <h1>Bienvenido, <?php echo e($_SESSION['usuario']); ?> (Capturista)</h1>
    <form id="formCaptura" method="POST" action="procesar_captura.php">
    <label for="folio">Folio:</label>
    <input type="text" id="folio" name="folio" required />

    <label for="area">Área:</label>
    <input type="text" id="area" name="area" required />

    <label for="colonia">Colonia:</label>
    <input type="text" id="colonia" name="colonia" required />

    <label for="calle">Calle:</label>
    <input type="text" id="calle" name="calle" required />

    <label for="numero">Número:</label>
    <input type="text" id="numero" name="numero" required />

    <label for="telefono">Teléfono:</label>
    <input type="text" id="telefono" name="telefono" required />


    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>" />
    <button type="submit">Guardar</button>
</form>
</main>

<script src="js/menu.js"></script>
</body>
</html>

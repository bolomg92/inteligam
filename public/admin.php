<?php
require_once __DIR__.'/../core/seguridad.php';
require_once __DIR__.'/../core/roles.php';
require_once __DIR__.'/../core/helpers.php';

iniciarSesionSegura();
requiereLogin();

if ($_SESSION['rol'] !== 'admin') {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Panel Admin</title>
    <link rel="stylesheet" href="estilos.css" />
    <style>
        body {
            margin: 10;
            font-family: Arial, sans-serif;
            display: flex;
        }

        main {
            flex: 1;
            display: flex;
            width: 100%;
            flex-direction: column;
        }
        #map {
            flex: 1;
            width: 100%;      /* Todo el ancho */
            height: 100%;     /* Toda la altura del main */
        }
    </style>


    <link 
        rel="stylesheet" 
        href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
    />

    <script 
        src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
    ></script>

</head>
<body>
<div id="sidebar">Cargando menú...</div>
<main>
    <h1>Bienvenido, <?php echo e($_SESSION['usuario']); ?> (Admin)</h1>
    <p>Panel exclusivo para administradores.</p>

    <div id="map" style="height: 400px; width: 100%; border-radius: 10px; margin-top: 20px;"></div>
</main>

<script src="js/menu.js"></script>
<script>
  // Crear el mapa y centrarlo
  var map = L.map('map').setView([19.4326, -99.1332], 13); // Latitud, Longitud, Zoom

  // Capa base (OpenStreetMap)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  // Marcador opcional en el centro
  L.marker([19.4326, -99.1332]).addTo(map)
    .bindPopup('Centro del mapa')
    .openPopup();
</script>
</body>
</html>

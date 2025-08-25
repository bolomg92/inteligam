<?php
function getRedirectByRole($rol_nombre){
    $map = [
        'admin' => 'admin.php',
        'capturista' => 'capturista.php',
        'editor' => 'editor.php',
        'usuario' => 'usuario.php',
    ];
    return $map[$rol_nombre] ?? 'index.html';

}

function getMenuByRole($rol_nombre){
    $menus = [
        'admin'=> [
            ['text'=> 'Dashboard', 'href'=>'admin.php'],
            ['text'=> 'Formulario Captura', 'href'=>'capturista.php'],
            ['text' => 'Crear Usuario', 'href' => 'crear_usuario.php'],
            ['text'=> 'Cerrar sesión', 'href'=> 'logout.php'], 

        ],
        'capturista'=> [
            ['text'=> 'Formulario Captura', 'href'=>'capturista.php'],
            ['text' => 'Cerrar sesión', 'href' => 'logout.php'],           
        ],
        'editor' => [
            ['text' => 'Editar contenido', 'href' => 'editor.php'],
            ['text' => 'Cerrar sesión', 'href' => 'editor.php'],      
        ],
        'usuario' => [
            ['text' => 'Inicio', 'href' => 'usuario.php'],
            ['text' => 'Cerrar sesión', 'href'=> 'logout.php'],
        ],
    ];
    return $menus[$rol_nombre] ?? [];

}

function tienePermiso($usuarioId, $permisoNombre, $conn) {
    $sql = "SELECT 1 FROM usuarios u
            JOIN roles r ON u.rol_id = r.id
            JOIN rol_permiso rp ON r.id = rp.rol_id
            JOIN permisos p ON rp.permiso_id = p.id
            WHERE u.id = ? AND p.nombre = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $usuarioId, $permisoNombre);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}
?>
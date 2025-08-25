<?php
function iniciarSesionSegura(){
    if(session_status() === PHP_SESSION_NONE){
        ini_set('session.cookie_secure', 1);
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);
        session_start();
        session_regenerate_id(true);

        if(empty($_SESSION['csrf_token'])){
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        }

    }

}

function verificarCSRF($token){
    if(empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)){
        http_response_code(403);
        die('Error CSRF: token inválido');
    }
}

function usuarioLogueado(){
    return isset ($_SESSION['usuario_id']);

}

function requiereLogin(){
    if (!usuarioLogueado()){
        header('location: index.html');
        exit;
    }
}
?>

<?php

// Iniciar uma sessão exclusiva para o administrador

session_name("baskethub_admin");

session_set_cookie_params([ 
    "path" => "/",
    "httponly" => true, 
    "samesite" => "Lax"
]);

session_start();

?>

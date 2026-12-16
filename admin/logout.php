
<?php

// Iniciar a sessão do administrador
require __DIR__ . "/inc/sessao.php";

// Apagar todos os dados guardados na sessão
$_SESSION = [];

// Destruir a sessão
session_destroy();

// Redirecionar para o login
header("Location: entrar.php");
exit;

?>

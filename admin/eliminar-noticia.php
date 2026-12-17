<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: noticias.php");
    exit;
}

// Receber e validar o ID da notícia
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

// Verificar se o ID é válido
if (!$id) {
    header("Location: noticias.php?erro=1");
    exit;
}

// Eliminar a notícia
$sql = "DELETE FROM noticias WHERE id = :id";

$stmt = $db->prepare($sql);
$stmt->execute([":id" => $id]);

// Voltar à lista de notícias
header("Location: noticias.php?eliminado=1");
exit;

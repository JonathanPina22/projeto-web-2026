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

// Receber os dados do formulário
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$titulo = trim($_POST["titulo"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");
$resumo = trim($_POST["resumo"] ?? "");
$destaque = isset($_POST["destaque"]) ? 1 : 0;

// Verificar se os dados são válidos
if (!$id || $titulo === "" || $categoria === "" || $resumo === "") {
    header("Location: noticias.php?erro=1");
    exit;
}

// Atualizar a notícia
$sql = "
    UPDATE noticias
    SET categoria = :categoria,
        titulo = :titulo,
        resumo = :resumo,
        destaque = :destaque
    WHERE id = :id
";

$stmt = $db->prepare($sql);

try {

    $stmt->execute([
        ":categoria" => $categoria,
        ":titulo" => $titulo,
        ":resumo" => $resumo,
        ":destaque" => $destaque,
        ":id" => $id
    ]);

    // Voltar à lista de notícias
    header("Location: noticias.php?editado=1");
    exit;
} catch (PDOException $e) {

    // Caso exista um título duplicado
    header("Location: editar-noticia.php?id=" . $id . "&erro=1");
    exit;
}

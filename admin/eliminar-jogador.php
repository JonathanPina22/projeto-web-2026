
<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Só aceitar pedidos enviados por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jogadores.php");
    exit;
}

// Obter o ID do jogador
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

// Verificar se o ID é válido
if ($id === false || $id === null || $id < 1) {
    header("Location: jogadores.php?erro=id");
    exit;
}

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Procurar o jogador e obter o caminho da fotografia
$stmt = $db->prepare("
    SELECT imagem
    FROM jogadores
    WHERE id = :id
");

$stmt->execute([":id" => $id]);

$jogador = $stmt->fetch();

// Verificar se o jogador existe
if (!$jogador) {
    header("Location: jogadores.php?erro=nao-encontrado");
    exit;
}

// Guardar o caminho da fotografia
$caminhoImagem = $jogador["imagem"];

try {

    // Iniciar uma transação
    $db->beginTransaction();

    // Eliminar o jogador
    // As estatísticas são eliminadas automaticamente (ON DELETE CASCADE)
    $stmt = $db->prepare("
        DELETE FROM jogadores
        WHERE id = :id
    ");

    $stmt->execute([":id" => $id]);

    // Confirmar a eliminação
    $db->commit();

    // Apagar a fotografia do servidor, se existir
    if (!empty($caminhoImagem)) {

        // Caminho da pasta das fotografias
        $pastaImagens = realpath(__DIR__ . "/../imagens/jogadores");

        // Caminho completo da fotografia
        $imagem = realpath(__DIR__ . "/../" . $caminhoImagem);

        // Confirmar que a imagem pertence à pasta dos jogadores
        if (
            $pastaImagens !== false &&
            $imagem !== false &&
            str_starts_with($imagem, $pastaImagens . DIRECTORY_SEPARATOR) &&
            is_file($imagem)
        ) {
            unlink($imagem);
        }
    }

    // Voltar à lista de jogadores
    header("Location: jogadores.php?eliminado=1");
    exit;
} catch (PDOException $e) {

    // Anular a operação se ocorrer algum erro
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    exit("Erro ao eliminar o jogador da base de dados.");
}

?>

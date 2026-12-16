
<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Só aceitar dados enviados por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jogadores.php");
    exit;
}

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Posições permitidas
$posicoes = [
    "Base",
    "Base / Extremo",
    "Extremo",
    "Extremo / Base",
    "Extremo / Poste",
    "Poste"
];

// Campos das estatísticas
$campos = [
    "jogos",
    "jogosCincoInicial",
    "minutos",
    "pontos",
    "ressaltos",
    "assistencias",
    "roubosBola",
    "perdasBola",
    "desarmesLancamento",
    "valorizacao"
];

// Obter os dados pessoais
$nome = trim($_POST["nome"] ?? "");
$numero = $_POST["numero"] ?? "";
$posicao = trim($_POST["posicao"] ?? "");

// Obter as estatísticas
$estatisticasRecebidas = $_POST["estatisticas"] ?? [];

// Validar os dados pessoais
if (
    $nome === "" ||
    !ctype_digit((string) $numero) ||
    !in_array($posicao, $posicoes, true)
) {
    exit("Erro: verifica o nome, número e posição do jogador.");
}

$numero = (int) $numero;

// Validar as estatísticas
$estatisticas = [];

foreach ($campos as $campo) {

    $valor = $estatisticasRecebidas[$campo] ?? "";

    if (!is_scalar($valor) || !is_numeric($valor) || (float) $valor < 0) {
        exit("Erro: verifica os valores das estatísticas.");
    }

    $estatisticas[$campo] = $valor;
}

// Preparar o carregamento da fotografia
$caminhoImagem = null;
$ficheiroGuardado = null;

if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== UPLOAD_ERR_NO_FILE) {

    $ficheiro = $_FILES["imagem"];

    // Verificar se ocorreu algum erro no carregamento
    if ($ficheiro["error"] !== UPLOAD_ERR_OK) {
        exit("Erro ao carregar a fotografia.");
    }

    // Limite máximo de 5 MB
    if ($ficheiro["size"] > 5 * 1024 * 1024) {
        exit("A fotografia não pode ultrapassar 5 MB.");
    }

    // Verificar o tipo real do ficheiro
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipo = $finfo->file($ficheiro["tmp_name"]);

    // Tipos de imagem permitidos
    $tiposPermitidos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($tiposPermitidos[$tipo])) {
        exit("Formato inválido. Utiliza JPG, PNG ou WEBP.");
    }

    // Confirmar que o ficheiro é uma imagem válida
    if (getimagesize($ficheiro["tmp_name"]) === false) {
        exit("O ficheiro selecionado não é uma imagem válida.");
    }

    // Criar a pasta das fotografias, caso não exista
    $pastaImagens = __DIR__ . "/../imagens/jogadores/";

    if (!is_dir($pastaImagens)) {

        if (!mkdir($pastaImagens, 0755, true)) {
            exit("Não foi possível criar a pasta das fotografias.");
        }
    }

    // Criar um nome único para a fotografia
    $nomeFicheiro = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipo];

    $destino = $pastaImagens . $nomeFicheiro;

    // Guardar a fotografia na pasta
    if (!move_uploaded_file($ficheiro["tmp_name"], $destino)) {
        exit("Não foi possível guardar a fotografia.");
    }

    // Guardar o caminho relativo na base de dados
    $caminhoImagem = "imagens/jogadores/" . $nomeFicheiro;

    $ficheiroGuardado = $destino;
}

try {

    // Iniciar uma transação
    $db->beginTransaction();

    // Inserir os dados pessoais do jogador
    $sqlJogador = "
        INSERT INTO jogadores (nome, numero, posicao, imagem)
        VALUES (:nome, :numero, :posicao, :imagem)
    ";

    $stmtJogador = $db->prepare($sqlJogador);

    $stmtJogador->execute([
        ":nome" => $nome,
        ":numero" => $numero,
        ":posicao" => $posicao,
        ":imagem" => $caminhoImagem
    ]);

    // Obter o ID do jogador acabado de inserir
    $jogadorId = $db->lastInsertId();

    // Inserir as estatísticas do jogador
    $sqlEstatisticas = "
        INSERT INTO estatisticas (
            jogador_id,
            jogos,
            jogosCincoInicial,
            minutos,
            pontos,
            ressaltos,
            assistencias,
            roubosBola,
            perdasBola,
            desarmesLancamento,
            valorizacao
        )
        VALUES (
            :jogador_id,
            :jogos,
            :jogosCincoInicial,
            :minutos,
            :pontos,
            :ressaltos,
            :assistencias,
            :roubosBola,
            :perdasBola,
            :desarmesLancamento,
            :valorizacao
        )
    ";

    $stmtEstatisticas = $db->prepare($sqlEstatisticas);

    $stmtEstatisticas->execute([
        ":jogador_id" => $jogadorId,
        ":jogos" => $estatisticas["jogos"],
        ":jogosCincoInicial" => $estatisticas["jogosCincoInicial"],
        ":minutos" => $estatisticas["minutos"],
        ":pontos" => $estatisticas["pontos"],
        ":ressaltos" => $estatisticas["ressaltos"],
        ":assistencias" => $estatisticas["assistencias"],
        ":roubosBola" => $estatisticas["roubosBola"],
        ":perdasBola" => $estatisticas["perdasBola"],
        ":desarmesLancamento" => $estatisticas["desarmesLancamento"],
        ":valorizacao" => $estatisticas["valorizacao"]
    ]);

    // Confirmar as inserções
    $db->commit();

    // Voltar à lista de jogadores
    header("Location: jogadores.php?adicionado=1");
    exit;
} catch (PDOException $e) {

    // Anular as alterações na base de dados
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    // Apagar a fotografia se a gravação falhou
    if ($ficheiroGuardado !== null && file_exists($ficheiroGuardado)) {
        unlink($ficheiroGuardado);
    }

    // Verificar se o número já existe
    if (
        isset($e->errorInfo[1]) &&
        (int) $e->errorInfo[1] === 19
    ) {
        exit("Erro: já existe um jogador com esse número.");
    }

    exit("Erro ao guardar o jogador na base de dados.");
}

?>

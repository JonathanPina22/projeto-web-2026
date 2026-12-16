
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

// Obter os dados do formulário
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nome = trim($_POST["nome"] ?? "");
$numero = $_POST["numero"] ?? "";
$posicao = trim($_POST["posicao"] ?? "");
$estatisticasRecebidas = $_POST["estatisticas"] ?? [];
$removerImagem = isset($_POST["remover_imagem"]) && $_POST["remover_imagem"] === "1";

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

// Validar os dados pessoais
if (
    $id === false ||
    $id === null ||
    $id < 1 ||
    $nome === "" ||
    !ctype_digit((string) $numero) ||
    !in_array($posicao, $posicoes, true)
) {
    exit("Erro: verifica os dados do jogador.");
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

// Procurar o jogador atual
$stmt = $db->prepare("
    SELECT imagem
    FROM jogadores
    WHERE id = :id
");

$stmt->execute([":id" => $id]);

$jogadorAtual = $stmt->fetch();

if (!$jogadorAtual) {
    header("Location: jogadores.php");
    exit;
}

// Manter ou remover a fotografia atual
$caminhoImagem = $removerImagem ? "" : $jogadorAtual["imagem"];
$ficheiroGuardado = null;
$imagemAntiga = null;

// Verificar se foi enviada uma nova fotografia
if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== UPLOAD_ERR_NO_FILE) {

    $ficheiro = $_FILES["imagem"];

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

    $tiposPermitidos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($tiposPermitidos[$tipo])) {
        exit("Formato inválido. Utiliza JPG, PNG ou WEBP.");
    }

    // Confirmar que é uma imagem válida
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

    // Criar um nome único
    $nomeFicheiro = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipo];

    $destino = $pastaImagens . $nomeFicheiro;

    // Guardar a nova fotografia
    if (!move_uploaded_file($ficheiro["tmp_name"], $destino)) {
        exit("Não foi possível guardar a fotografia.");
    }

    $caminhoImagem = "imagens/jogadores/" . $nomeFicheiro;
    $ficheiroGuardado = $destino;
}

// Guardar o caminho da fotografia antiga para apagar depois da atualização
if (!empty($jogadorAtual["imagem"]) && $caminhoImagem !== $jogadorAtual["imagem"]) {
    $imagemAntiga = __DIR__ . "/../" . $jogadorAtual["imagem"];
}

try {

    // Iniciar uma transação
    $db->beginTransaction();

    // Atualizar os dados pessoais do jogador
    $sqlJogador = "
        UPDATE jogadores
        SET
            nome = :nome,
            numero = :numero,
            posicao = :posicao,
            imagem = :imagem
        WHERE id = :id
    ";

    $stmtJogador = $db->prepare($sqlJogador);

    $stmtJogador->execute([
        ":nome" => $nome,
        ":numero" => $numero,
        ":posicao" => $posicao,
        ":imagem" => $caminhoImagem,
        ":id" => $id
    ]);

    // Atualizar as estatísticas
    $sqlEstatisticas = "
        UPDATE estatisticas
        SET
            jogos = :jogos,
            jogosCincoInicial = :jogosCincoInicial,
            minutos = :minutos,
            pontos = :pontos,
            ressaltos = :ressaltos,
            assistencias = :assistencias,
            roubosBola = :roubosBola,
            perdasBola = :perdasBola,
            desarmesLancamento = :desarmesLancamento,
            valorizacao = :valorizacao
        WHERE jogador_id = :jogador_id
    ";

    $stmtEstatisticas = $db->prepare($sqlEstatisticas);

    $stmtEstatisticas->execute([
        ":jogos" => $estatisticas["jogos"],
        ":jogosCincoInicial" => $estatisticas["jogosCincoInicial"],
        ":minutos" => $estatisticas["minutos"],
        ":pontos" => $estatisticas["pontos"],
        ":ressaltos" => $estatisticas["ressaltos"],
        ":assistencias" => $estatisticas["assistencias"],
        ":roubosBola" => $estatisticas["roubosBola"],
        ":perdasBola" => $estatisticas["perdasBola"],
        ":desarmesLancamento" => $estatisticas["desarmesLancamento"],
        ":valorizacao" => $estatisticas["valorizacao"],
        ":jogador_id" => $id
    ]);

    // Confirmar as alterações
    $db->commit();

    // Apagar a fotografia antiga, se foi removida ou substituída
    if ($imagemAntiga !== null && is_file($imagemAntiga)) {
        unlink($imagemAntiga);
    }

    // Voltar à lista de jogadores
    header("Location: jogadores.php?editado=1");
    exit;
} catch (PDOException $e) {

    // Anular as alterações
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    // Apagar a nova fotografia se a atualização falhou
    if ($ficheiroGuardado !== null && file_exists($ficheiroGuardado)) {
        unlink($ficheiroGuardado);
    }

    // Verificar se o número já está atribuído
    if (
        isset($e->errorInfo[1]) &&
        (int) $e->errorInfo[1] === 19
    ) {
        exit("Erro: já existe outro jogador com esse número.");
    }

    exit("Erro ao atualizar o jogador na base de dados.");
}

?>

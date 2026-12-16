
<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Só aceitar pedidos enviados por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jogos.php");
    exit;
}

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Obter os dados do formulário
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

$data = $_POST["data"] ?? "";
$hora = $_POST["hora"] ?? "";

$equipaCasa = filter_input(INPUT_POST, "casa", FILTER_VALIDATE_INT);
$equipaFora = filter_input(INPUT_POST, "fora", FILTER_VALIDATE_INT);

$pontosCasa = $_POST["pontosCasa"] ?? "";
$pontosFora = $_POST["pontosFora"] ?? "";

$recinto = trim($_POST["recinto"] ?? "");
$estado = $_POST["estado"] ?? "";

// Estados permitidos
$estados = [
    "por disputar",
    "realizado"
];

// Validar o ID
if ($id === false || $id === null || $id < 1) {
    exit("Erro: ID do jogo inválido.");
}

// Validar a data
$dataObjeto = DateTime::createFromFormat("!Y-m-d", $data);

if (
    !$dataObjeto ||
    $dataObjeto->format("Y-m-d") !== $data
) {
    exit("Erro: data inválida.");
}

// Validar a hora
if (!preg_match("/^(?:[01]\d|2[0-3]):[0-5]\d$/", $hora)) {
    exit("Erro: hora inválida.");
}

// Validar as equipas
if (
    $equipaCasa === false ||
    $equipaFora === false ||
    $equipaCasa === null ||
    $equipaFora === null ||
    $equipaCasa < 1 ||
    $equipaFora < 1 ||
    $equipaCasa === $equipaFora
) {
    exit("Erro: seleciona duas equipas diferentes.");
}

// Validar o estado
if (!in_array($estado, $estados, true)) {
    exit("Erro: estado do jogo inválido.");
}

// Validar os resultados
if (
    ($pontosCasa !== "" && (!ctype_digit((string) $pontosCasa))) ||
    ($pontosFora !== "" && (!ctype_digit((string) $pontosFora)))
) {
    exit("Erro: os pontos têm de ser números inteiros não negativos.");
}

// Converter resultados vazios em NULL
$pontosCasa = $pontosCasa === "" ? null : (int) $pontosCasa;
$pontosFora = $pontosFora === "" ? null : (int) $pontosFora;

// Um jogo realizado tem de ter os dois resultados
if (
    $estado === "realizado" &&
    ($pontosCasa === null || $pontosFora === null)
) {
    exit("Erro: um jogo realizado tem de ter os dois resultados.");
}

// Verificar se as equipas existem
$stmtEquipas = $db->prepare("
    SELECT COUNT(*)
    FROM equipas
    WHERE id IN (:casa, :fora)
");

$stmtEquipas->execute([
    ":casa" => $equipaCasa,
    ":fora" => $equipaFora
]);

if ((int) $stmtEquipas->fetchColumn() !== 2) {
    exit("Erro: uma das equipas selecionadas não existe.");
}

try {

    // Verificar se o jogo existe
    $stmtJogo = $db->prepare("
        SELECT id
        FROM jogos
        WHERE id = :id
    ");

    $stmtJogo->execute([":id" => $id]);

    if (!$stmtJogo->fetch()) {
        header("Location: jogos.php?erro=nao-encontrado");
        exit;
    }

    // Atualizar o jogo na base de dados
    $sql = "
        UPDATE jogos
        SET
            data = :data,
            hora = :hora,
            equipa_casa_id = :equipa_casa,
            equipa_fora_id = :equipa_fora,
            pontos_casa = :pontos_casa,
            pontos_fora = :pontos_fora,
            recinto = :recinto,
            estado = :estado
        WHERE id = :id
    ";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        ":data" => $data,
        ":hora" => $hora,
        ":equipa_casa" => $equipaCasa,
        ":equipa_fora" => $equipaFora,
        ":pontos_casa" => $pontosCasa,
        ":pontos_fora" => $pontosFora,
        ":recinto" => $recinto === "" ? null : $recinto,
        ":estado" => $estado,
        ":id" => $id
    ]);

    // Voltar à lista de jogos
    header("Location: jogos.php?sucesso=1");
    exit;
} catch (PDOException $e) {

    exit("Erro ao atualizar o jogo na base de dados.");
}

?>

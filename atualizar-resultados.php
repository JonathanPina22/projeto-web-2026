
<?php

// Endereço dos resultados oficiais da Proliga
$url = "https://resultados.tugabasket.com/getSchedule?competitionId=11441&phaseId=33349";

// Configurar o pedido
$opcoes = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: BasketHub/1.0\r\n"
    ]
];

$contexto = stream_context_create($opcoes);

// Obter os dados da FPB
$resposta = file_get_contents($url, false, $contexto);

if ($resposta === false) {
    die("Erro ao ligar à FPB.");
}

// Ler o JSON atual
$ficheiroJSON = __DIR__ . "/dados-proliga.json";

$dadosAtuais = json_decode(file_get_contents($ficheiroJSON), true);

if (!is_array($dadosAtuais)) {
    die("Erro ao ler o ficheiro JSON.");
}

// Procurar todas as linhas da tabela
preg_match_all('/<tr[^>]*>(.*?)<\/tr>/is', $resposta, $linhas);

// Criar uma lista para guardar todos os jogos
$jogos = [];

// Percorrer as linhas encontradas
foreach ($linhas[1] as $linha) {

    // Extrair as células
    preg_match_all('/<td[^>]*>(.*?)<\/td>/is', $linha, $celulas);

    // Verificar se existem sete colunas
    if (count($celulas[1]) !== 7) {
        continue;
    }

    // Limpar os dados das células
    $valores = [];

    foreach ($celulas[1] as $celula) {

        $texto = strip_tags($celula);
        $texto = html_entity_decode($texto, ENT_QUOTES, "UTF-8");

        $valores[] = trim($texto);
    }

    // Separar os dados do jogo
    $numero = $valores[0];
    $data = $valores[1];
    $hora = $valores[2];
    $casa = $valores[3];
    $resultado = $valores[4];
    $fora = $valores[5];
    $recinto = $valores[6];

    // Valores iniciais dos pontos
    $pontosCasa = null;
    $pontosFora = null;
    $estado = "por disputar";

    // Verificar se existe um resultado válido
    if (preg_match('/^(\d+)\s*:\s*(\d+)$/', $resultado, $pontuacao)) {

        $pontosCasa = (int) $pontuacao[1];
        $pontosFora = (int) $pontuacao[2];

        $estado = "realizado";
    }

    // Guardar o jogo
    $jogos[] = [
        "numero" => $numero,
        "data" => $data,
        "hora" => $hora,
        "casa" => $casa,
        "pontosCasa" => $pontosCasa,
        "pontosFora" => $pontosFora,
        "fora" => $fora,
        "recinto" => $recinto,
        "estado" => $estado
    ];
}

// Atualizar os jogos no JSON
$dadosAtuais["jogos"] = $jogos;

// Atualizar a data da consulta
$dadosAtuais["ultimaAtualizacao"] = date("Y-m-d");

// Preparar o JSON
$jsonFinal = json_encode(
    $dadosAtuais,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

// Guardar o ficheiro
if (file_put_contents($ficheiroJSON, $jsonFinal, LOCK_EX) === false) {
    die("Erro ao guardar os resultados.");
}

// Contar jogos realizados e por disputar
$realizados = 0;
$porDisputar = 0;

foreach ($jogos as $jogo) {

    if ($jogo["estado"] === "realizado") {
        $realizados++;
    } else {
        $porDisputar++;
    }
}

// Mostrar o resultado
echo "<h2>BasketHub atualizado!</h2>";

echo "Total de jogos encontrados: " . count($jogos);

echo "<br>Jogos realizados: " . $realizados;

echo "<br>Jogos por disputar/sem resultado: " . $porDisputar;

echo "<br><br>Ficheiro dados-proliga.json atualizado com sucesso!";

?>

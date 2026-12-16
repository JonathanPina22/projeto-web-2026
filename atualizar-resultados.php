
<?php

// Ligar à base de dados
require __DIR__ . '/db/ligacao.php';

// Endereço dos resultados oficiais da Proliga
$url = "https://resultados.tugabasket.com/getSchedule?competitionId=11441&phaseId=33349";

// Configurar o pedido
$opcoes = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: BasketHub/1.0\r\n",
        "timeout" => 20
    ]
];

$contexto = stream_context_create($opcoes);

// Obter os dados da FPB
$resposta = @file_get_contents($url, false, $contexto);

if ($resposta === false) {
    die("Erro ao ligar à TugaBasket.");
}

// Procurar as linhas da tabela
preg_match_all('/<tr[^>]*>(.*?)<\/tr>/is', $resposta, $linhas);

// Preparar a atualização dos jogos existentes
$sql = "UPDATE jogos
        SET
            data = :data,
            hora = :hora,
            pontos_casa = :pontos_casa,
            pontos_fora = :pontos_fora,
            recinto = :recinto,
            estado = :estado
        WHERE numero = :numero
        AND equipa_casa_id = :equipa_casa_id
        AND equipa_fora_id = :equipa_fora_id";

$stmt = $db->prepare($sql);

// Obter as equipas registadas na base de dados
$equipas = $db->query(
    "SELECT nome, id FROM equipas"
)->fetchAll(PDO::FETCH_KEY_PAIR);

// Contadores
$atualizados = 0;
$ignorados = 0;
$realizados = 0;
$porDisputar = 0;

try {

    $db->beginTransaction();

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
        $numero = (int) $valores[0];
        $data = $valores[1];
        $hora = $valores[2];
        $casa = $valores[3];
        $resultado = $valores[4];
        $fora = $valores[5];
        $recinto = $valores[6];

        // Verificar se os dados essenciais são válidos
        if (
            $numero <= 0 ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) ||
            !isset($equipas[$casa]) ||
            !isset($equipas[$fora])
        ) {
            $ignorados++;
            continue;
        }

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

        // Atualizar apenas se o jogo já existir
        // e se as equipas corresponderem ao calendário original
        $stmt->execute([
            'data' => $data,
            'hora' => $hora,
            'pontos_casa' => $pontosCasa,
            'pontos_fora' => $pontosFora,
            'recinto' => $recinto,
            'estado' => $estado,
            'numero' => $numero,
            'equipa_casa_id' => $equipas[$casa],
            'equipa_fora_id' => $equipas[$fora]
        ]);

        $atualizados++;

        if ($estado === "realizado") {
            $realizados++;
        } else {
            $porDisputar++;
        }
    }

    $db->commit();
} catch (Exception $e) {

    if ($db->inTransaction()) {
        $db->rollBack();
    }

    die("Erro ao atualizar os jogos: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

// Mostrar o resultado
echo "<h2>BasketHub atualizado!</h2>";

echo "Jogos atualizados: " . $atualizados;
echo "<br>Jogos realizados: " . $realizados;
echo "<br>Jogos por disputar: " . $porDisputar;
echo "<br>Jogos ignorados: " . $ignorados;

echo "<br><br>Os dados foram guardados na base de dados SQLite.";

?>

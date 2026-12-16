
<?php

// Ligar à base de dados
require __DIR__ . '/db/ligacao.php';

// Página da Académica Efapel na FPB
$url = "https://www.fpb.pt/equipa/equipa_63109/";

// Criar a ligação à página
$opcoes = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: BasketHub/1.0\r\n",
        "timeout" => 20
    ]
];

$contexto = stream_context_create($opcoes);

// Obter o conteúdo da página
$html = @file_get_contents($url, false, $contexto);

if ($html === false) {
    die("Erro: Não foi possível obter os dados da FPB.");
}

// Criar um documento HTML
$documento = new DOMDocument();

libxml_use_internal_errors(true);
$documento->loadHTML($html);
libxml_clear_errors();

// Criar um objeto para procurar elementos HTML
$xpath = new DOMXPath($documento);

// Procurar as linhas dos jogadores
$linhas = $xpath->query("//tr[contains(@class, 'player-row')]");

// Verificar se foram encontradas linhas
if ($linhas->length === 0) {
    die("Erro: Não foram encontradas estatísticas na página da FPB.");
}

// Função para converter os valores em números
function converterNumero($valor)
{

    $valor = str_replace(",", ".", trim($valor));

    if (is_numeric($valor)) {
        return $valor + 0;
    }

    return $valor;
}

// Função para normalizar os nomes
function normalizarNome($nome)
{

    // Substituir os caracteres portugueses sem acentos
    $acentos = [
        "á" => "a",
        "à" => "a",
        "â" => "a",
        "ã" => "a",
        "é" => "e",
        "ê" => "e",
        "í" => "i",
        "ó" => "o",
        "ô" => "o",
        "õ" => "o",
        "ú" => "u",
        "ç" => "c",

        "Á" => "A",
        "À" => "A",
        "Â" => "A",
        "Ã" => "A",
        "É" => "E",
        "Ê" => "E",
        "Í" => "I",
        "Ó" => "O",
        "Ô" => "O",
        "Õ" => "O",
        "Ú" => "U",
        "Ç" => "C"
    ];

    $nome = strtr($nome, $acentos);

    return strtolower(trim($nome));
}

// --------------------------------------------------
// DADOS FIXOS DO PLANTEL
// --------------------------------------------------

$plantel = [

    [
        "nome" => "Te Williams",
        "numero" => 2,
        "posicao" => "Extremo",
        "imagem" => "imagens/jogadores/Te_Wiliams.jpg"
    ],

    [
        "nome" => "Miguel Silva",
        "numero" => 3,
        "posicao" => "Base",
        "imagem" => "imagens/jogadores/Miguel_Silva.jpg"
    ],

    [
        "nome" => "Rubinho Mendes",
        "numero" => 4,
        "posicao" => "Extremo",
        "imagem" => "imagens/jogadores/Rubinho_Mendes.jpg"
    ],

    [
        "nome" => "Henrique Magalhães",
        "numero" => 5,
        "posicao" => "Poste",
        "imagem" => "imagens/jogadores/Henrique_Magalhaes.jpg"
    ],

    [
        "nome" => "Ruben Rodrigues",
        "numero" => 6,
        "posicao" => "Extremo / Base",
        "imagem" => "imagens/jogadores/Ruben_Rodrigues.jpg"
    ],

    [
        "nome" => "Mwayi Cuinica",
        "numero" => 7,
        "posicao" => "Poste",
        "imagem" => "imagens/jogadores/Mwayi_Cuinica.jpg"
    ],

    [
        "nome" => "Tiago Fonseca",
        "numero" => 8,
        "posicao" => "Extremo",
        "imagem" => "imagens/jogadores/Tiago_Fonseca.jpg"
    ],

    [
        "nome" => "Mason Lockhart",
        "numero" => 9,
        "posicao" => "Poste",
        "imagem" => "imagens/jogadores/Mason_Lockhart.jpg"
    ],

    [
        "nome" => "James Woods",
        "numero" => 10,
        "posicao" => "Base / Extremo",
        "imagem" => "imagens/jogadores/James_Woods.jpg"
    ],

    [
        "nome" => "Alexandre Schurmans",
        "numero" => 12,
        "posicao" => "Poste",
        "imagem" => "imagens/jogadores/Alexandre_Schurmans.jpg"
    ],

    [
        "nome" => "Diogo Santos",
        "numero" => 13,
        "posicao" => "Base",
        "imagem" => "imagens/jogadores/Diogo_Santos.jpg"
    ],

    [
        "nome" => "Alexandre Naia",
        "numero" => 15,
        "posicao" => "Extremo",
        "imagem" => "imagens/jogadores/Alexandre_Naia.png"
    ],

    [
        "nome" => "Mateus Santana",
        "numero" => 17,
        "posicao" => "Poste",
        "imagem" => "imagens/jogadores/Mateus_Santana.jpg"
    ],

    [
        "nome" => "André Lima",
        "numero" => 20,
        "posicao" => "Extremo / Base",
        "imagem" => "imagens/jogadores/Andre_Lima.jpg"
    ],

    [
        "nome" => "António Monteiro",
        "numero" => 23,
        "posicao" => "Extremo / Poste",
        "imagem" => "imagens/jogadores/Antonio_Monteiro.jpg"
    ],

    [
        "nome" => "Afonso Matos",
        "numero" => 30,
        "posicao" => "Base",
        "imagem" => "imagens/jogadores/Afonso_Matos.jpg"
    ],

    [
        "nome" => "Dário Manhanga",
        "numero" => 34,
        "posicao" => "Extremo",
        "imagem" => "imagens/jogadores/Dario_Manhanga.jpg"
    ]

];

// --------------------------------------------------
// RECOLHER AS ESTATÍSTICAS DA FPB
// --------------------------------------------------

$estatisticasFPB = [];

// Percorrer os jogadores encontrados na FPB
foreach ($linhas as $linha) {

    // Obter todas as células da linha
    $celulas = $xpath->query("./td", $linha);

    // Verificar se existem todas as colunas
    if ($celulas->length < 25) {
        continue;
    }

    // Obter o nome do jogador
    $nome = trim($celulas->item(0)->textContent);

    // Guardar as estatísticas
    $estatisticasFPB[normalizarNome($nome)] = [

        "jogos" => converterNumero($celulas->item(1)->textContent),
        "jogosCincoInicial" => converterNumero($celulas->item(2)->textContent),
        "minutos" => converterNumero($celulas->item(3)->textContent),
        "pontos" => converterNumero($celulas->item(4)->textContent),
        "lancamentos2Convertidos" => converterNumero($celulas->item(5)->textContent),
        "lancamentos2Tentados" => converterNumero($celulas->item(6)->textContent),
        "percentagem2" => converterNumero($celulas->item(7)->textContent),
        "lancamentos3Convertidos" => converterNumero($celulas->item(8)->textContent),
        "lancamentos3Tentados" => converterNumero($celulas->item(9)->textContent),
        "percentagem3" => converterNumero($celulas->item(10)->textContent),
        "lancesLivresConvertidos" => converterNumero($celulas->item(11)->textContent),
        "lancesLivresTentados" => converterNumero($celulas->item(12)->textContent),
        "percentagemLancesLivres" => converterNumero($celulas->item(13)->textContent),
        "ressaltosOfensivos" => converterNumero($celulas->item(14)->textContent),
        "ressaltosDefensivos" => converterNumero($celulas->item(15)->textContent),
        "ressaltos" => converterNumero($celulas->item(16)->textContent),
        "assistencias" => converterNumero($celulas->item(17)->textContent),
        "roubosBola" => converterNumero($celulas->item(18)->textContent),
        "perdasBola" => converterNumero($celulas->item(19)->textContent),
        "desarmesLancamento" => converterNumero($celulas->item(20)->textContent),
        "faltasCometidas" => converterNumero($celulas->item(21)->textContent),
        "faltasSofridas" => converterNumero($celulas->item(22)->textContent),
        "maisMenos" => converterNumero($celulas->item(23)->textContent),
        "valorizacao" => converterNumero($celulas->item(24)->textContent)

    ];
}

// --------------------------------------------------
// ATUALIZAR AS ESTATÍSTICAS NA BASE DE DADOS
// --------------------------------------------------

// Obter os jogadores que já existem na base de dados
$listaJogadores = $db->query(
    "SELECT id, nome FROM jogadores"
)->fetchAll(PDO::FETCH_ASSOC);

// Organizar os jogadores pelo nome normalizado
$idsJogadores = [];

foreach ($listaJogadores as $jogador) {

    $chave = normalizarNome($jogador["nome"]);

    $idsJogadores[$chave] = $jogador["id"];
}

// Preparar a atualização das estatísticas
$sql = "INSERT INTO estatisticas (
            jogador_id,
            jogos,
            jogosCincoInicial,
            minutos,
            pontos,
            lancamentos2Convertidos,
            lancamentos2Tentados,
            percentagem2,
            lancamentos3Convertidos,
            lancamentos3Tentados,
            percentagem3,
            lancesLivresConvertidos,
            lancesLivresTentados,
            percentagemLancesLivres,
            ressaltosOfensivos,
            ressaltosDefensivos,
            ressaltos,
            assistencias,
            roubosBola,
            perdasBola,
            desarmesLancamento,
            faltasCometidas,
            faltasSofridas,
            maisMenos,
            valorizacao
        ) VALUES (
            :jogador_id,
            :jogos,
            :jogosCincoInicial,
            :minutos,
            :pontos,
            :lancamentos2Convertidos,
            :lancamentos2Tentados,
            :percentagem2,
            :lancamentos3Convertidos,
            :lancamentos3Tentados,
            :percentagem3,
            :lancesLivresConvertidos,
            :lancesLivresTentados,
            :percentagemLancesLivres,
            :ressaltosOfensivos,
            :ressaltosDefensivos,
            :ressaltos,
            :assistencias,
            :roubosBola,
            :perdasBola,
            :desarmesLancamento,
            :faltasCometidas,
            :faltasSofridas,
            :maisMenos,
            :valorizacao
        )
        ON CONFLICT(jogador_id) DO UPDATE SET
            jogos = excluded.jogos,
            jogosCincoInicial = excluded.jogosCincoInicial,
            minutos = excluded.minutos,
            pontos = excluded.pontos,
            lancamentos2Convertidos = excluded.lancamentos2Convertidos,
            lancamentos2Tentados = excluded.lancamentos2Tentados,
            percentagem2 = excluded.percentagem2,
            lancamentos3Convertidos = excluded.lancamentos3Convertidos,
            lancamentos3Tentados = excluded.lancamentos3Tentados,
            percentagem3 = excluded.percentagem3,
            lancesLivresConvertidos = excluded.lancesLivresConvertidos,
            lancesLivresTentados = excluded.lancesLivresTentados,
            percentagemLancesLivres = excluded.percentagemLancesLivres,
            ressaltosOfensivos = excluded.ressaltosOfensivos,
            ressaltosDefensivos = excluded.ressaltosDefensivos,
            ressaltos = excluded.ressaltos,
            assistencias = excluded.assistencias,
            roubosBola = excluded.roubosBola,
            perdasBola = excluded.perdasBola,
            desarmesLancamento = excluded.desarmesLancamento,
            faltasCometidas = excluded.faltasCometidas,
            faltasSofridas = excluded.faltasSofridas,
            maisMenos = excluded.maisMenos,
            valorizacao = excluded.valorizacao";

$stmt = $db->prepare($sql);

// Contadores
$atualizados = 0;
$semEstatisticas = 0;
$naoEncontrados = 0;

try {

    $db->beginTransaction();

    // Percorrer os jogadores do plantel
    foreach ($plantel as $jogador) {

        // Normalizar o nome do jogador
        $chave = normalizarNome($jogador["nome"]);

        // Verificar se o jogador existe na base de dados
        if (!isset($idsJogadores[$chave])) {
            $naoEncontrados++;
            continue;
        }

        // Verificar se existem estatísticas na FPB
        if (!isset($estatisticasFPB[$chave])) {
            $semEstatisticas++;
            continue;
        }

        // Obter as estatísticas do jogador
        $estatisticas = $estatisticasFPB[$chave];

        // Preparar os valores para a base de dados
        $valores = [
            'jogador_id' => $idsJogadores[$chave]
        ];

        foreach ($estatisticas as $campo => $valor) {
            $valores[$campo] = $valor;
        }

        // Inserir ou atualizar as estatísticas
        $stmt->execute($valores);

        $atualizados++;
    }

    $db->commit();
} catch (Exception $e) {

    if ($db->inTransaction()) {
        $db->rollBack();
    }

    die("Erro ao atualizar as estatísticas: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

// --------------------------------------------------
// MOSTRAR O RESULTADO
// --------------------------------------------------

echo "<h2>BasketHub: Estatísticas atualizadas!</h2>";

echo "Jogadores no plantel: " . count($plantel);
echo "<br>Jogadores atualizados: " . $atualizados;
echo "<br>Jogadores sem estatísticas na FPB: " . $semEstatisticas;
echo "<br>Jogadores não encontrados na base de dados: " . $naoEncontrados;

echo "<br><br>As estatísticas foram guardadas na base de dados SQLite!";

?>

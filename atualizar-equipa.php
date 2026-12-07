
<?php

// Página da Académica Efapel na FPB
$url = "https://www.fpb.pt/equipa/equipa_63109/";

// Criar a ligação à página
$opcoes = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: BasketHub/1.0\r\n"
    ]
];

$contexto = stream_context_create($opcoes);

// Obter o conteúdo da página
$html = file_get_contents($url, false, $contexto);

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

// Função para converter os valores em números
function converterNumero($valor) {
    $valor = str_replace(",", ".", trim($valor));

    if (is_numeric($valor)) {
        return $valor + 0;
    }

    return $valor;
}


function normalizarNome($nome) {

    // Substituir os caracteres portugueses sem acentos
    $acentos = [
        "á" => "a", "à" => "a", "â" => "a", "ã" => "a",
        "é" => "e", "ê" => "e",
        "í" => "i",
        "ó" => "o", "ô" => "o", "õ" => "o",
        "ú" => "u",
        "ç" => "c",

        "Á" => "A", "À" => "A", "Â" => "A", "Ã" => "A",
        "É" => "E", "Ê" => "E",
        "Í" => "I",
        "Ó" => "O", "Ô" => "O", "Õ" => "O",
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
// JUNTAR OS DADOS DO PLANTEL E AS ESTATÍSTICAS
// --------------------------------------------------

$jogadores = [];

// Percorrer os jogadores do nosso plantel
foreach ($plantel as $jogador) {

    // Procurar as estatísticas correspondentes ao jogador
    $chave = normalizarNome($jogador["nome"]);

    // Verificar se o jogador tem estatísticas na FPB
    if (isset($estatisticasFPB[$chave])) {
        $estatisticas = $estatisticasFPB[$chave];
    } else {

        // Se não existirem estatísticas, apresentar valores vazios
        $estatisticas = [
            "jogos" => null,
            "jogosCincoInicial" => null,
            "minutos" => null,
            "pontos" => null,
            "lancamentos2Convertidos" => null,
            "lancamentos2Tentados" => null,
            "percentagem2" => null,
            "lancamentos3Convertidos" => null,
            "lancamentos3Tentados" => null,
            "percentagem3" => null,
            "lancesLivresConvertidos" => null,
            "lancesLivresTentados" => null,
            "percentagemLancesLivres" => null,
            "ressaltosOfensivos" => null,
            "ressaltosDefensivos" => null,
            "ressaltos" => null,
            "assistencias" => null,
            "roubosBola" => null,
            "perdasBola" => null,
            "desarmesLancamento" => null,
            "faltasCometidas" => null,
            "faltasSofridas" => null,
            "maisMenos" => null,
            "valorizacao" => null
        ];
    }

    // Juntar os dados pessoais e as estatísticas
    $jogadores[] = [
        "nome" => $jogador["nome"],
        "numero" => $jogador["numero"],
        "posicao" => $jogador["posicao"],
        "imagem" => $jogador["imagem"],
        "estatisticas" => $estatisticas
    ];
}

// --------------------------------------------------
// ORGANIZAR OS DADOS DA EQUIPA
// --------------------------------------------------

$dados = [
    "equipa" => "Académica Efapel",
    "epoca" => "2026/2027",
    "ultimaAtualizacao" => date("Y-m-d H:i:s"),
    "jogadores" => $jogadores
];

// Converter os dados para JSON
$json = json_encode(
    $dados,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

// Guardar o JSON
if ($json === false || file_put_contents("dados-equipa.json", $json) === false) {
    die("Erro ao guardar dados-equipa.json.");
}

// Mostrar o resultado
echo "BasketHub: Estatísticas atualizadas!<br>";
echo "Jogadores no plantel: " . count($jogadores) . "<br>";
echo "Jogadores com estatísticas na FPB: " . count($estatisticasFPB) . "<br>";
echo "Ficheiro dados-equipa.json atualizado com sucesso!";

?>

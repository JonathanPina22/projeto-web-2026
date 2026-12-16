
<?php

// Ligar à base de dados
require __DIR__ . '/ligacao.php';

// Criar a tabela de notícias
$sql = "
    CREATE TABLE IF NOT EXISTS noticias (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        categoria TEXT NOT NULL,
        titulo TEXT NOT NULL UNIQUE,
        resumo TEXT NOT NULL,
        data_publicacao TEXT NOT NULL,
        destaque INTEGER DEFAULT 0
    )
";

$db->exec($sql);

// Notícias iniciais do BasketHub
$noticias = [
    [
        'Académica Efapel',
        'Académica Efapel prepara os próximos desafios da ProLiga',
        'Depois de uma sequência exigente de jogos, a equipa de Coimbra continua a trabalhar para melhorar os seus resultados e subir na classificação.',
        '2026-11-30',
        1
    ],
    [
        'ProLiga Betclic',
        'Sangalhos e Galitos na luta pelos primeiros lugares',
        'A competição continua equilibrada, com várias equipas próximas dos lugares cimeiros da tabela.',
        '2026-11-30',
        0
    ],
    [
        'Académica Efapel',
        'O trabalho da equipa continua dentro e fora de campo',
        'A preparação e o espírito de equipa são fundamentais para enfrentar os próximos encontros.',
        '2026-11-28',
        0
    ],
    [
        'Basquetebol Nacional',
        'O basquetebol português continua em destaque',
        'As competições nacionais continuam a proporcionar jogos disputados e momentos de grande intensidade.',
        '2026-11-26',
        0
    ]
];

// Preparar a inserção das notícias
$sqlInserir = "
    INSERT OR IGNORE INTO noticias
    (categoria, titulo, resumo, data_publicacao, destaque)
    VALUES (?, ?, ?, ?, ?)
";

$stmt = $db->prepare($sqlInserir);

// Inserir as notícias
foreach ($noticias as $noticia) {
    $stmt->execute($noticia);
}

echo "Tabela de notícias criada e notícias iniciais inseridas com sucesso!";

?>

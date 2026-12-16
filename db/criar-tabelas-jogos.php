
<?php

// Ligar à base de dados
require __DIR__ . '/ligacao.php';

// Criar a tabela das equipas
$sqlEquipas = "CREATE TABLE IF NOT EXISTS equipas (

    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL UNIQUE

)";

$db->exec($sqlEquipas);


// Criar a tabela dos jogos
$sqlJogos = "CREATE TABLE IF NOT EXISTS jogos (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    numero INTEGER NOT NULL UNIQUE,

    data TEXT NOT NULL,
    hora TEXT,

    equipa_casa_id INTEGER NOT NULL,
    pontos_casa INTEGER,

    pontos_fora INTEGER,
    equipa_fora_id INTEGER NOT NULL,

    recinto TEXT,

    estado TEXT NOT NULL
        CHECK (estado IN ('realizado', 'por disputar')),

    FOREIGN KEY (equipa_casa_id)
        REFERENCES equipas(id),

    FOREIGN KEY (equipa_fora_id)
        REFERENCES equipas(id)

)";

$db->exec($sqlJogos);


// Confirmar a criação das tabelas
echo "Tabelas equipas e jogos criadas com sucesso!";

?>

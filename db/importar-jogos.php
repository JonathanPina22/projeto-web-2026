
<?php


require __DIR__ . '/ligacao.php';


$caminhoJSON = __DIR__ . '/../dados-proliga.json';


$conteudoJSON = file_get_contents($caminhoJSON);

if ($conteudoJSON === false) {
    die("Erro ao abrir o ficheiro JSON.");
}


$dados = json_decode($conteudoJSON, true);

if (!is_array($dados) || !isset($dados['jogos'])) {
    die("Erro ao interpretar os dados do JSON.");
}

try {


    $db->beginTransaction();

    $sqlEquipa = "INSERT OR IGNORE INTO equipas (nome)
                  VALUES (:nome)";

    $stmtEquipa = $db->prepare($sqlEquipa);

    $sqlJogo = "INSERT INTO jogos (
                    numero,
                    data,
                    hora,
                    equipa_casa_id,
                    pontos_casa,
                    pontos_fora,
                    equipa_fora_id,
                    recinto,
                    estado
                )
                VALUES (
                    :numero,
                    :data,
                    :hora,
                    :equipa_casa_id,
                    :pontos_casa,
                    :pontos_fora,
                    :equipa_fora_id,
                    :recinto,
                    :estado
                )
                ON CONFLICT(numero) DO UPDATE SET
                    data = excluded.data,
                    hora = excluded.hora,
                    equipa_casa_id = excluded.equipa_casa_id,
                    pontos_casa = excluded.pontos_casa,
                    pontos_fora = excluded.pontos_fora,
                    equipa_fora_id = excluded.equipa_fora_id,
                    recinto = excluded.recinto,
                    estado = excluded.estado";

    $stmtJogo = $db->prepare($sqlJogo);

    // Percorrer todos os jogos
    foreach ($dados['jogos'] as $jogo) {

        // Registar a equipa da casa
        $stmtEquipa->execute([
            'nome' => $jogo['casa']
        ]);

        // Registar a equipa visitante
        $stmtEquipa->execute([
            'nome' => $jogo['fora']
        ]);

        // Procurar o ID da equipa da casa
        $stmtId = $db->prepare(
            "SELECT id FROM equipas WHERE nome = :nome"
        );

        $stmtId->execute([
            'nome' => $jogo['casa']
        ]);

        $equipaCasaId = $stmtId->fetchColumn();

        // Procurar o ID da equipa visitante
        $stmtId->execute([
            'nome' => $jogo['fora']
        ]);

        $equipaForaId = $stmtId->fetchColumn();

        // Inserir ou atualizar o jogo
        $stmtJogo->execute([
            'numero' => (int) $jogo['numero'],
            'data' => $jogo['data'],
            'hora' => $jogo['hora'],
            'equipa_casa_id' => $equipaCasaId,
            'pontos_casa' => $jogo['pontosCasa'],
            'pontos_fora' => $jogo['pontosFora'],
            'equipa_fora_id' => $equipaForaId,
            'recinto' => $jogo['recinto'],
            'estado' => $jogo['estado']
        ]);
    }

    $db->commit();

    echo "Importação concluída com sucesso!<br>";
    echo "Equipas registadas: "
        . $db->query("SELECT COUNT(*) FROM equipas")->fetchColumn();
    echo "<br>";
    echo "Jogos na base de dados: "
        . $db->query("SELECT COUNT(*) FROM jogos")->fetchColumn();
} catch (Exception $e) {

    // Anular alterações caso ocorra algum erro
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    echo "Erro na importação: " . htmlspecialchars($e->getMessage());
}

?>

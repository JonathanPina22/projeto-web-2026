<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Consultar os jogos da Académica
$sql = "
    SELECT
        jogos.id,
        jogos.numero,
        jogos.data,
        jogos.hora,
        jogos.pontos_casa,
        jogos.pontos_fora,
        jogos.estado,
        casa.nome AS casa,
        fora.nome AS fora
    FROM jogos
    INNER JOIN equipas AS casa
        ON jogos.equipa_casa_id = casa.id
    INNER JOIN equipas AS fora
        ON jogos.equipa_fora_id = fora.id
    WHERE
        casa.nome = 'Académica Efapel'
        OR fora.nome = 'Académica Efapel'
    ORDER BY
        CASE
            WHEN jogos.estado = 'realizado' THEN 0
            ELSE 1
        END,

        CASE
            WHEN jogos.estado = 'realizado' THEN jogos.data
        END ASC,

        CASE
            WHEN jogos.estado <> 'realizado' THEN jogos.data
        END ASC
";

// Executar a consulta
$jogos = $db->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestão de Jogos | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white">

    <!-- Cabeçalho -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-5">

        <div class="mx-auto flex max-w-6xl items-center justify-between">

            <a href="../index.php"
                class="text-2xl font-bold text-[#e50920] transition hover:text-red-400">
                BasketHub
            </a>

            <a href="painel.php" class="text-sm text-gray-400 hover:text-white">
                Voltar ao painel
            </a>

        </div>

    </header>

    <!-- Conteúdo principal -->
    <main class="mx-auto max-w-6xl p-6 sm:p-10">

        <h2 class="mb-2 text-3xl font-bold">
            Gestão de Jogos
        </h2>

        <p class="mb-8 text-gray-400">
            Consulta os jogos da Académica e seleciona aqueles que pretendes editar.
        </p>

        <?php if (isset($_GET["sucesso"])): ?>

            <p class="mb-6 rounded-lg bg-green-900/30 p-4 text-green-400">
                Jogo atualizado com sucesso!
            </p>

        <?php endif; ?>

        <?php if (empty($jogos)): ?>

            <p class="rounded-lg bg-[#151a21] p-4 text-gray-400">
                Ainda não existem jogos registados.
            </p>

        <?php else: ?>

            <div class="overflow-x-auto rounded-xl border border-[#252a32]">

                <table class="w-full min-w-[750px] text-left text-sm">

                    <thead class="bg-[#151a21] text-[#e50920]">

                        <tr>
                            <th class="p-4">Data</th>
                            <th class="p-4">Jogo</th>
                            <th class="p-4">Resultado</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4">Ação</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($jogos as $jogo): ?>

                            <tr class="border-t border-[#252a32]">

                                <td class="p-4">

                                    <?= htmlspecialchars(
                                        date("d/m/Y", strtotime($jogo["data"])),
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>

                                </td>

                                <td class="p-4">

                                    <?= htmlspecialchars($jogo["casa"], ENT_QUOTES, "UTF-8") ?>

                                    <span class="text-gray-500">vs</span>

                                    <?= htmlspecialchars($jogo["fora"], ENT_QUOTES, "UTF-8") ?>

                                </td>

                                <td class="p-4">

                                    <?php if (
                                        $jogo["pontos_casa"] !== null &&
                                        $jogo["pontos_fora"] !== null
                                    ): ?>

                                        <?= (int) $jogo["pontos_casa"] ?>
                                        -
                                        <?= (int) $jogo["pontos_fora"] ?>

                                    <?php else: ?>

                                        <span class="text-gray-500">
                                            Por realizar
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td class="p-4">

                                    <?= htmlspecialchars(
                                        $jogo["estado"] ?? "Não definido",
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>

                                </td>

                                <td class="p-4">

                                    <a
                                        href="editar-jogo.php?id=<?= (int) $jogo["id"] ?>"
                                        class="inline-block rounded-lg bg-[#e50920] px-4 py-2 font-semibold text-white hover:bg-red-700">

                                        Editar

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </main>

</body>

</html>
<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Consultar os jogadores e as respetivas estatísticas
$sql = "
    SELECT
        jogadores.id,
        jogadores.nome,
        jogadores.numero,
        jogadores.posicao,
        jogadores.imagem,
        estatisticas.jogos,
        estatisticas.pontos
    FROM jogadores
    LEFT JOIN estatisticas
        ON jogadores.id = estatisticas.jogador_id
    ORDER BY jogadores.numero ASC
";

$jogadores = $db->query($sql)->fetchAll();

?>


<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestão de Jogadores | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white">

    <!-- Cabeçalho -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-5">

        <div class="mx-auto flex max-w-6xl items-center justify-between">

            <h1 class="text-2xl font-bold text-[#e50920]">
                BasketHub
            </h1>

            <a href="painel.php" class="text-sm text-gray-400 hover:text-white">
                Voltar ao painel
            </a>

        </div>

    </header>

    <!-- Conteúdo principal -->
    <main class="mx-auto max-w-6xl p-6 sm:p-10">

        <h2 class="mb-2 text-3xl font-bold">
            Gestão de Jogadores
        </h2>

        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">

            <p class="text-gray-400">
                Consulta e gere os jogadores da Académica.
            </p>

            <a
                href="novo-jogador.php"
                class="rounded-lg bg-[#e50920] px-5 py-3 font-semibold text-white hover:bg-red-700">
                + Adicionar jogador
            </a>
            <?php if (isset($_GET["eliminado"])): ?>

                <p class="mb-6 rounded-lg bg-green-900/30 p-4 text-green-400">
                    Jogador eliminado com sucesso!
                </p>

            <?php elseif (isset($_GET["erro"])): ?>

                <p class="mb-6 rounded-lg bg-red-900/30 p-4 text-red-400">
                    Não foi possível eliminar o jogador.
                </p>

            <?php endif; ?>

            <?php if (isset($_GET["adicionado"])): ?>

                <p class="mb-6 rounded-lg bg-green-900/30 p-4 text-green-400">
                    Novo jogador adicionado com sucesso!
                </p>

            <?php endif; ?>

        </div>

        <?php if (empty($jogadores)): ?>
            <p class="rounded-lg bg-[#151a21] p-4 text-gray-400">
                Ainda não existem jogadores registados.
            </p>
        <?php else: ?>

            <div class="overflow-x-auto rounded-xl border border-[#252a32]">

                <table class="w-full min-w-[650px] text-left text-sm">

                    <thead class="bg-[#151a21] text-[#e50920]">
                        <tr>
                            <th class="p-4">Número</th>
                            <th class="p-4">Jogador</th>
                            <th class="p-4">Posição</th>
                            <th class="p-4">Jogos</th>
                            <th class="p-4">Pontos</th>
                            <th class="p-4">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($jogadores as $jogador): ?>

                            <tr class="border-t border-[#252a32]">

                                <td class="p-4">
                                    <?= htmlspecialchars((string) ($jogador["numero"] ?? "-")) ?>
                                </td>

                                <td class="p-4 font-semibold">
                                    <?= htmlspecialchars($jogador["nome"] ?? "Sem nome") ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($jogador["posicao"] ?? "-") ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars((string) ($jogador["jogos"] ?? 0)) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars((string) ($jogador["pontos"] ?? 0)) ?>
                                </td>

                                <td class="p-4">

                                    <div class="flex items-center gap-2">

                                        <!-- Botão para editar -->
                                        <a
                                            href="editar-jogador.php?id=<?= $jogador['id'] ?>"
                                            class="rounded-lg bg-[#e50920] px-4 py-2 font-semibold text-white hover:bg-red-700">
                                            Editar
                                        </a>

                                        <!-- Formulário para eliminar -->
                                        <form
                                            action="eliminar-jogador.php"
                                            method="POST"
                                            onsubmit="return confirm('Tens a certeza de que pretendes eliminar este jogador?');">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $jogador['id'] ?>">
                                            <button
                                                type="submit"
                                                class="rounded-lg bg-gray-700 px-4 py-2 font-semibold text-white hover:bg-red-800">
                                                Eliminar
                                            </button>

                                        </form>

                                    </div>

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
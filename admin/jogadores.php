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

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

    <!-- CABEÇALHO -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-4 sm:p-5">

        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">

            <a href="../index.php"
                class="text-xl font-bold text-[#e50920] transition hover:text-red-400 sm:text-2xl">
                BasketHub
            </a>

            <a href="painel.php"
                class="rounded-lg border border-[#252a32] px-3 py-2 text-sm text-gray-400 transition hover:border-[#e50920] hover:text-white sm:px-4">
                ← Voltar ao painel
            </a>

        </div>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">

        <!-- INTRODUÇÃO -->
        <section class="mb-8 rounded-xl border border-[#252a32] bg-[#151a21] p-6 sm:p-8">

            <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#e50920]">
                Administração | Equipa
            </p>

            <h1 class="text-3xl font-bold sm:text-4xl">
                Gestão de Jogadores
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Consulta e gere os jogadores da Académica Efapel,
                incluindo as suas informações e estatísticas.
            </p>

        </section>

        <!-- MENSAGENS -->
        <?php if (isset($_GET["eliminado"])): ?>

            <div class="mb-6 rounded-xl border border-green-800 bg-green-900/20 p-4">
                <p class="font-semibold text-green-400">
                    Jogador eliminado com sucesso!
                </p>
            </div>

        <?php elseif (isset($_GET["erro"])): ?>

            <div class="mb-6 rounded-xl border border-red-800 bg-red-900/20 p-4">
                <p class="font-semibold text-red-400">
                    Não foi possível eliminar o jogador.
                </p>
            </div>

        <?php endif; ?>

        <?php if (isset($_GET["adicionado"])): ?>

            <div class="mb-6 rounded-xl border border-green-800 bg-green-900/20 p-4">
                <p class="font-semibold text-green-400">
                    Novo jogador adicionado com sucesso!
                </p>
            </div>

        <?php endif; ?>

        <!-- LISTAGEM DE JOGADORES -->
        <section>

            <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

                <div>
                    <p class="mb-2 text-sm font-bold uppercase tracking-widest text-[#e50920]">
                        Plantel
                    </p>

                    <h2 class="text-2xl font-bold">
                        Jogadores registados
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        Consulta as informações e estatísticas dos jogadores.
                    </p>
                </div>

                <a
                    href="novo-jogador.php"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#e50920] px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">

                    <span class="text-lg">+</span>
                    Adicionar jogador

                </a>

            </div>

            <?php if (empty($jogadores)): ?>

                <div class="rounded-xl border border-[#252a32] bg-[#151a21] p-6">
                    <p class="text-center text-gray-400">
                        Ainda não existem jogadores registados.
                    </p>
                </div>

            <?php else: ?>

                <div class="overflow-x-auto rounded-xl border border-[#252a32] bg-[#151a21]">

                    <table class="w-full min-w-[750px] text-left text-sm">

                        <thead class="bg-[#0b0f14] text-[#e50920]">

                            <tr>
                                <th class="p-4 font-bold">Número</th>
                                <th class="p-4 font-bold">Jogador</th>
                                <th class="p-4 font-bold">Posição</th>
                                <th class="p-4 text-center font-bold">Jogos</th>
                                <th class="p-4 text-center font-bold">Pontos</th>
                                <th class="p-4 text-center font-bold">Ações</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($jogadores as $jogador): ?>

                                <tr class="border-t border-[#252a32] transition hover:bg-[#1c232d]">

                                    <td class="p-4">

                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#0b0f14] font-bold text-[#e50920]">
                                            <?= htmlspecialchars((string) ($jogador["numero"] ?? "-")) ?>
                                        </span>

                                    </td>

                                    <td class="p-4 font-semibold">

                                        <?= htmlspecialchars($jogador["nome"] ?? "Sem nome") ?>

                                    </td>

                                    <td class="p-4 text-gray-400">

                                        <?= htmlspecialchars($jogador["posicao"] ?? "-") ?>

                                    </td>

                                    <td class="p-4 text-center">

                                        <?= htmlspecialchars((string) ($jogador["jogos"] ?? 0)) ?>

                                    </td>

                                    <td class="p-4 text-center font-semibold">

                                        <?= htmlspecialchars((string) ($jogador["pontos"] ?? 0)) ?>

                                    </td>

                                    <td class="p-4">

                                        <div class="flex items-center justify-center gap-2">

                                            <!-- Botão para editar -->
                                            <a
                                                href="editar-jogador.php?id=<?= $jogador['id'] ?>"
                                                class="rounded-lg bg-[#e50920] px-4 py-2 font-semibold text-white transition hover:bg-red-700">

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
                                                    class="rounded-lg border border-[#252a32] bg-[#252a32] px-4 py-2 font-semibold text-gray-300 transition hover:border-red-700 hover:bg-red-900/40 hover:text-red-400">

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

                <p class="mt-3 text-xs text-gray-500">
                    Em ecrãs pequenos, desliza horizontalmente para consultar todas as colunas.
                </p>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>
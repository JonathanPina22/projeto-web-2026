<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Consultar todas as notícias
$sql = "
    SELECT *
    FROM noticias
    ORDER BY data_publicacao DESC, id DESC
";

$stmt = $db->query($sql);
$noticias = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerir Notícias | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

    <!-- Cabeçalho -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-4 sm:p-5">

        <div class="mx-auto flex max-w-7xl items-center justify-between">

            <a href="../index.php" class="text-2xl font-bold text-[#e50920]">
                BasketHub
            </a>

            <a href="painel.php" class="text-sm text-gray-400 transition hover:text-white">
                Voltar ao painel
            </a>

        </div>

    </header>

    <!-- Conteúdo principal -->
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

        <?php if (isset($_GET["adicionado"])): ?>
            <p class="mb-4 rounded-lg bg-green-500/10 p-3 text-sm text-green-400">
                Notícia adicionada com sucesso!
            </p>
        <?php endif; ?>

        <?php if (isset($_GET["editado"])): ?>
            <p class="mb-4 rounded-lg bg-green-500/10 p-3 text-sm text-green-400">
                Notícia editada com sucesso!
            </p>
        <?php endif; ?>

        <?php if (isset($_GET["eliminado"])): ?>
            <p class="mb-4 rounded-lg bg-green-500/10 p-3 text-sm text-green-400">
                Notícia eliminada com sucesso!
            </p>
        <?php endif; ?>

        <?php if (isset($_GET["erro"])): ?>
            <p class="mb-4 rounded-lg bg-red-500/10 p-3 text-sm text-red-400">
                Ocorreu um erro. Não foi possível realizar a operação.
            </p>
        <?php endif; ?>

        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold">
                    Gerir Notícias
                </h1>

                <p class="mt-2 text-gray-400">
                    Consulta e gere as notícias do BasketHub.
                </p>
            </div>

            <a
                href="nova-noticia.php"
                class="rounded-lg bg-[#e50920] px-5 py-3 font-semibold transition hover:bg-red-700">

                Adicionar notícia

            </a>

        </div>

        <!-- Lista de notícias -->
        <div class="overflow-x-auto rounded-xl border border-[#252a32] bg-[#151a21]">

            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="border-b border-[#252a32] bg-[#0b0f14] text-gray-400">

                    <tr>
                        <th class="p-4">Notícia</th>
                        <th class="p-4">Categoria</th>
                        <th class="p-4">Data</th>
                        <th class="p-4">Destaque</th>
                        <th class="p-4 text-right">Ações</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-[#252a32]">

                    <?php foreach ($noticias as $noticia): ?>

                        <tr class="transition hover:bg-[#1c222c]">

                            <td class="max-w-md p-4">

                                <p class="font-semibold">
                                    <?= htmlspecialchars($noticia["titulo"]) ?>
                                </p>

                                <p class="mt-1 text-gray-400">
                                    <?= htmlspecialchars($noticia["resumo"]) ?>
                                </p>

                            </td>

                            <td class="p-4 text-gray-300">
                                <?= htmlspecialchars($noticia["categoria"]) ?>
                            </td>

                            <td class="p-4 text-gray-300">
                                <?= date("d/m/Y", strtotime($noticia["data_publicacao"])) ?>
                            </td>

                            <td class="p-4">

                                <?php if ($noticia["destaque"]): ?>

                                    <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-500">
                                        Sim
                                    </span>

                                <?php else: ?>

                                    <span class="text-gray-400">
                                        Não
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td class="p-4">

                                <div class="flex justify-end gap-3">

                                    <a
                                        href="editar-noticia.php?id=<?= (int) $noticia["id"] ?>"
                                        class="text-[#e50920] transition hover:text-red-400">

                                        Editar

                                    </a>

                                    <form
                                        action="eliminar-noticia.php"
                                        method="POST"
                                        onsubmit="return confirm('Tens a certeza que queres eliminar esta notícia?');">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $noticia["id"] ?>">

                                        <button
                                            type="submit"
                                            class="text-gray-400 transition hover:text-red-500">

                                            Eliminar

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($noticias)): ?>

                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-400">
                                Ainda não existem notícias.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>

</html>
<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Receber o ID da notícia
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Verificar se o ID é válido
if (!$id) {
    header("Location: noticias.php");
    exit;
}

// Consultar a notícia
$sql = "SELECT * FROM noticias WHERE id = :id";

$stmt = $db->prepare($sql);
$stmt->execute([":id" => $id]);

$noticia = $stmt->fetch();

// Verificar se a notícia existe
if (!$noticia) {
    header("Location: noticias.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Notícia | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

    <header class="border-b border-[#252a32] bg-[#151a21] p-4 sm:p-5">
        <div class="mx-auto flex max-w-7xl items-center justify-between">

            <a href="../index.php" class="text-2xl font-bold text-[#e50920]">
                BasketHub
            </a>

            <a href="noticias.php" class="text-sm text-gray-400 transition hover:text-white">
                Voltar às notícias
            </a>

        </div>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">

        <h1 class="mb-6 text-3xl font-bold">
            Editar Notícia
        </h1>

        <form action="guardar-edicao-noticia.php" method="POST" class="space-y-5 rounded-xl border border-[#252a32] bg-[#151a21] p-6">

            <input
                type="hidden"
                name="id"
                value="<?= (int) $noticia["id"] ?>">

            <div>
                <label for="titulo" class="mb-2 block text-sm font-medium">
                    Título
                </label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="<?= htmlspecialchars($noticia["titulo"]) ?>"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none focus:border-[#e50920]">
            </div>

            <div>
                <label for="categoria" class="mb-2 block text-sm font-medium">
                    Categoria
                </label>

                <input
                    type="text"
                    id="categoria"
                    name="categoria"
                    value="<?= htmlspecialchars($noticia["categoria"]) ?>"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none focus:border-[#e50920]">
            </div>

            <div>
                <label for="resumo" class="mb-2 block text-sm font-medium">
                    Resumo
                </label>

                <textarea
                    id="resumo"
                    name="resumo"
                    rows="4"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none focus:border-[#e50920]"><?= htmlspecialchars($noticia["resumo"]) ?></textarea>
            </div>

            <div class="flex items-center gap-3">
                <input
                    type="checkbox"
                    id="destaque"
                    name="destaque"
                    value="1"
                    <?= $noticia["destaque"] ? "checked" : "" ?>
                    class="h-4 w-4 accent-[#e50920]">

                <label for="destaque" class="text-sm text-gray-300">
                    Notícia em destaque
                </label>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">

                <button
                    type="submit"
                    class="rounded-lg bg-[#e50920] px-5 py-3 font-semibold transition hover:bg-red-700">
                    Guardar alterações
                </button>

                <a
                    href="noticias.php"
                    class="rounded-lg border border-[#252a32] px-5 py-3 text-gray-300 transition hover:bg-[#252a32]">
                    Cancelar
                </a>

            </div>

        </form>

    </main>

</body>

</html>
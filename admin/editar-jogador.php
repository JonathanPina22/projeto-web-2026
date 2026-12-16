<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Obter o ID enviado pelo botão Editar
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Verificar se o ID é válido
if ($id === false || $id === null || $id < 1) {
    header("Location: jogadores.php");
    exit;
}

// Consultar o jogador e as respetivas estatísticas
$sql = "
    SELECT
        jogadores.id,
        jogadores.nome,
        jogadores.numero,
        jogadores.posicao,
        jogadores.imagem,
        estatisticas.jogos,
        estatisticas.jogosCincoInicial,
        estatisticas.minutos,
        estatisticas.pontos,
        estatisticas.ressaltos,
        estatisticas.assistencias,
        estatisticas.roubosBola,
        estatisticas.perdasBola,
        estatisticas.desarmesLancamento,
        estatisticas.valorizacao
    FROM jogadores
    LEFT JOIN estatisticas
        ON jogadores.id = estatisticas.jogador_id
    WHERE jogadores.id = :id
";

$stmt = $db->prepare($sql);
$stmt->execute([":id" => $id]);

$jogador = $stmt->fetch();

// Se o jogador não existir, voltar à lista
if (!$jogador) {
    header("Location: jogadores.php");
    exit;
}

// Posições disponíveis
$posicoes = [
    "Base",
    "Base / Extremo",
    "Extremo",
    "Extremo / Base",
    "Extremo / Poste",
    "Poste"
];

// Campos das estatísticas
$campos = [
    "jogos" => "Jogos",
    "jogosCincoInicial" => "Jogos no cinco inicial",
    "minutos" => "Minutos",
    "pontos" => "Pontos",
    "ressaltos" => "Ressaltos",
    "assistencias" => "Assistências",
    "roubosBola" => "Roubos de bola",
    "perdasBola" => "Perdas de bola",
    "desarmesLancamento" => "Desarmes de lançamento",
    "valorizacao" => "Valorização"
];

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Jogador | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

    <!-- Cabeçalho -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-4 sm:p-5">

        <div class="mx-auto flex max-w-4xl items-center justify-between">

            <a href="../index.php"
                class="text-2xl font-bold text-[#e50920] transition hover:text-red-400">
                BasketHub
            </a>

            <a href="jogadores.php" class="text-sm text-gray-400 transition hover:text-white">
                Voltar aos jogadores
            </a>

        </div>

    </header>

    <!-- Formulário de edição -->
    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-10">

        <h2 class="mb-2 text-3xl font-bold sm:text-4xl">
            Editar Jogador
        </h2>

        <p class="mb-8 text-gray-400">
            Altera os dados e as estatísticas do jogador selecionado.
        </p>

        <form
            action="guardar-jogador.php"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 sm:p-8">

            <!-- ID do jogador -->
            <input
                type="hidden"
                name="id"
                value="<?= (int) $jogador["id"] ?>">

            <!-- Dados pessoais -->
            <h3 class="mb-5 text-xl font-semibold text-[#e50920]">
                Dados do jogador
            </h3>

            <div class="mb-5">

                <label for="nome" class="mb-2 block text-sm">
                    Nome
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= htmlspecialchars($jogador["nome"], ENT_QUOTES, "UTF-8") ?>"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>

                    <label for="numero" class="mb-2 block text-sm">
                        Número
                    </label>

                    <input
                        type="number"
                        id="numero"
                        name="numero"
                        min="0"
                        value="<?= (int) $jogador["numero"] ?>"
                        required
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                </div>

                <div>

                    <label for="posicao" class="mb-2 block text-sm">
                        Posição
                    </label>

                    <select
                        id="posicao"
                        name="posicao"
                        required
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                        <option value="">Selecionar posição</option>

                        <?php foreach ($posicoes as $posicao): ?>

                            <option
                                value="<?= htmlspecialchars($posicao, ENT_QUOTES, "UTF-8") ?>"
                                <?= $jogador["posicao"] === $posicao ? "selected" : "" ?>>

                                <?= htmlspecialchars($posicao, ENT_QUOTES, "UTF-8") ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <!-- Fotografia -->
            <div class="mb-8 mt-5">

                <label class="mb-2 block text-sm">
                    Fotografia do jogador
                </label>

                <!-- Fotografia atual -->
                <?php if (!empty($jogador["imagem"])): ?>

                    <div class="mb-4">

                        <p class="mb-2 text-sm text-gray-400">
                            Fotografia atual:
                        </p>

                        <label class="mt-3 flex cursor-pointer items-center gap-2 text-sm text-gray-400">
                            <input
                                type="checkbox"
                                name="remover_imagem"
                                value="1"
                                class="accent-[#e50920]">

                            Remover fotografia atual
                        </label>

                        <img
                            src="../<?= htmlspecialchars($jogador["imagem"], ENT_QUOTES, "UTF-8") ?>"
                            alt="Fotografia atual do jogador"
                            class="h-40 w-40 rounded-lg border border-[#252a32] object-cover">

                    </div>

                <?php else: ?>

                    <p class="mb-4 text-sm text-gray-400">
                        Este jogador ainda não tem fotografia.
                    </p>

                <?php endif; ?>

                <!-- Área para selecionar ou arrastar nova fotografia -->
                <label
                    for="imagem"
                    id="zona-imagem"
                    class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-[#252a32] bg-[#0b0f14] p-8 text-center transition hover:border-[#e50920]">

                    <span class="mb-2 text-3xl">📷</span>

                    <span class="font-semibold">
                        Arrasta uma nova fotografia para aqui
                    </span>

                    <span class="mt-1 text-sm text-gray-400">
                        ou clica para selecionar uma imagem
                    </span>

                    <span class="mt-2 text-xs text-gray-500">
                        Formatos: JPG, PNG ou WEBP
                    </span>

                    <input
                        type="file"
                        id="imagem"
                        name="imagem"
                        accept="image/jpeg,image/png,image/webp"
                        class="hidden">

                </label>

                <!-- Pré-visualização da nova fotografia -->
                <div id="pre-visualizacao" class="mt-4 hidden">

                    <p class="mb-2 text-sm text-gray-400">
                        Nova fotografia selecionada:
                    </p>

                    <img
                        id="imagem-preview"
                        src=""
                        alt="Pré-visualização da nova fotografia"
                        class="h-40 w-40 rounded-lg border border-[#252a32] object-cover">

                    <p id="nome-imagem" class="mt-2 text-sm text-gray-400"></p>

                    <button
                        type="button"
                        id="remover-imagem"
                        class="mt-3 rounded-lg border border-[#252a32] px-4 py-2 text-sm text-gray-300 transition hover:border-red-600 hover:text-red-500">
                        Remover imagem
                    </button>

                </div>

                <p class="mt-2 text-xs text-gray-400">
                    Se não selecionares uma nova fotografia, será mantida a atual.
                </p>

            </div>

            <!-- Estatísticas -->
            <h3 class="mb-5 border-t border-[#252a32] pt-6 text-xl font-semibold text-[#e50920]">
                Estatísticas
            </h3>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <?php foreach ($campos as $campo => $nomeCampo): ?>

                    <div>

                        <label
                            for="<?= htmlspecialchars($campo) ?>"
                            class="mb-2 block text-sm">

                            <?= htmlspecialchars($nomeCampo) ?>

                        </label>

                        <input
                            type="number"
                            id="<?= htmlspecialchars($campo) ?>"
                            name="estatisticas[<?= htmlspecialchars($campo) ?>]"
                            min="0"
                            step="any"
                            value="<?= htmlspecialchars((string) ($jogador[$campo] ?? 0), ENT_QUOTES, "UTF-8") ?>"
                            required
                            class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Botões -->
            <div class="mt-8 flex flex-wrap gap-3">

                <button
                    type="submit"
                    class="rounded-lg bg-[#e50920] px-6 py-3 font-semibold text-white transition hover:bg-red-700">

                    Guardar alterações

                </button>

                <a
                    href="jogadores.php"
                    class="rounded-lg border border-[#252a32] px-6 py-3 text-gray-300 transition hover:bg-[#252a32]">

                    Cancelar

                </a>

            </div>

        </form>

    </main>

    <!-- JavaScript para a fotografia -->
    <script>
        const inputImagem = document.getElementById("imagem");
        const zonaImagem = document.getElementById("zona-imagem");
        const preVisualizacao = document.getElementById("pre-visualizacao");
        const imagemPreview = document.getElementById("imagem-preview");
        const nomeImagem = document.getElementById("nome-imagem");
        const removerImagem = document.getElementById("remover-imagem");

        // Mostrar a imagem selecionada
        function mostrarImagem(ficheiro) {

            if (!ficheiro || !["image/jpeg", "image/png", "image/webp"].includes(ficheiro.type)) {

                alert("Seleciona uma imagem JPG, PNG ou WEBP.");
                inputImagem.value = "";
                preVisualizacao.classList.add("hidden");
                return;

            }

            const leitor = new FileReader();

            leitor.onload = function(evento) {

                imagemPreview.src = evento.target.result;
                nomeImagem.textContent = ficheiro.name;
                preVisualizacao.classList.remove("hidden");

            };

            leitor.readAsDataURL(ficheiro);

        }

        // Quando o administrador seleciona uma imagem
        inputImagem.addEventListener("change", function() {

            mostrarImagem(this.files[0]);

        });

        // Remover a nova imagem selecionada
        removerImagem.addEventListener("click", function() {

            inputImagem.value = "";
            imagemPreview.src = "";
            nomeImagem.textContent = "";
            preVisualizacao.classList.add("hidden");

        });

        // Permitir arrastar a imagem
        zonaImagem.addEventListener("dragover", function(evento) {

            evento.preventDefault();
            zonaImagem.classList.add("border-red-600");

        });

        // Quando deixa de arrastar
        zonaImagem.addEventListener("dragleave", function() {

            zonaImagem.classList.remove("border-red-600");

        });

        // Quando larga a imagem
        zonaImagem.addEventListener("drop", function(evento) {

            evento.preventDefault();
            zonaImagem.classList.remove("border-red-600");

            const ficheiro = evento.dataTransfer.files[0];

            if (ficheiro) {

                const transferencia = new DataTransfer();

                transferencia.items.add(ficheiro);
                inputImagem.files = transferencia.files;

                mostrarImagem(ficheiro);

            }

        });
    </script>

</body>

</html>
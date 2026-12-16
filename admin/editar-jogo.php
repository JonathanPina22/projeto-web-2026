<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

// Ligar à base de dados
require __DIR__ . "/../db/ligacao.php";

// Obter o ID enviado pelo botão Editar
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Verificar se o ID é válido
if ($id === false || $id === null || $id < 1) {
    header("Location: jogos.php");
    exit;
}

// Consultar os dados do jogo
$sql = "
    SELECT
        jogos.id,
        jogos.data,
        jogos.hora,
        jogos.equipa_casa_id,
        jogos.equipa_fora_id,
        jogos.pontos_casa,
        jogos.pontos_fora,
        jogos.recinto,
        jogos.estado
    FROM jogos
    WHERE jogos.id = :id
";

$stmt = $db->prepare($sql);
$stmt->execute([":id" => $id]);

$jogo = $stmt->fetch();

// Verificar se o jogo existe
if (!$jogo) {
    header("Location: jogos.php");
    exit;
}

// Consultar todas as equipas disponíveis
$sqlEquipas = "
    SELECT id, nome
    FROM equipas
    ORDER BY nome ASC
";

$equipas = $db->query($sqlEquipas)->fetchAll();

// Estados disponíveis
$estados = [
    "por disputar" => "Por disputar",
    "realizado" => "Realizado"
];

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Jogo | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

    <!-- CABEÇALHO -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-4 sm:p-5">

        <div class="mx-auto flex max-w-4xl items-center justify-between gap-4">

            <a href="../index.php"
                class="text-xl font-bold text-[#e50920] transition hover:text-red-400 sm:text-2xl">
                BasketHub
            </a>

            <a href="jogos.php"
                class="rounded-lg border border-[#252a32] px-3 py-2 text-sm text-gray-400 transition hover:border-[#e50920] hover:text-white sm:px-4">
                ← Voltar aos jogos
            </a>

        </div>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-10">

        <!-- INTRODUÇÃO -->
        <section class="mb-8">

            <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#e50920]">
                Administração | Jogos
            </p>

            <h1 class="text-3xl font-bold sm:text-4xl">
                Editar Jogo
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-gray-400 sm:text-base">
                Altera os dados do encontro e guarda as alterações
                para atualizar a informação na base de dados.
            </p>

        </section>

        <!-- FORMULÁRIO DE EDIÇÃO -->
        <form
            action="guardar-jogo.php"
            method="POST"
            class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 sm:p-8">

            <!-- ID DO JOGO -->
            <input
                type="hidden"
                name="id"
                value="<?= (int) $jogo["id"] ?>">

            <!-- INFORMAÇÕES DO JOGO -->
            <div class="mb-8 border-b border-[#252a32] pb-5">

                <h2 class="text-xl font-bold">
                    Informações do encontro
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Define a data, hora e equipas que participam no jogo.
                </p>

            </div>

            <!-- DATA E HORA -->
            <div class="mb-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>

                    <label for="data" class="mb-2 block text-sm font-semibold text-gray-300">
                        Data do jogo
                    </label>

                    <input
                        type="date"
                        id="data"
                        name="data"
                        value="<?= htmlspecialchars($jogo["data"], ENT_QUOTES, "UTF-8") ?>"
                        required
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                </div>

                <div>

                    <label for="hora" class="mb-2 block text-sm font-semibold text-gray-300">
                        Hora
                    </label>

                    <input
                        type="time"
                        id="hora"
                        name="hora"
                        value="<?= htmlspecialchars(substr($jogo["hora"] ?? "", 0, 5), ENT_QUOTES, "UTF-8") ?>"
                        required
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                </div>

            </div>

            <!-- EQUIPA DA CASA -->
            <div class="mb-5">

                <label for="casa" class="mb-2 block text-sm font-semibold text-gray-300">
                    Equipa da casa
                </label>

                <select
                    id="casa"
                    name="casa"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                    <option value="">Selecionar equipa</option>

                    <?php foreach ($equipas as $equipa): ?>

                        <option
                            value="<?= (int) $equipa["id"] ?>"
                            <?= (int) $jogo["equipa_casa_id"] === (int) $equipa["id"] ? "selected" : "" ?>>

                            <?= htmlspecialchars($equipa["nome"], ENT_QUOTES, "UTF-8") ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- EQUIPA VISITANTE -->
            <div class="mb-8">

                <label for="fora" class="mb-2 block text-sm font-semibold text-gray-300">
                    Equipa visitante
                </label>

                <select
                    id="fora"
                    name="fora"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                    <option value="">Selecionar equipa</option>

                    <?php foreach ($equipas as $equipa): ?>

                        <option
                            value="<?= (int) $equipa["id"] ?>"
                            <?= (int) $jogo["equipa_fora_id"] === (int) $equipa["id"] ? "selected" : "" ?>>

                            <?= htmlspecialchars($equipa["nome"], ENT_QUOTES, "UTF-8") ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- RESULTADO -->
            <div class="mb-8 border-t border-[#252a32] pt-6">

                <h2 class="mb-2 text-xl font-bold">
                    Resultado
                </h2>

                <p class="mb-5 text-sm text-gray-400">
                    Introduz os pontos obtidos por cada equipa.
                </p>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label for="pontosCasa" class="mb-2 block text-sm font-semibold text-gray-300">
                            Pontos da equipa da casa
                        </label>

                        <input
                            type="number"
                            id="pontosCasa"
                            name="pontosCasa"
                            min="0"
                            value="<?= htmlspecialchars((string) ($jogo["pontos_casa"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                            class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                    </div>

                    <div>

                        <label for="pontosFora" class="mb-2 block text-sm font-semibold text-gray-300">
                            Pontos da equipa visitante
                        </label>

                        <input
                            type="number"
                            id="pontosFora"
                            name="pontosFora"
                            min="0"
                            value="<?= htmlspecialchars((string) ($jogo["pontos_fora"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                            class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                    </div>

                </div>

            </div>

            <!-- RECINTO E ESTADO -->
            <div class="border-t border-[#252a32] pt-6">

                <h2 class="mb-2 text-xl font-bold">
                    Outros detalhes
                </h2>

                <p class="mb-5 text-sm text-gray-400">
                    Define o recinto e o estado atual do encontro.
                </p>

                <!-- RECINTO -->
                <div class="mb-5">

                    <label for="recinto" class="mb-2 block text-sm font-semibold text-gray-300">
                        Recinto
                    </label>

                    <input
                        type="text"
                        id="recinto"
                        name="recinto"
                        value="<?= htmlspecialchars($jogo["recinto"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                </div>

                <!-- ESTADO -->
                <div class="mb-8">

                    <label for="estado" class="mb-2 block text-sm font-semibold text-gray-300">
                        Estado do jogo
                    </label>

                    <select
                        id="estado"
                        name="estado"
                        required
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white outline-none transition focus:border-[#e50920]">

                        <?php foreach ($estados as $valor => $descricao): ?>

                            <option
                                value="<?= htmlspecialchars($valor, ENT_QUOTES, "UTF-8") ?>"
                                <?= $jogo["estado"] === $valor ? "selected" : "" ?>>

                                <?= htmlspecialchars($descricao, ENT_QUOTES, "UTF-8") ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <!-- BOTÕES -->
            <div class="flex flex-col gap-3 border-t border-[#252a32] pt-6 sm:flex-row">

                <button
                    type="submit"
                    class="rounded-lg bg-[#e50920] px-6 py-3 text-center font-semibold text-white transition hover:bg-red-700">

                    Guardar alterações

                </button>

                <a
                    href="jogos.php"
                    class="rounded-lg border border-[#252a32] px-6 py-3 text-center font-semibold text-gray-300 transition hover:bg-[#252a32]">

                    Cancelar

                </a>

            </div>

        </form>

    </main>

</body>

</html>
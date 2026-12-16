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

<body class="min-h-screen bg-[#0b0f14] text-white">

    <!-- Cabeçalho -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-5">

        <div class="mx-auto flex max-w-4xl items-center justify-between">

            <h1 class="text-2xl font-bold text-[#e50920]">
                BasketHub
            </h1>

            <a href="jogos.php" class="text-sm text-gray-400 hover:text-white">
                Voltar aos jogos
            </a>

        </div>

    </header>

    <!-- Formulário de edição -->
    <main class="mx-auto max-w-4xl p-6 sm:p-10">

        <h2 class="mb-2 text-3xl font-bold">
            Editar Jogo
        </h2>

        <p class="mb-8 text-gray-400">
            Altera os dados do jogo selecionado.
        </p>

        <form
            action="guardar-jogo.php"
            method="POST"
            class="rounded-xl border border-[#252a32] bg-[#151a21] p-6">

            <!-- ID do jogo -->
            <input
                type="hidden"
                name="id"
                value="<?= (int) $jogo["id"] ?>">

            <!-- Data -->
            <div class="mb-5">

                <label for="data" class="mb-2 block text-sm">
                    Data do jogo
                </label>

                <input
                    type="date"
                    id="data"
                    name="data"
                    value="<?= htmlspecialchars($jogo["data"], ENT_QUOTES, "UTF-8") ?>"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

            </div>

            <!-- Hora -->
            <div class="mb-5">

                <label for="hora" class="mb-2 block text-sm">
                    Hora
                </label>

                <input
                    type="time"
                    id="hora"
                    name="hora"
                    value="<?= htmlspecialchars(substr($jogo["hora"] ?? "", 0, 5), ENT_QUOTES, "UTF-8") ?>"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

            </div>

            <!-- Equipas -->
            <div class="mb-5">

                <label for="casa" class="mb-2 block text-sm">
                    Equipa da casa
                </label>

                <select
                    id="casa"
                    name="casa"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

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

            <div class="mb-5">

                <label for="fora" class="mb-2 block text-sm">
                    Equipa visitante
                </label>

                <select
                    id="fora"
                    name="fora"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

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

            <!-- Resultado -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>

                    <label for="pontosCasa" class="mb-2 block text-sm">
                        Pontos da equipa da casa
                    </label>

                    <input
                        type="number"
                        id="pontosCasa"
                        name="pontosCasa"
                        min="0"
                        value="<?= htmlspecialchars((string) ($jogo["pontos_casa"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

                </div>

                <div>

                    <label for="pontosFora" class="mb-2 block text-sm">
                        Pontos da equipa visitante
                    </label>

                    <input
                        type="number"
                        id="pontosFora"
                        name="pontosFora"
                        min="0"
                        value="<?= htmlspecialchars((string) ($jogo["pontos_fora"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                        class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

                </div>

            </div>

            <!-- Recinto -->
            <div class="mb-5 mt-5">

                <label for="recinto" class="mb-2 block text-sm">
                    Recinto
                </label>

                <input
                    type="text"
                    id="recinto"
                    name="recinto"
                    value="<?= htmlspecialchars($jogo["recinto"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

            </div>

            <!-- Estado -->
            <div class="mb-8">

                <label for="estado" class="mb-2 block text-sm">
                    Estado do jogo
                </label>

                <select
                    id="estado"
                    name="estado"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white">

                    <?php foreach ($estados as $valor => $descricao): ?>

                        <option
                            value="<?= htmlspecialchars($valor, ENT_QUOTES, "UTF-8") ?>"
                            <?= $jogo["estado"] === $valor ? "selected" : "" ?>>

                            <?= htmlspecialchars($descricao, ENT_QUOTES, "UTF-8") ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Botões -->
            <div class="flex flex-wrap gap-3">

                <button
                    type="submit"
                    class="rounded-lg bg-[#e50920] px-6 py-3 font-semibold text-white hover:bg-red-700">

                    Guardar alterações

                </button>

                <a
                    href="jogos.php"
                    class="rounded-lg border border-[#252a32] px-6 py-3 text-gray-300 hover:bg-[#252a32]">

                    Cancelar

                </a>

            </div>

        </form>

    </main>

</body>

</html>
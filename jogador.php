<?php

// Ligar à base de dados
require __DIR__ . '/db/ligacao.php';


// Obter e validar o ID do jogador através do URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Verificar se o ID é um número inteiro positivo
if ($id === false || $id === null || $id < 1) {
  http_response_code(400);
  die('ID de jogador inválido.');
}


// Consultar os dados do jogador e as suas estatísticas
$sql = "
    SELECT
        jogadores.*,
        estatisticas.*
    FROM jogadores
    INNER JOIN estatisticas
        ON jogadores.id = estatisticas.jogador_id
    WHERE jogadores.id = :id
";

$stmt = $db->prepare($sql);
$stmt->execute(['id' => $id]);

$jogador = $stmt->fetch();

// Verificar se o jogador existe
if (!$jogador) {
  die('Jogador não encontrado.');
}

?>


<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Estatísticas do Jogador | BasketHub</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

  <!-- CABEÇALHO -->
  <header class="border-b border-[#252a32] bg-[#151a21] p-4">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 md:flex-row">

      <a href="index.php" class="flex items-center gap-2">
        <img src="logo web.png" alt="Logo BasketHub" class="h-10 w-10" />
        <span class="text-2xl font-bold text-[#e50920]">BasketHub</span>
      </a>

      <nav class="flex flex-wrap justify-center gap-x-4 gap-y-2 text-sm sm:text-base">
        <a href="index.php" class="transition hover:text-[#e50920]">Início</a>
        <a href="jogos.php" class="transition hover:text-[#e50920]">Jogos</a>
        <a href="classificacao.php" class="transition hover:text-[#e50920]">Classificação</a>
        <a href="equipa.php" class="text-[#e50920]">Equipa</a>
      </nav>

    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8">

    <section class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 sm:p-8 md:p-10">

      <!-- INFORMAÇÃO DO JOGADOR -->
      <div class="mb-8 flex flex-col items-center gap-6 sm:flex-row sm:items-start">

        <img
          src="<?= htmlspecialchars($jogador['imagem']) ?>"
          alt="Fotografia de <?= htmlspecialchars($jogador['nome']) ?>"
          class="h-64 w-64 rounded-lg bg-white object-contain" />

        <div>
          <p class="mb-3 font-bold text-[#e50920]">ACADÉMICA EFAPEL</p>

          <h2 class="mb-2 text-3xl font-bold sm:text-4xl">
            <?= htmlspecialchars($jogador['nome']) ?>
          </h2>

          <p class="mb-2 text-[#e50920]">
            #<?= htmlspecialchars((string)$jogador['numero']) ?>
          </p>

          <p class="mb-4 text-gray-400">
            <?= htmlspecialchars($jogador['posicao']) ?>
          </p>

          <p class="text-gray-400">
            Estatísticas individuais da época 2026/2027
          </p>
        </div>

      </div>

      <!-- ESTATÍSTICAS -->
      <h3 class="mb-6 text-2xl font-bold">Estatísticas da época</h3>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <?php
        // Lista das estatísticas a apresentar
        $estatisticas = [
          'Jogos' => $jogador['jogos'],
          'Pontos' => $jogador['pontos'],
          'Ressaltos' => $jogador['ressaltos'],
          'Assistências' => $jogador['assistencias'],
          'Minutos' => $jogador['minutos'],
          'Roubos de bola' => $jogador['roubosBola'],
          'Desarmes de lançamento' => $jogador['desarmesLancamento'],
          'Valorização' => $jogador['valorizacao']
        ];

        // Percorrer e apresentar as estatísticas
        foreach ($estatisticas as $nome => $valor):
        ?>

          <div class="rounded-lg border border-[#252a32] bg-[#0b0f14] p-5 text-center transition hover:border-[#e50920]">

            <p class="text-2xl font-bold text-[#e50920]">
              <?= htmlspecialchars((string)($valor ?? '-')) ?>
            </p>

            <p class="mt-2 text-sm text-gray-400">
              <?= htmlspecialchars($nome) ?>
            </p>

          </div>

        <?php endforeach; ?>

      </div>

    </section>

  </main>

  <!-- RODAPÉ -->
  <footer class="border-t border-[#252a32] bg-[#151a21] p-6">
    <h2 class="text-center text-xl font-bold text-[#e50920]">BasketHub</h2>
    <p class="mt-6 text-center text-sm text-gray-500">2026 BasketHub</p>
  </footer>

</body>

</html>
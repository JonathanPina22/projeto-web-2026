<?php
// Ligar à base de dados
require __DIR__ . '/db/ligacao.php';

// Consultar próximos jogos da Académica Efapel
$sqlProximos = "
    SELECT
        jogos.*,
        casa.nome AS equipa_casa,
        fora.nome AS equipa_fora
    FROM jogos
    INNER JOIN equipas AS casa
        ON jogos.equipa_casa_id = casa.id
    INNER JOIN equipas AS fora
        ON jogos.equipa_fora_id = fora.id
    WHERE jogos.estado = 'por disputar'
    AND (
        casa.nome = 'Académica Efapel'
        OR fora.nome = 'Académica Efapel'
    )
    ORDER BY jogos.data ASC, jogos.hora ASC
";

$proximosJogos = $db->query($sqlProximos)->fetchAll();

// Consultar resultados anteriores da Académica Efapel
$sqlResultados = "
    SELECT
        jogos.*,
        casa.nome AS equipa_casa,
        fora.nome AS equipa_fora
    FROM jogos
    INNER JOIN equipas AS casa
        ON jogos.equipa_casa_id = casa.id
    INNER JOIN equipas AS fora
        ON jogos.equipa_fora_id = fora.id
    WHERE jogos.estado = 'realizado'
    AND (
        casa.nome = 'Académica Efapel'
        OR fora.nome = 'Académica Efapel'
    )
    ORDER BY jogos.data DESC, jogos.hora DESC
";

$resultadosAcademica = $db->query($sqlResultados)->fetchAll();
?>


<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BasketHub | Jogos</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<!-- CORPO DA PÁGINA: fundo preto e texto branco como base visual do site. -->

<body class="bg-black text-white">
  <!-- CABEÇALHO: contém o logótipo e o menu de navegação. -->
  <header class="bg-gray-900 p-4">
    <!-- Container centralizado; passa de coluna para linha em ecrãs médios (md).-->
    <div
      class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 md:flex-row">
      <!-- LOGO E NOME -->
      <a href="index.php" class="flex items-center gap-2">
        <img src="logo web.png" alt="Logo BasketHub" class="h-10 w-10" />

        <span class="text-2xl font-bold text-red-600"> BasketHub </span>
      </a>

      <nav
        class="flex flex-wrap justify-center gap-x-5 gap-y-3 text-sm sm:text-base">
        <a href="index.php" class="hover:text-red-600">Início</a>
        <a href="jogos.php" class="text-red-600">Jogos</a>
        <a href="classificacao.php" class="hover:text-red-600">
          Classificação
        </a>
        <a href="equipa.php" class="hover:text-red-600">Equipa</a>
        <a href="noticias.php" class="hover:text-red-600">Notícias</a>
      </nav>
    </div>
  </header>
  <!-- CONTEÚDO PRINCIPAL: -->
  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

    <!-- PRÓXIMOS JOGOS -->
    <section class="mb-12">
      <div class="mb-6">
        <h2 class="text-2xl font-bold">Próximos jogos</h2>

        <p class="mt-2 text-sm text-gray-400">
          Calendário de encontros da competição.
        </p>
      </div>
      <!-- Grelha responsiva-->

      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

        <?php foreach ($proximosJogos as $jogo): ?>

          <div class="rounded-lg border border-gray-700 bg-gray-900 p-5">

            <p class="mb-4 text-sm text-red-600">PROLIGA</p>

            <h3 class="mb-2 font-bold">
              <?= htmlspecialchars($jogo['equipa_casa']) ?>
            </h3>

            <p class="mb-4 text-gray-400">VS</p>

            <h3 class="font-bold">
              <?= htmlspecialchars($jogo['equipa_fora']) ?>
            </h3>

            <p class="mt-4 text-sm text-gray-400">
              <?= htmlspecialchars($jogo['data']) ?>

              <?php if (!empty($jogo['hora'])): ?>
                · <?= htmlspecialchars($jogo['hora']) ?>
              <?php endif; ?>
            </p>

            <p class="mt-2 text-sm text-gray-500">
              <?= htmlspecialchars($jogo['recinto'] ?? '') ?>
            </p>

          </div>

        <?php endforeach; ?>

      </div>

    </section>

    <!-- RESULTADOS ANTERIORES-->
    <section class="mb-12">
      <div class="mb-6">
        <h2 class="text-2xl font-bold">Resultados anteriores</h2>

        <p class="mt-2 text-sm text-gray-400">
          Histórico de resultados da Académica.
        </p>
      </div>

      <div class="overflow-x-auto rounded-lg border border-gray-700">
        <table class="w-full min-w-[550px] text-left">
          <thead class="bg-gray-900 text-red-600">
            <tr>
              <th class="p-4">Data</th>
              <th class="p-4">Jogo</th>
              <th class="p-4 text-center">Resultado</th>
              <th class="p-4 text-center">Estado</th>
            </tr>
          </thead>


          <tbody>

            <?php foreach ($resultadosAcademica as $jogo): ?>

              <tr class="border-t border-gray-700">

                <td class="p-4 text-gray-400">
                  <?= htmlspecialchars($jogo['data']) ?>
                </td>

                <td class="p-4">
                  <?= htmlspecialchars($jogo['equipa_casa']) ?>
                  <span class="text-gray-500">vs</span>
                  <?= htmlspecialchars($jogo['equipa_fora']) ?>
                </td>

                <td class="p-4 text-center font-bold">
                  <?= $jogo['pontos_casa'] ?> - <?= $jogo['pontos_fora'] ?>
                </td>

                <td class="p-4 text-center font-bold">

                  <?php
                  // Verificar se a Académica jogou em casa
                  if ($jogo['equipa_casa'] === 'Académica Efapel') {

                    $pontosAcademica = $jogo['pontos_casa'];
                    $pontosAdversario = $jogo['pontos_fora'];
                  } else {

                    // A Académica jogou fora
                    $pontosAcademica = $jogo['pontos_fora'];
                    $pontosAdversario = $jogo['pontos_casa'];
                  }

                  // Comparar os pontos
                  if ($pontosAcademica > $pontosAdversario) {
                    echo '<span class="text-green-500">Vitória</span>';
                  } elseif ($pontosAcademica < $pontosAdversario) {
                    echo '<span class="text-red-500">Derrota</span>';
                  } else {
                    echo '<span class="text-gray-400">Empate</span>';
                  }
                  ?>

                </td>

              </tr>

            <?php endforeach; ?>

          </tbody>

        </table>
      </div>
    </section>
  </main>

  <!-- RODAPÉ: apresenta a identificação do website. -->
  <footer class="border-t border-gray-700 bg-gray-900 p-6">
    <div
      class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 sm:flex-row">
      <h2 class="text-xl font-bold text-red-600">BasketHub</h2>

      <p class="text-sm text-gray-500">Basquetebol português</p>
    </div>

    <p class="mt-6 text-center text-sm text-gray-500">2026 BasketHub</p>
  </footer>
</body>

</html>
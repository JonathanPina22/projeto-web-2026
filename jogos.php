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

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

  <?php
  $paginaAtiva = 'jogos';
  include __DIR__ . '/includes/cabecalho.php';
  ?>

  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">

    <!-- INTRODUÇÃO DA PÁGINA -->
    <section class="mb-10 rounded-xl border border-[#252a32] bg-[#151a21] p-6 sm:p-8">

      <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#e50920]">
        Proliga Betclic
      </p>

      <h1 class="text-3xl font-bold sm:text-4xl">
        Jogos e Resultados
      </h1>

      <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
        Acompanha o calendário de jogos e consulta os resultados
        da Académica Efapel ao longo da competição.
      </p>

    </section>

    <!-- PRÓXIMOS JOGOS -->
    <section class="mb-12">

      <div class="mb-6">
        <p class="mb-2 text-sm font-bold uppercase tracking-widest text-[#e50920]">
          Calendário
        </p>

        <h2 class="text-2xl font-bold sm:text-3xl">
          Próximos jogos
        </h2>

        <p class="mt-2 text-sm text-gray-400">
          Os próximos encontros da Académica Efapel.
        </p>
      </div>

      <!-- Grelha responsiva -->
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

        <?php foreach ($proximosJogos as $jogo): ?>

          <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 transition hover:border-[#e50920]">

            <div class="mb-5 flex items-center justify-between">
              <span class="text-xs font-bold uppercase tracking-widest text-[#e50920]">
                PROLIGA
              </span>

              <span class="rounded-full border border-[#252a32] bg-[#0b0f14] px-3 py-1 text-xs text-gray-400">
                Por disputar
              </span>
            </div>

            <div class="space-y-3">

              <h3 class="font-bold">
                <?= htmlspecialchars($jogo['equipa_casa']) ?>
              </h3>

              <p class="text-xs font-bold text-gray-500">
                VS
              </p>

              <h3 class="font-bold">
                <?= htmlspecialchars($jogo['equipa_fora']) ?>
              </h3>

            </div>

            <div class="mt-5 border-t border-[#252a32] pt-4">

              <p class="text-sm font-semibold text-gray-300">
                <?= htmlspecialchars($jogo['data']) ?>

                <?php if (!empty($jogo['hora'])): ?>
                  · <?= htmlspecialchars($jogo['hora']) ?>
                <?php endif; ?>
              </p>

              <p class="mt-2 text-sm text-gray-500">
                <?= htmlspecialchars($jogo['recinto'] ?? '') ?>
              </p>

            </div>

          </article>

        <?php endforeach; ?>

        <?php if (empty($proximosJogos)): ?>

          <div class="rounded-xl border border-[#252a32] bg-[#151a21] p-6 md:col-span-2 lg:col-span-3">
            <p class="text-center text-gray-400">
              Não existem próximos jogos disponíveis.
            </p>
          </div>

        <?php endif; ?>

      </div>

    </section>

    <!-- RESULTADOS ANTERIORES -->
    <section class="mb-12">

      <div class="mb-6">
        <p class="mb-2 text-sm font-bold uppercase tracking-widest text-[#e50920]">
          Histórico
        </p>

        <h2 class="text-2xl font-bold sm:text-3xl">
          Resultados anteriores
        </h2>

        <p class="mt-2 text-sm text-gray-400">
          Consulta os resultados dos jogos já realizados pela Académica.
        </p>
      </div>

      <div class="overflow-x-auto rounded-xl border border-[#252a32] bg-[#151a21]">

        <table class="w-full min-w-[600px] text-left">

          <thead class="bg-[#0b0f14] text-sm text-[#e50920]">
            <tr>
              <th class="p-4 font-bold">Data</th>
              <th class="p-4 font-bold">Jogo</th>
              <th class="p-4 text-center font-bold">Resultado</th>
              <th class="p-4 text-center font-bold">Estado</th>
            </tr>
          </thead>

          <tbody>

            <?php foreach ($resultadosAcademica as $jogo): ?>

              <tr class="border-t border-[#252a32] transition hover:bg-[#1c232d]">

                <td class="whitespace-nowrap p-4 text-sm text-gray-400">
                  <?= htmlspecialchars($jogo['data']) ?>
                </td>

                <td class="p-4 text-sm font-medium">
                  <?= htmlspecialchars($jogo['equipa_casa']) ?>

                  <span class="mx-1 text-gray-500">vs</span>

                  <?= htmlspecialchars($jogo['equipa_fora']) ?>
                </td>

                <td class="p-4 text-center">
                  <span class="inline-block rounded-lg bg-[#0b0f14] px-3 py-2 font-bold">
                    <?= $jogo['pontos_casa'] ?> - <?= $jogo['pontos_fora'] ?>
                  </span>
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

            <?php if (empty($resultadosAcademica)): ?>

              <tr>
                <td colspan="4" class="p-6 text-center text-gray-400">
                  Ainda não existem resultados disponíveis.
                </td>
              </tr>

            <?php endif; ?>

          </tbody>

        </table>

      </div>

      <p class="mt-3 text-xs text-gray-500">
        Desliza horizontalmente na tabela para consultar toda a informação em ecrãs pequenos.
      </p>

    </section>

  </main>

  <!-- RODAPÉ -->
  <footer class="border-t border-[#252a32] bg-[#151a21] p-6">

    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 sm:flex-row">

      <h2 class="text-xl font-bold text-[#e50920]">
        BasketHub
      </h2>

      <p class="text-sm text-gray-500">
        Basquetebol português
      </p>

    </div>

    <p class="mt-6 text-center text-sm text-gray-500">
      2026 BasketHub
    </p>

  </footer>

</body>

</html>
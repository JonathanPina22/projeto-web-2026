<?php

require __DIR__ . '/db/ligacao.php';

// CONSULTA DO JOGADOR EM DESTAQUE
$sql = "SELECT
            jogadores.id,
            jogadores.nome,
            jogadores.imagem,
            estatisticas.jogos,
            estatisticas.pontos,
            ROUND(1.0 * estatisticas.pontos / estatisticas.jogos, 1) AS pontos_por_jogo
        FROM jogadores
        INNER JOIN estatisticas
            ON jogadores.id = estatisticas.jogador_id
        WHERE jogadores.nome = :nome
        LIMIT 1";

$stmt = $db->prepare($sql);
$stmt->execute(['nome' => 'Te Williams']);

$jogadorDestaque = $stmt->fetch();


// CONSULTA DOS JOGOS REALIZADOS
$sqlRealizados = "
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
    LIMIT 2
";

$jogosRealizados = $db->query($sqlRealizados)->fetchAll();


// CONSULTA DOS JOGOS FUTUROS
$sqlFuturos = "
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
    LIMIT 2
";

$jogosFuturos = $db->query($sqlFuturos)->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Início | BasketHub</title>

  <meta
    name="description"
    content="Acompanha a Académica Efapel na Proliga. Consulta resultados, jogos, jogadores, classificações e notícias.">

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

  <!-- CABEÇALHO -->
  <?php
  $paginaAtiva = 'inicio';
  include __DIR__ . '/includes/cabecalho.php';
  ?>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:py-12">

    <!-- DESTAQUE INICIAL -->
    <section class="overflow-hidden rounded-2xl border border-[#252a32] bg-[#151a21] p-6 sm:p-10 md:p-14">

      <p class="mb-4 text-sm font-bold tracking-widest text-[#e50920]">
        PROLIGA
      </p>

      <h1 class="mb-5 max-w-3xl text-3xl font-extrabold leading-tight sm:text-4xl md:text-5xl">
        Proliga: acompanha a
        <span class="text-[#e50920]">Académica Efapel</span>
        de Coimbra.
      </h1>

      <p class="mb-8 max-w-2xl text-base leading-relaxed text-gray-300 sm:text-lg">
        Acompanha os resultados, as equipas e as notícias da Proliga.
        Tudo sobre a Académica Efapel num só lugar.
      </p>

      <a
        href="jogos.php"
        class="inline-flex min-h-11 items-center rounded-lg bg-[#e50920] px-6 py-3 font-bold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
        EXPLORAR JOGOS
        <span class="ml-2" aria-hidden="true">→</span>
      </a>

    </section>


    <!-- JOGOS EM DESTAQUE -->
    <section id="jogos" class="mt-12">

      <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        <div>
          <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-[#e50920]">
            Acompanha a equipa
          </p>

          <h2 class="text-2xl font-bold sm:text-3xl">
            Jogos em destaque
          </h2>
        </div>

        <a
          href="jogos.php"
          class="font-medium text-[#e50920] transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
          Ver todos os jogos →
        </a>

      </div>


      <!-- GRELHA DOS JOGOS -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <!-- JOGOS REALIZADOS -->
        <?php foreach ($jogosRealizados as $jogo): ?>

          <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 transition hover:border-[#e50920]">

            <div class="mb-5 flex items-center justify-between">

              <p class="text-xs font-bold tracking-wider text-[#e50920]">
                PROLIGA
              </p>

              <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-gray-300">
                Realizado
              </span>

            </div>

            <div class="space-y-3">

              <h3 class="font-bold leading-snug text-white">
                <?= htmlspecialchars($jogo['equipa_casa']) ?>
              </h3>

              <p class="text-2xl font-extrabold tracking-wide text-white">
                <?= $jogo['pontos_casa'] ?>
                <span class="mx-1 text-gray-500">-</span>
                <?= $jogo['pontos_fora'] ?>
              </p>

              <h3 class="font-bold leading-snug text-white">
                <?= htmlspecialchars($jogo['equipa_fora']) ?>
              </h3>

            </div>

            <div class="mt-5 border-t border-[#252a32] pt-4">

              <p class="text-sm text-gray-400">
                <?= htmlspecialchars($jogo['data']) ?>
              </p>

            </div>

          </article>

        <?php endforeach; ?>


        <!-- JOGOS FUTUROS -->
        <?php foreach ($jogosFuturos as $jogo): ?>

          <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 transition hover:border-[#e50920]">

            <div class="mb-5 flex items-center justify-between">

              <p class="text-xs font-bold tracking-wider text-[#e50920]">
                PROLIGA
              </p>

              <span class="rounded-full bg-[#e50920]/15 px-3 py-1 text-xs font-medium text-red-400">
                Próximo jogo
              </span>

            </div>

            <div class="space-y-3">

              <h3 class="font-bold leading-snug text-white">
                <?= htmlspecialchars($jogo['equipa_casa']) ?>
              </h3>

              <p class="text-lg font-bold text-gray-500">
                VS
              </p>

              <h3 class="font-bold leading-snug text-white">
                <?= htmlspecialchars($jogo['equipa_fora']) ?>
              </h3>

            </div>

            <div class="mt-5 border-t border-[#252a32] pt-4">

              <p class="text-sm text-gray-400">
                <?= htmlspecialchars($jogo['data']) ?>
              </p>

            </div>

          </article>

        <?php endforeach; ?>

      </div>

    </section>


    <!-- ÚLTIMAS NOTÍCIAS -->
    <section id="noticias" class="mt-14">

      <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        <div>
          <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-[#e50920]">
            Atualidade
          </p>

          <h2 class="text-2xl font-bold sm:text-3xl">
            Últimas notícias
          </h2>
        </div>

        <a
          href="noticias.php"
          class="font-medium text-[#e50920] transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
          Ver todas as notícias →
        </a>

      </div>


      <!-- GRELHA DAS NOTÍCIAS -->
      <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <!-- PRIMEIRA NOTÍCIA -->
        <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 transition hover:border-[#e50920]">

          <p class="mb-3 text-xs font-bold tracking-wider text-[#e50920]">
            ACADÉMICA
          </p>

          <h3 class="mb-3 text-xl font-bold leading-snug text-white">
            Académica perde frente ao Galitos
          </h3>

          <p class="leading-relaxed text-gray-400">
            A Académica Efapel perdeu por 98-80 frente ao Galitos
            HELIFLEX, na sexta jornada da Proliga.
          </p>

        </article>


        <!-- SEGUNDA NOTÍCIA -->
        <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 transition hover:border-[#e50920]">

          <p class="mb-3 text-xs font-bold tracking-wider text-[#e50920]">
            PROLIGA
          </p>

          <h3 class="mb-3 text-xl font-bold leading-snug text-white">
            Sangalhos e Galitos lideram a Proliga
          </h3>

          <p class="leading-relaxed text-gray-400">
            As duas equipas encontram-se empatadas no topo da
            classificação, ambas com cinco vitórias em seis jogos.
          </p>

        </article>


        <!-- TERCEIRA NOTÍCIA -->
        <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 transition hover:border-[#e50920]">

          <p class="mb-3 text-xs font-bold tracking-wider text-[#e50920]">
            BASQUETEBOL
          </p>

          <h3 class="mb-3 text-xl font-bold leading-snug text-white">
            Portugal inicia qualificação para o EuroBasket 2027
          </h3>

          <p class="leading-relaxed text-gray-400">
            A Seleção Nacional Feminina iniciou a segunda fase
            de qualificação para o Campeonato da Europa de 2027.
          </p>

        </article>

      </div>

    </section>


    <!-- JOGADOR EM DESTAQUE -->
    <section class="mb-12 mt-14">

      <div class="mb-6">

        <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-[#e50920]">
          Conhece os protagonistas
        </p>

        <h2 class="text-2xl font-bold sm:text-3xl">
          Jogador em destaque
        </h2>

      </div>


      <?php if ($jogadorDestaque): ?>

        <article class="rounded-2xl border border-[#252a32] bg-[#151a21] p-6 sm:p-8">

          <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-[auto_1fr]">

            <!-- FOTOGRAFIA DO JOGADOR -->
            <div class="flex justify-center md:justify-start">

              <img
                src="<?= htmlspecialchars($jogadorDestaque['imagem']) ?>"
                alt="Fotografia de <?= htmlspecialchars($jogadorDestaque['nome']) ?>"
                width="192"
                height="192"
                loading="lazy"
                class="h-48 w-48 rounded-2xl border border-[#252a32] object-cover">

            </div>


            <!-- INFORMAÇÃO DO JOGADOR -->
            <div>

              <p class="mb-2 text-sm font-bold tracking-wider text-[#e50920]">
                ACADÉMICA EFAPEL
              </p>

              <h3 class="mb-3 text-2xl font-extrabold sm:text-3xl">
                <?= htmlspecialchars($jogadorDestaque['nome']) ?>
              </h3>

              <p class="mb-6 max-w-2xl leading-relaxed text-gray-400">
                Um dos principais destaques ofensivos da
                Académica na Proliga.
              </p>


              <!-- ESTATÍSTICAS -->
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                <div class="rounded-xl border border-[#252a32] bg-[#0b0f14] p-4">

                  <p class="text-sm text-gray-400">
                    Jogos
                  </p>

                  <p class="mt-2 text-3xl font-extrabold text-white">
                    <?= $jogadorDestaque['jogos'] ?>
                  </p>

                </div>


                <div class="rounded-xl border border-[#252a32] bg-[#0b0f14] p-4">

                  <p class="text-sm text-gray-400">
                    Pontos
                  </p>

                  <p class="mt-2 text-3xl font-extrabold text-white">
                    <?= $jogadorDestaque['pontos'] ?>
                  </p>

                </div>


                <div class="rounded-xl border border-[#252a32] bg-[#0b0f14] p-4">

                  <p class="text-sm text-gray-400">
                    Pontos por jogo
                  </p>

                  <p class="mt-2 text-3xl font-extrabold text-[#e50920]">
                    <?= number_format($jogadorDestaque['pontos_por_jogo'], 1, ',', '.') ?>
                  </p>

                </div>

              </div>

            </div>

          </div>

        </article>

      <?php else: ?>

        <p class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 text-gray-400">
          Não foi possível encontrar os dados do jogador.
        </p>

      <?php endif; ?>

    </section>

  </main>


  <!-- RODAPÉ -->
  <footer class="border-t border-[#252a32] bg-[#0b0f14]">

    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 sm:px-6 md:flex-row">

      <h2 class="text-xl font-extrabold text-[#e50920]">
        BasketHub
      </h2>

      <p class="text-center text-sm text-gray-500">
        Acompanha a Académica Efapel na Proliga.
      </p>

    </div>

    <div class="border-t border-[#252a32] px-4 py-4">

      <p class="text-center text-sm text-gray-500">
        © 2026 BasketHub. Todos os direitos reservados.
      </p>

    </div>

  </footer>

</body>

</html>
<?php
require __DIR__ . '/db/ligacao.php';
$stmt = $db->query('SELECT id, nome, numero, imagem, posicao FROM jogadores ORDER BY numero');
$jogadores = $stmt->fetchAll();
//print_r($jogadores)
//echo count($jogadores);
?>

<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BasketHub | Equipa</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

  <!-- CABEÇALHO -->
  <?php
  $paginaAtiva = 'equipa';
  include __DIR__ . '/includes/cabecalho.php';
  ?>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:py-12">

    <!-- APRESENTAÇÃO DA EQUIPA -->
    <section class="mb-12 rounded-2xl border border-[#252a32] bg-[#151a21] p-6 sm:p-10">

      <p class="mb-4 text-sm font-bold tracking-widest text-[#e50920]">
        PROLIGA BETCLIC
      </p>

      <h1 class="mb-5 text-3xl font-extrabold sm:text-4xl md:text-5xl">
        Académica Efapel
        <span class="text-[#e50920]">de Coimbra</span>
      </h1>

      <p class="max-w-3xl leading-relaxed text-gray-300">
        A Académica representa a cidade de Coimbra no basquetebol português.
        Nesta página podes acompanhar a equipa, conhecer os seus jogadores e
        consultar as respetivas estatísticas.
      </p>

      <!-- INFORMAÇÕES DO CLUBE -->
      <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-[#252a32] bg-[#0b0f14] p-4">
          <p class="text-sm text-gray-400">Clube</p>
          <p class="mt-2 font-bold text-white">Académica</p>
        </div>

        <div class="rounded-xl border border-[#252a32] bg-[#0b0f14] p-4">
          <p class="text-sm text-gray-400">Cidade</p>
          <p class="mt-2 font-bold text-white">Coimbra</p>
        </div>

        <div class="rounded-xl border border-[#252a32] bg-[#0b0f14] p-4">
          <p class="text-sm text-gray-400">Competição</p>
          <p class="mt-2 font-bold text-white">Proliga</p>
        </div>

      </div>
    </section>


    <!-- PLANTEL -->
    <section class="mb-14">

      <div class="mb-8">

        <h2 class="text-2xl font-bold sm:text-3xl">
          Plantel da Académica
        </h2>

        <p class="mt-2 text-sm text-gray-400">
          Conhece os jogadores que representam a equipa na temporada
          2026/2027.
        </p>

      </div>


      <!-- GRELHA RESPONSIVA DOS JOGADORES -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

        <?php foreach ($jogadores as $jogador): ?>

          <!-- CARTÃO DO JOGADOR -->
          <article class="overflow-hidden rounded-xl border border-[#252a32] bg-[#151a21] transition hover:border-[#e50920]">

            <!-- FOTOGRAFIA -->
            <div class="flex h-72 items-center justify-center overflow-hidden bg-[#0b0f14] p-4">

              <img
                src="<?= $jogador['imagem'] ?>"
                alt="nome do jogador = <?= $jogador['nome'] ?>"
                loading="lazy"
                class="h-full w-full object-contain" />

            </div>


            <!-- INFORMAÇÕES DO JOGADOR -->
            <div class="p-5">

              <div class="mb-3 flex items-center justify-between gap-3">

                <p class="text-xs font-bold tracking-wider text-[#e50920]">
                  ACADÉMICA EFAPEL
                </p>

                <span class="rounded-full bg-[#e50920]/15 px-3 py-1 text-sm font-bold text-red-400">
                  #<?= $jogador['numero'] ?>
                </span>

              </div>

              <h3 class="text-xl font-bold text-white">
                <?= $jogador['nome'] ?>
              </h3>

              <p class="mt-2 text-sm text-gray-400">
                <?= $jogador['posicao'] ?>
              </p>

              <a
                href="jogador.php?id=<?= $jogador['id'] ?>"
                class="mt-5 inline-block font-bold text-[#e50920] transition hover:text-white">
                Ver estatísticas do jogador →
              </a>

            </div>

          </article>

        <?php endforeach ?>

        <?php if (empty($jogadores)): ?>

          <p class="rounded-xl border border-[#252a32] bg-[#151a21] p-5 text-gray-400">
            Não existem jogadores registados na base de dados.
          </p>

        <?php endif ?>

      </div>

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
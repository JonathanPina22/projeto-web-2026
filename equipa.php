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

<!-- CORPO DA PÁGINA: fundo preto e texto branco como base visual do site. -->

<body class="bg-black text-white">
  <!-- CABEÇALHO: contém o logótipo e o menu de navegação. -->
  <header class="bg-gray-900 p-4">
    <!-- Container centralizado; passa de coluna para linha em ecrãs médios (md). -->
    <div
      class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 md:flex-row">
      <div class="flex items-center gap-2">
        <img src="logo web.png" alt="Logo BasketHub" class="h-10 w-10" />

        <a href="index.php" class="text-2xl font-bold text-red-600">
          BasketHub
        </a>
      </div>

      <nav
        class="flex flex-wrap justify-center gap-x-5 gap-y-3 text-sm sm:text-base">
        <a href="index.php" class="hover:text-red-600">Início</a>
        <a href="jogos.php" class="hover:text-red-600">Jogos</a>
        <a href="classificacao.php" class="hover:text-red-600">
          Classificação
        </a>
        <a href="equipa.php" class="text-red-600">Equipa</a>
        <a href="noticias.php" class="hover:text-red-600">Notícias</a>
      </nav>
    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL: define a largura máxima e o espaçamento da página. -->
  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
    <!-- APRESENTAÇÃO DA EQUIPA: identifica o clube, a cidade e a competição. -->
    <section
      class="mb-10 rounded-xl border border-gray-700 bg-gray-900 p-6 sm:p-10">
      <p class="mb-3 font-bold text-red-600">PROLIGA BETCLIC</p>

      <h2 class="mb-4 text-3xl font-bold sm:text-4xl">
        Académica Efapel de Coimbra
      </h2>

      <p class="max-w-3xl leading-relaxed text-gray-400">
        A Académica representa a cidade de Coimbra no basquetebol português.
        Nesta página podes acompanhar a equipa, conhecer os seus jogadores e
        consultar as respetivas estatísticas.
      </p>

      <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-gray-700 p-4">
          <p class="text-sm text-gray-400">Clube</p>
          <p class="mt-2 font-bold">Académica</p>
        </div>

        <div class="rounded-lg border border-gray-700 p-4">
          <p class="text-sm text-gray-400">Cidade</p>
          <p class="mt-2 font-bold">Coimbra</p>
        </div>

        <div class="rounded-lg border border-gray-700 p-4">
          <p class="text-sm text-gray-400">Competição</p>
          <p class="mt-2 font-bold">Proliga</p>
        </div>
      </div>
    </section>

    <!-- PLANTEL: cartões individuais ordenados pelo número da camisola. -->
    <section class="mb-12">
      <div class="mb-6">
        <h2 class="text-2xl font-bold">Plantel da Académica</h2>

        <p class="mt-2 text-sm text-gray-400">
          Conhece os jogadores que representam a equipa na temporada
          2026/2027.
        </p>
      </div>

      <!-- Grelha responsiva: uma coluna em telemóvel, duas em tablet e três em ecrãs grandes. -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <?php foreach ($jogadores as $jogador): ?>
          <article class="rounded-lg border border-gray-700 bg-gray-900 p-5">
            <div class="mb-4 overflow-hidden rounded-lg bg-gray-800">
              <img
                src="<?= $jogador['imagem'] ?>"
                alt="nome do jogador = <?= $jogador['nome'] ?>"
                class="h-64 w-full object-contain" />
            </div>

            <h3 class="text-lg font-bold"><?= $jogador['nome'] ?></h3>
            <p class="mt-1 text-sm text-red-600">Camisola n.º <?= $jogador['numero'] ?></p>
            <p class="mt-3 text-sm text-gray-400"><?= $jogador['posicao'] ?></p>
            <a
              href="jogador.php?id=<?= $jogador['id'] ?>"
              target="_blank"
              class="mt-4 inline-block font-bold text-red-600 hover:text-white">
              Ver estatísticas do jogador →
            </a>
          </article>
        <?php endforeach ?>

      </div>
    </section>
  </main>

  <!-- RODAPÉ: apresenta a identificação do website e a temática. -->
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
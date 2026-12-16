<?php

require __DIR__ . '/db/ligacao.php';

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

<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Baskethub</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<!-- CORPO DA PÁGINA: -->

<body class="bg-black text-white">
  <!-- CABEÇALHO-->
  <header class="bg-gray-900 p-4">
    <div
      class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 md:flex-row">

      <a href="index.php" class="flex items-center gap-2">
        <img src="logo web.png" alt="Logo BasketHub" class="h-10 w-10" />

        <span class="text-2xl font-bold text-red-600"> BasketHub </span>
      </a>

      <!-- MENU DE NAVEGAÇÃO -->

      <nav
        class="flex flex-wrap justify-center items-center gap-x-4 gap-y-2 text-sm sm:text-base">

        <a href="index.php" class="hover:text-red-600">Início</a>
        <a href="jogos.php" class="hover:text-red-600">Jogos</a>
        <a href="classificacao.php" class="hover:text-red-600">Classificação</a>
        <a href="equipa.php" class="hover:text-red-600">Equipa</a>
        <a href="noticias.php" class="hover:text-red-600">Notícias</a>

        <a
          href="admin/entrar.php"
          class="rounded-md bg-red-600 px-4 py-2 font-bold text-white transition hover:bg-red-700">
          Entrar
        </a>

      </nav>

    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL: limita a largura e aplica espaçamento lateral e vertical responsivo. -->
  <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
    <!-- DESTAQUE INICIAL: apresenta a competição, o título e o acesso aos jogos. -->
    <section
      class="rounded-xl border border-gray-700 bg-gray-900 p-5 sm:p-8 md:p-10">
      <p class="mb-4 font-bold text-red-600">PROLIGA</p>

      <h2 class="mb-4 text-3xl sm:text-4xl md:text-5xl font-bold">
        Proliga: Acompanha a Académica Efapel de Coimbra.
      </h2>

      <p class="mb-6 text-gray-100">
        Acompanha os resultados, as equipas e as notícias da Proliga.
      </p>

      <a
        href="jogos.php"
        class="rounded-md bg-red-600 px-5 py-3 font-bold text-white">
        EXPLORAR JOGOS →
      </a>
    </section>

    <section id="jogos" class="mt-10">
      <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">Jogos em destaque</h2>

        <a href="jogos.php" class="text-red-600 hover:text-white">
          Ver todos os jogos →
        </a>
      </div>

      <!-- Grelha responsiva dos jogos -->
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

        <?php foreach ($jogosRealizados as $jogo): ?>
          <div class="rounded-lg border border-gray-700 bg-gray-900 p-5">
            <p class="mb-4 text-sm text-red-600">PROLIGA</p>

            <h3 class="mb-2 font-bold">
              <?= htmlspecialchars($jogo['equipa_casa']) ?>
            </h3>

            <p class="mb-4 text-gray-400">
              <?= $jogo['pontos_casa'] ?> - <?= $jogo['pontos_fora'] ?>
            </p>

            <h3 class="font-bold">
              <?= htmlspecialchars($jogo['equipa_fora']) ?>
            </h3>

            <p class="mt-4 text-sm text-gray-400">
              <?= htmlspecialchars($jogo['data']) ?> · Realizado
            </p>
          </div>
        <?php endforeach; ?>


        <?php foreach ($jogosFuturos as $jogo): ?>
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
              <?= htmlspecialchars($jogo['data']) ?> · Por disputar
            </p>
          </div>
        <?php endforeach; ?>

      </div>

    </section>

    <!-- NOTÍCIAS: apresenta os destaques informativos em cartões. -->
    <section id="noticias" class="mt-10">
      <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">Últimas notícias</h2>

        <a href="noticias.php" class="text-red-600 hover:text-white">
          Ver todas as notícias →
        </a>
      </div>
      <!-- Os cartões ficam empilhados em telemóveis e lado a lado em ecrãs médios. -->
      <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <!-- Primeira notícia: Académica -->
        <article class="rounded-lg border border-gray-700 bg-gray-900 p-5">
          <p class="mb-3 text-sm font-bold text-red-600">ACADÉMICA</p>

          <h3 class="mb-3 text-xl font-bold">
            Académica perde frente ao Galitos
          </h3>

          <p class="text-gray-400">
            A Académica Efapel perdeu por 98-80 frente ao Galitos HELIFLEX, na
            sexta jornada da Proliga.
          </p>
        </article>

        <!-- Segunda notícia: Proliga -->
        <article class="rounded-lg border border-gray-700 bg-gray-900 p-5">
          <p class="mb-3 text-sm font-bold text-red-600">PROLIGA</p>

          <h3 class="mb-3 text-xl font-bold">
            Sangalhos e Galitos lideram a Proliga
          </h3>

          <p class="text-gray-400">
            As duas equipas encontram-se empatadas no topo da classificação,
            ambas com cinco vitórias em seis jogos.
          </p>
        </article>

        <!-- Terceira notícia: Basquetebol -->
        <article class="rounded-lg border border-gray-700 bg-gray-900 p-5">
          <p class="mb-3 text-sm font-bold text-red-600">BASQUETEBOL</p>

          <h3 class="mb-3 text-xl font-bold">
            Portugal inicia qualificação para o EuroBasket 2027
          </h3>

          <p class="text-gray-400">
            A Seleção Nacional Feminina iniciou a segunda fase de qualificação
            para o Campeonato da Europa de 2027.
          </p>
        </article>
      </div>
    </section>
    <!-- JOGADOR EM DESTAQUE: área reservada à apresentação de um jogador da equipa. -->
    <section class="mt-10 mb-10">
      <h2 class="mb-6 text-2xl font-bold">Jogador em destaque</h2>

      <?php if ($jogadorDestaque): ?>

        <div class="rounded-lg border border-gray-700 bg-gray-900 p-6">

          <img
            src="<?= htmlspecialchars($jogadorDestaque['imagem']) ?>"
            alt="Fotografia de <?= htmlspecialchars($jogadorDestaque['nome']) ?>"
            class="mb-5 h-48 w-48 rounded-xl object-cover" />

          <p class="mb-2 text-sm font-bold text-red-600">ACADÉMICA EFAPEL</p>

          <h3 class="mb-3 text-2xl font-bold">
            <?= htmlspecialchars($jogadorDestaque['nome']); ?>
          </h3>

          <p class="mb-6 text-gray-400">
            Um dos principais destaques ofensivos da Académica na Proliga.
          </p>

          <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-lg border border-gray-700 p-4">
              <p class="text-sm text-gray-400">Jogos</p>
              <p class="mt-2 text-2xl font-bold"><?= $jogadorDestaque['jogos'] ?></p>
            </div>

            <div class="rounded-lg border border-gray-700 p-4">
              <p class="text-sm text-gray-400">Pontos</p>
              <p class="mt-2 text-2xl font-bold"><?= $jogadorDestaque['pontos'] ?></p>
            </div>

            <div class="rounded-lg border border-gray-700 p-4">
              <p class="text-sm text-gray-400">Pontos por jogo</p>
              <p class="mt-2 text-2xl font-bold">
                <?= number_format($jogadorDestaque['pontos_por_jogo'], 1, ',', '.') ?>
              </p>
            </div>
          </div>
        </div>

      <?php else: ?>
        <p class="text-gray-400">
          Não foi possível encontrar os dados do jogador.
        </p>
      <?php endif; ?>
    </section>
  </main>
  <footer class="border-t border-gray-700 bg-gray-900 p-6">
    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
      <h2 class="text-xl font-bold text-red-600">BasketHub</h2>
    </div>

    <p class="mt-6 text-center text-sm text-gray-500">2026 BasketHub</p>
  </footer>
</body>

</html>
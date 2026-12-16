<?php

// Ligar à base de dados
require __DIR__ . '/db/ligacao.php';

// Consultar a notícia principal
$sqlDestaque = "
    SELECT *
    FROM noticias
    WHERE destaque = 1
    ORDER BY data_publicacao DESC
    LIMIT 1
";

$noticiaDestaque = $db->query($sqlDestaque)->fetch();

// Consultar as restantes notícias
$sqlNoticias = "
    SELECT *
    FROM noticias
    WHERE destaque = 0
    ORDER BY data_publicacao DESC
";

$noticias = $db->query($sqlNoticias)->fetchAll();

// Função para apresentar a data no formato português
function formatarData($data)
{
  return date('d/m/Y', strtotime($data));
}

?>

<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Notícias | BasketHub</title>

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-black text-white">
  <!-- Cabeçalho -->
  <header class="border-b border-gray-800 bg-[#111827] p-4">
    <div class="mx-auto flex max-w-7xl items-center justify-between">
      <!-- LOGO E NOME -->
      <a href="index.php" class="flex items-center gap-2">
        <img src="logo web.png" alt="Logo BasketHub" class="h-10 w-10" />

        <span class="text-2xl font-bold text-red-600"> BasketHub </span>
      </a>

      <nav class="flex flex-wrap gap-4 text-sm">
        <a href="index.php" class="hover:text-red-600">Início</a>
        <a href="jogos.php" class="hover:text-red-600">Jogos</a>
        <a href="classificacao.php" class="hover:text-red-600">Classificação</a>
        <a href="equipa.php" class="hover:text-red-600">Equipa</a>
        <a href="noticias.php" class="text-red-600">Notícias</a>
      </nav>
    </div>
  </header>

  <!-- Conteúdo principal -->
  <main class="mx-auto max-w-7xl px-4 py-10">
    <!-- Título da página -->
    <section class="mb-10">
      <p
        class="mb-2 text-sm font-bold uppercase tracking-widest text-red-600">
        BasketHub | Atualidade
      </p>

      <h2 class="mb-3 text-4xl font-bold">Últimas Notícias</h2>

      <p class="max-w-2xl text-gray-400">
        Fica a par das últimas novidades da ProLiga Betclic e da Académica
        Efapel.
      </p>
    </section>

    <!-- Notícia principal -->
    <section class="mb-10">

      <article class="rounded-xl border border-gray-800 bg-[#111827] p-6 sm:p-8">

        <?php if ($noticiaDestaque): ?>

          <p class="mb-3 text-sm font-bold uppercase text-red-600">
            <?= htmlspecialchars($noticiaDestaque['categoria']) ?>
          </p>

          <h3 class="mb-4 text-2xl font-bold sm:text-3xl">
            <?= htmlspecialchars($noticiaDestaque['titulo']) ?>
          </h3>

          <p class="mb-5 leading-relaxed text-gray-400">
            <?= htmlspecialchars($noticiaDestaque['resumo']) ?>
          </p>

          <p class="text-sm text-gray-500">
            <?= formatarData($noticiaDestaque['data_publicacao']) ?>
          </p>

        <?php else: ?>

          <p class="text-gray-400">Não existem notícias em destaque.</p>

        <?php endif; ?>

      </article>

    </section>

    <!-- Notícias secundárias -->
    <section>
      <h2 class="mb-6 text-2xl font-bold">Mais Notícias</h2>


      <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

        <?php foreach ($noticias as $noticia): ?>

          <article class="rounded-xl border border-gray-700 bg-[#0b0f14] p-5">

            <p class="mb-3 text-sm font-bold text-red-600">
              <?= htmlspecialchars($noticia['categoria']) ?>
            </p>

            <h3 class="mb-3 text-xl font-bold">
              <?= htmlspecialchars($noticia['titulo']) ?>
            </h3>

            <p class="mb-4 text-sm leading-relaxed text-gray-400">
              <?= htmlspecialchars($noticia['resumo']) ?>
            </p>

            <p class="text-xs text-gray-500">
              <?= formatarData($noticia['data_publicacao']) ?>
            </p>

          </article>

        <?php endforeach; ?>

      </div>

    </section>
  </main>

  <!-- Rodapé -->
  <footer
    class="border-t border-gray-800 bg-[#0b0f14] p-6 text-center text-sm text-gray-400">
    <p>© 2026 BasketHub - Todos os direitos reservados.</p>
  </footer>
</body>

</html>
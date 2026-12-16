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
  <title>BasketHub | Notícias</title>

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

  <?php
  $paginaAtiva = 'noticias';
  include __DIR__ . '/includes/cabecalho.php';
  ?>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">

    <!-- INTRODUÇÃO DA PÁGINA -->
    <section class="mb-10 rounded-xl border border-[#252a32] bg-[#151a21] p-6 sm:p-8">

      <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#e50920]">
        BasketHub | Atualidade
      </p>

      <h1 class="text-3xl font-bold sm:text-4xl">
        Últimas Notícias
      </h1>

      <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
        Fica a par das últimas novidades da Proliga Betclic
        e da Académica Efapel.
      </p>

    </section>

    <!-- NOTÍCIA PRINCIPAL -->
    <section class="mb-12">

      <div class="mb-6">
        <p class="mb-2 text-sm font-bold uppercase tracking-widest text-[#e50920]">
          Em destaque
        </p>

        <h2 class="text-2xl font-bold sm:text-3xl">
          Notícia principal
        </h2>
      </div>

      <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-6 transition hover:border-[#e50920] sm:p-8">

        <?php if ($noticiaDestaque): ?>

          <p class="mb-4 inline-block rounded-full bg-[#e50920]/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#e50920]">
            <?= htmlspecialchars($noticiaDestaque['categoria']) ?>
          </p>

          <h3 class="mb-4 text-2xl font-bold leading-tight sm:text-3xl">
            <?= htmlspecialchars($noticiaDestaque['titulo']) ?>
          </h3>

          <p class="max-w-4xl text-sm leading-relaxed text-gray-400 sm:text-base">
            <?= htmlspecialchars($noticiaDestaque['resumo']) ?>
          </p>

          <div class="mt-6 border-t border-[#252a32] pt-4">
            <p class="text-sm text-gray-500">
              Publicado em
              <?= formatarData($noticiaDestaque['data_publicacao']) ?>
            </p>
          </div>

        <?php else: ?>

          <p class="text-gray-400">
            Não existem notícias em destaque.
          </p>

        <?php endif; ?>

      </article>

    </section>

    <!-- NOTÍCIAS SECUNDÁRIAS -->
    <section>

      <div class="mb-6">
        <p class="mb-2 text-sm font-bold uppercase tracking-widest text-[#e50920]">
          Atualidade
        </p>

        <h2 class="text-2xl font-bold sm:text-3xl">
          Mais Notícias
        </h2>

        <p class="mt-2 text-sm text-gray-400">
          Descobre as restantes notícias da competição.
        </p>
      </div>

      <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

        <?php foreach ($noticias as $noticia): ?>

          <article class="flex flex-col rounded-xl border border-[#252a32] bg-[#151a21] p-5 transition hover:-translate-y-1 hover:border-[#e50920]">

            <p class="mb-4">
              <span class="rounded-full bg-[#e50920]/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#e50920]">
                <?= htmlspecialchars($noticia['categoria']) ?>
              </span>
            </p>

            <h3 class="mb-3 text-xl font-bold leading-snug">
              <?= htmlspecialchars($noticia['titulo']) ?>
            </h3>

            <p class="flex-1 text-sm leading-relaxed text-gray-400">
              <?= htmlspecialchars($noticia['resumo']) ?>
            </p>

            <div class="mt-5 border-t border-[#252a32] pt-4">
              <p class="text-xs text-gray-500">
                <?= formatarData($noticia['data_publicacao']) ?>
              </p>
            </div>

          </article>

        <?php endforeach; ?>

        <?php if (empty($noticias)): ?>

          <div class="rounded-xl border border-[#252a32] bg-[#151a21] p-6 md:col-span-2 lg:col-span-3">
            <p class="text-center text-gray-400">
              Ainda não existem outras notícias disponíveis.
            </p>
          </div>

        <?php endif; ?>

      </div>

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
      © 2026 BasketHub - Todos os direitos reservados.
    </p>

  </footer>

</body>

</html>
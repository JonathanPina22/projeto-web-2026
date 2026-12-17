<?php

// Verificar se o administrador tem sessão iniciada
require __DIR__ . "/inc/so-admin.php";

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel de Administração | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

    <!-- CABEÇALHO -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-4 sm:p-5">

        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">

            <!-- LOGÓTIPO -->
            <a href="../index.php"
                class="text-xl font-bold text-[#e50920] transition hover:text-red-400 sm:text-2xl">
                BasketHub
            </a>

            <!-- TERMINAR SESSÃO -->
            <a
                href="logout.php"
                class="rounded-lg border border-[#e50920] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#e50920]">
                Terminar sessão
            </a>

        </div>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">

        <!-- INTRODUÇÃO -->
        <section class="mb-10 rounded-xl border border-[#252a32] bg-[#151a21] p-6 sm:p-8">

            <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#e50920]">
                Área reservada
            </p>

            <h1 class="text-3xl font-bold sm:text-4xl">
                Painel de Administração
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Bem-vindo à área de gestão do BasketHub.
                Aqui podes gerir os dados da equipa e acompanhar
                a informação da competição.
            </p>

        </section>

        <!-- OPÇÕES DE ADMINISTRAÇÃO -->
        <section>

            <div class="mb-6">
                <h2 class="text-2xl font-bold">
                    Gestão do website
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Seleciona uma das áreas que pretendes gerir.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <!-- GESTÃO DE JOGOS -->
                <article class="group rounded-xl border border-[#252a32] bg-[#151a21] p-6 transition hover:-translate-y-1 hover:border-[#e50920] sm:p-8">

                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-[#e50920]/10">
                        <span class="text-2xl font-bold text-[#e50920]">
                            J
                        </span>
                    </div>

                    <h3 class="mb-3 text-xl font-bold">
                        Gestão de Jogos
                    </h3>

                    <p class="mb-7 text-sm leading-relaxed text-gray-400">
                        Consulta e edita os jogos da Académica, incluindo
                        datas, horários e resultados.
                    </p>

                    <a
                        href="jogos.php"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#e50920] px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                        Gerir jogos
                        <span aria-hidden="true">→</span>
                    </a>

                </article>

                <!-- GESTÃO DE JOGADORES -->
                <article class="group rounded-xl border border-[#252a32] bg-[#151a21] p-6 transition hover:-translate-y-1 hover:border-[#e50920] sm:p-8">

                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-[#e50920]/10">
                        <span class="text-2xl font-bold text-[#e50920]">
                            J
                        </span>
                    </div>

                    <h3 class="mb-3 text-xl font-bold">
                        Gestão de Jogadores
                    </h3>

                    <p class="mb-7 text-sm leading-relaxed text-gray-400">
                        Consulta e edita os perfis dos jogadores,
                        incluindo informações e estatísticas.
                    </p>

                    <a
                        href="jogadores.php"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#e50920] px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                        Gerir jogadores
                        <span aria-hidden="true">→</span>
                    </a>

                </article>

                <!-- GESTÃO DE NOTÍCIAS -->
                <article class="group rounded-xl border border-[#252a32] bg-[#151a21] p-6 transition hover:-translate-y-1 hover:border-[#e50920] sm:p-8">

                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-[#e50920]/10">
                        <span class="text-2xl font-bold text-[#e50920]">
                            N
                        </span>
                    </div>

                    <h3 class="mb-3 text-xl font-bold">
                        Gestão de Notícias
                    </h3>

                    <p class="mb-7 text-sm leading-relaxed text-gray-400">
                        Consulta, adiciona, edita e elimina as notícias do BasketHub.
                    </p>

                    <a
                        href="noticias.php"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#e50920] px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">

                        Gerir notícias
                        <span aria-hidden="true">→</span>

                    </a>

                </article>

            </div>

        </section>

        <!-- INFORMAÇÃO ADICIONAL -->
        <section class="mt-10 rounded-xl border border-[#252a32] bg-[#151a21] p-5">

            <p class="text-sm text-gray-400">
                <span class="font-semibold text-white">BasketHub</span>
                — Área de administração do website.
            </p>

        </section>

    </main>

</body>

</html>
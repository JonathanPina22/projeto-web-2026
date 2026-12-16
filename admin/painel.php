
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

<body class="min-h-screen bg-[#0b0f14] text-white">

    <!-- Cabeçalho -->
    <header class="border-b border-[#252a32] bg-[#151a21] p-5">

        <div class="mx-auto flex max-w-6xl items-center justify-between">

            <h1 class="text-2xl font-bold text-[#e50920]">
                BasketHub
            </h1>

            <a
                 href="logout.php"
                 class="rounded-lg bg-[#e50920] px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
            >
                Terminar sessão
            </a>

        </div>

    </header>

    <!-- Conteúdo principal -->
    <main class="mx-auto max-w-6xl p-6 sm:p-10">

        <section class="mb-10">

            <h2 class="mb-2 text-3xl font-bold">
                Painel de Administração
            </h2>

            <p class="text-gray-400">
                Bem-vindo à área de gestão do BasketHub.
                Aqui podes gerir os dados da equipa e da competição.
            </p>

        </section>

        <!-- Opções de administração -->
        <section class="grid grid-cols-1 gap-6 md:grid-cols-2">

            <!-- Gestão de jogos -->
            <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-6">

                <h3 class="mb-3 text-xl font-bold text-[#e50920]">
                    Gestão de Jogos
                </h3>

                <p class="mb-6 text-gray-400">
                    Consulta e edita os jogos da Académica, incluindo
                    datas, horários e resultados.
                </p>

                <a
                    href="jogos.php"
                    class="inline-block rounded-lg bg-[#e50920] px-5 py-3 font-semibold text-white hover:bg-red-700"
                >
                    Gerir jogos
                </a>

            </article>

            <!-- Gestão de jogadores -->
            <article class="rounded-xl border border-[#252a32] bg-[#151a21] p-6">

                <h3 class="mb-3 text-xl font-bold text-[#e50920]">
                    Gestão de Jogadores
                </h3>

                <p class="mb-6 text-gray-400">
                    Consulta e edita os perfis dos jogadores,
                    incluindo informações e estatísticas.
                </p>

                <a
                    href="jogadores.php"
                    class="inline-block rounded-lg bg-[#e50920] px-5 py-3 font-semibold text-white hover:bg-red-700"
                >
                    Gerir jogadores
                </a>

            </article>

        </section>

    </main>

</body>
</html>

<?php
// Identifica a página atual para destacar o respetivo link.
$paginaAtiva = $paginaAtiva ?? '';
?>

<!-- CABEÇALHO PRINCIPAL -->
<header class="border-b border-[#252a32] bg-[#0b0f14]">

    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between">

        <!-- LOGÓTIPO E BOTÃO ENTRAR -->
        <div class="flex items-center justify-between">

            <a href="index.php" class="flex items-center gap-3">

                <img
                    src="logo web.png"
                    alt="BasketHub - Página inicial"
                    width="40"
                    height="40"
                    class="h-10 w-10">

                <span class="text-2xl font-bold text-[#e50920]">
                    BasketHub
                </span>

            </a>

            <!-- BOTÃO ENTRAR: VISÍVEL EM TELEMÓVEIS -->
            <a
                href="admin/entrar.php"
                class="rounded-md bg-[#e50920] px-4 py-2 font-bold text-white transition hover:bg-red-700 md:hidden">
                Entrar
            </a>

        </div>


        <!-- MENU DE NAVEGAÇÃO -->
        <nav aria-label="Navegação principal">

            <ul class="flex flex-wrap items-center justify-center gap-x-5 gap-y-3 text-sm sm:text-base">

                <li>
                    <a
                        href="index.php"
                        <?= $paginaAtiva === 'inicio' ? 'aria-current="page"' : '' ?>
                        class="<?= $paginaAtiva === 'inicio' ? 'border-b-2 border-[#e50920] font-bold text-[#e50920]' : 'text-gray-300 hover:text-[#e50920]' ?> py-2 transition">
                        Início
                    </a>
                </li>

                <li>
                    <a
                        href="jogos.php"
                        <?= $paginaAtiva === 'jogos' ? 'aria-current="page"' : '' ?>
                        class="<?= $paginaAtiva === 'jogos' ? 'border-b-2 border-[#e50920] font-bold text-[#e50920]' : 'text-gray-300 hover:text-[#e50920]' ?> py-2 transition">
                        Jogos
                    </a>
                </li>

                <li>
                    <a
                        href="classificacao.php"
                        <?= $paginaAtiva === 'classificacao' ? 'aria-current="page"' : '' ?>
                        class="<?= $paginaAtiva === 'classificacao' ? 'border-b-2 border-[#e50920] font-bold text-[#e50920]' : 'text-gray-300 hover:text-[#e50920]' ?> py-2 transition">
                        Classificação
                    </a>
                </li>

                <li>
                    <a
                        href="equipa.php"
                        <?= $paginaAtiva === 'equipa' ? 'aria-current="page"' : '' ?>
                        class="<?= $paginaAtiva === 'equipa' ? 'border-b-2 border-[#e50920] font-bold text-[#e50920]' : 'text-gray-300 hover:text-[#e50920]' ?> py-2 transition">
                        Equipa
                    </a>
                </li>

                <li>
                    <a
                        href="noticias.php"
                        <?= $paginaAtiva === 'noticias' ? 'aria-current="page"' : '' ?>
                        class="<?= $paginaAtiva === 'noticias' ? 'border-b-2 border-[#e50920] font-bold text-[#e50920]' : 'text-gray-300 hover:text-[#e50920]' ?> py-2 transition">
                        Notícias
                    </a>
                </li>

                <!-- BOTÃO ENTRAR: VISÍVEL EM DESKTOP -->
                <li class="hidden md:block">
                    <a
                        href="admin/entrar.php"
                        class="inline-block rounded-md bg-[#e50920] px-4 py-2 font-bold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        Entrar
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</header>
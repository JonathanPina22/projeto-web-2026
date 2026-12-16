<?php

// Carregar as configurações e iniciar a sessão
require __DIR__ . "/config.php";
require __DIR__ . "/inc/sessao.php";

// Verificar se existe um código pendente
if (!isset($_SESSION["codigo_admin"])) {
    header("Location: entrar.php");
    exit;
}

// Variável para mensagens
$erro = "";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verificar se o código ainda está dentro do prazo
    if (time() > $_SESSION["codigo_expira"]) {

        unset($_SESSION["codigo_admin"]);
        unset($_SESSION["codigo_expira"]);
        unset($_SESSION["tentativas"]);

        $erro = "O código expirou. Inicia sessão novamente.";
    } else {

        // Obter o código introduzido
        $codigo = trim($_POST["codigo"] ?? "");

        // Verificar o número de tentativas
        if ($_SESSION["tentativas"] <= 0) {

            unset($_SESSION["codigo_admin"]);
            unset($_SESSION["codigo_expira"]);
            unset($_SESSION["tentativas"]);

            $erro = "Excedeste o número de tentativas. Inicia sessão novamente.";
        } elseif (hash_equals($_SESSION["codigo_admin"], $codigo)) {

            // Autenticação concluída
            session_regenerate_id(true);

            $_SESSION["admin"] = true;

            unset($_SESSION["codigo_admin"]);
            unset($_SESSION["codigo_expira"]);
            unset($_SESSION["tentativas"]);

            header("Location: painel.php");
            exit;
        } else {

            // Reduzir uma tentativa
            $_SESSION["tentativas"]--;

            $erro = "Código incorreto. Tentativas restantes: " . $_SESSION["tentativas"];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] flex items-center justify-center p-4">

    <main class="w-full max-w-md rounded-xl border border-[#252a32] bg-[#151a21] p-8">

        <h1 class="mb-2 text-center text-3xl font-bold text-[#e50920]">
            BasketHub
        </h1>

        <h2 class="mb-4 text-center text-xl font-semibold text-white">
            Verificação em dois passos
        </h2>

        <p class="mb-6 text-center text-sm text-gray-400">
            Introduz o código de verificação de seis dígitos.
        </p>

        <?php if ($erro !== ""): ?>
            <p class="mb-4 rounded-lg bg-red-900/30 p-3 text-center text-red-400">
                <?= htmlspecialchars($erro) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_SESSION["codigo_admin"])): ?>
            <p class="mb-4 rounded-lg bg-blue-900/30 p-3 text-center text-blue-300">
                Código de demonstração:
                <strong><?= htmlspecialchars($_SESSION["codigo_admin"]) ?></strong>
            </p>
        <?php endif; ?>

        <form method="POST" action="verificar.php">

            <div class="mb-6">
                <label for="codigo" class="mb-2 block text-sm text-white">
                    Código de verificação
                </label>

                <input
                    type="text"
                    id="codigo"
                    name="codigo"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-center text-xl tracking-widest text-white"
                    placeholder="000000">
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-[#e50920] p-3 font-semibold text-white hover:bg-red-700">
                Verificar código
            </button>

        </form>

    </main>

</body>

</html>
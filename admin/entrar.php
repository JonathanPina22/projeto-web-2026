
<?php

// Carregar as configurações e iniciar a sessão
require __DIR__ . "/config.php";
require __DIR__ . "/inc/sessao.php";

// Se já tiver sessão iniciada, ir diretamente para o painel
if (!empty($_SESSION["admin"])) {
    header("Location: painel.php");
    exit;
}

// Variável para apresentar mensagens de erro
$erro = "";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Obter os dados do formulário
    $email = trim($_POST["email"] ?? "");
    $passe = $_POST["passe"] ?? "";

    // Validar o email e a palavra-passe
    if (
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $email === ADMIN_EMAIL &&
        password_verify($passe, ADMIN_PASSE)
    ) {

        // Gerar um código aleatório de 6 dígitos
        $_SESSION["codigo_admin"] = (string) random_int(100000, 999999);

        // Definir a validade do código: 5 minutos
        $_SESSION["codigo_expira"] = time() + 300;

        // Definir o número de tentativas disponíveis
        $_SESSION["tentativas"] = 3;

        // Encaminhar para a verificação em dois passos
        header("Location: verificar.php");
        exit;

    } else {
        $erro = "Email ou palavra-passe incorretos.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login de Administrador | BasketHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] flex items-center justify-center p-4">

    <main class="w-full max-w-md rounded-xl border border-[#252a32] bg-[#151a21] p-8">

        <h1 class="mb-2 text-center text-3xl font-bold text-[#e50920]">
            BasketHub
        </h1>

        <h2 class="mb-6 text-center text-xl font-semibold text-white">
            Área de Administração
        </h2>

        <?php if ($erro !== ""): ?>
            <p class="mb-4 rounded-lg bg-red-900/30 p-3 text-center text-red-400">
                <?= htmlspecialchars($erro) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="entrar.php">

            <div class="mb-4">
                <label for="email" class="mb-2 block text-sm text-white">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white"
                    placeholder="admin@baskethub.pt"
                >
            </div>

            <div class="mb-6">
                <label for="passe" class="mb-2 block text-sm text-white">
                    Palavra-passe
                </label>

                <input
                    type="password"
                    id="passe"
                    name="passe"
                    required
                    class="w-full rounded-lg border border-[#252a32] bg-[#0b0f14] p-3 text-white"
                    placeholder="Introduz a palavra-passe"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-[#e50920] p-3 font-semibold text-white hover:bg-red-700"
            >
                Entrar
            </button>

        </form>

    </main>

</body>
</html>

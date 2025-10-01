<?php
session_start();

// Variáveis para mensagens de erro
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe os dados do formulário
    $usuario = trim($_POST['username'] ?? '');
    $senha = trim($_POST['password'] ?? '');

    if ($usuario === '' || $senha === '') {
        $erro = "⚠️ Preencha usuário e senha para continuar!";
    } else {
        // Aqui você pode validar com seu banco de dados
        // Exemplo simples "fake" para teste:
        if ($usuario === 'admin' && $senha === '1234') {
            $_SESSION['usuario'] = $usuario;
            header('Location: ../admin.php');
            exit;
        } else {
            $erro = "❌ Matrícula ou senha incorretos!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Guristore ADM</title>
    <link rel="stylesheet" href="adm-login.css" />
</head>
<body>

    <div class="home-background"></div>

    <div class="login-wrapper">
        <div class="login-container">
            <img src="/site/img/logo.jpg" alt="Guri Store" />
            <h2>Login <span class="brand-name">Administrativo</span></h2>

            <?php if ($erro): ?>
                <div class="error-message" style="color: red; margin-bottom: 15px;">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form class="login-form" method="post" action="">
                <div class="input-group">
                    <label for="username">Matricula</label>
                    <input type="text" id="username" name="username" placeholder="Digite sua matricula" autocomplete="off" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" />
                </div>
                <div class="input-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="Digite sua senha" autocomplete="off" />
                </div>
                <button type="submit">Entrar</button>
            </form>
        </div>
    </div>

</body>
</html>

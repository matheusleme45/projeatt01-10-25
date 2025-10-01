<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Minha Loja</title>
    <link rel="stylesheet" href="contato.css">
</head>
<body>
    
    <header class="topo">
        <div class="logo">
            <img src="../site/img/logo.jpg" alt="logo da Loja">
        </div>
        <nav class="menu">
    <ul>
      <li><a href="../site/home/home.php">Home</a></li>
      <li><a href="/contato/contato.php">Ir para Contato</a></li>
      <li><a href="../admin/adm-login/adm-login.php">Admin</a></li>
    </ul>
        </nav>
    </header>

    
    <section class="contato-section">
        <h1>Fale Conosco</h1>
        <p>Preencha o formulário abaixo e entraremos em contato o mais rápido possível.</p>

        <form id="form-contato">
            <input type="text" id="nome" placeholder="Seu nome" required>
            <input type="email" id="email" placeholder="Seu e-mail" required>
            <textarea id="mensagem" placeholder="Sua mensagem" rows="5" required></textarea>
            <button type="submit">Enviar</button>
        </form>
    </section>

    
    <footer>
        <p>&copy; 2025 Minha Loja | Todos os direitos reservados.</p>
    </footer>

</body>
</html>

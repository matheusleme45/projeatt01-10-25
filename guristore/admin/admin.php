<?php
// incluir o arquivo de conexão com banco de dados
include_once 'conexao.php';

// Aqui você pode iniciar sessões, verificar se o usuário está logado etc.
// session_start();
// if (!isset($_SESSION['usuario'])) {
//     header('Location: adm-login.php');
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home/Admin - Loja</title>
    <link rel="stylesheet" href="admin.css">
    <!-- REMOVIDO: <link rel="stylesheet" href="adicionar_produto.php"> -->
    <!-- REMOVIDO: <link rel="stylesheet" href="conexao.php"> -->
</head>
<body>
  
    <header class="topo">
        <div class="logo">
            <img src="../site/img/logo.jpg" alt="logo da Loja">
        </div>
        <nav class="menu">
            <ul>
                <li><a href="../admin/admin.php">Home</a></li>
                <li><a href="../admin/estoque/estoque.php">Estoque</a></li>
                <li><a href="../site/home/home.php">Voltar a tela do cliente</a></li>
            </ul>
        </nav>
    </header>

    <section class="image-slider">
        <img src="../site/img/Promoção3.avif" alt="Promoção 1" class="slider-image">
        <img src="../site/img/promo2.avif" alt="Promoção 2" class="slider-image">
        <img src="../site/img/Promo1.avif" alt="Promoção 3" class="slider-image">
    </section>

    <section id="admin-panel">
        <h2>Painel Administrativo</h2>
        <form id="add-product-form" enctype="multipart/form-data" action="adicionar_produto.php" method="post">
            <input type="text" name="nome" placeholder="Nome do produto" required>
            <input type="number" name="preco" placeholder="Preço" step="0.01" required>
            <select name="categoria" required>
                <option value="">Selecione a Categoria</option>
                <option value="masculinas">Masculinas</option>
                <option value="femininas">Femininas</option>
                <option value="infantis">Infantis</option>
            </select>
            <input type="file" name="foto" accept="image/*" required>
            <button type="submit" id="btn-adicionar">Adicionar Produto</button>
        </form>
    </section>

    <script src="admin.js"></script>
</body>
</html>

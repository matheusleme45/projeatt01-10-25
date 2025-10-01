<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Guri Store - Admin Estoque</title>
    <link rel="stylesheet" href="estoque.css">
</head>
<body>
 <header class="topo">

  <div class="logo">
    <img id= "logoTopo" src="/site/img/logo.jpg" alt="logo da Loja">
  </div>


  <nav class="menu">
    <ul>
      <li><a href="../../site/home/home.php">Home</a></li>
      <li><a href="../estoque/estoque.php">Estoque</a></li>
      <li><a href="../../site/home/home.php">Voltar a tela do cliente</a></li>
    </ul>
  </nav>

</header>
      
           </div>
    <div class="center">
         <img id="logoEstoque" src="/site/img/logo.jpg" alt="Logo Guri Store">
    </div> 
        <h1> Controle de Estoque </h1>
        
            <div class="form-container">
                <input type="text" id="nomeProduto" placeholder="Nome da peça" autocomplete="off">
                <input type="number" id="quantidadeProduto"placeholder="Quantidade" autocomplete="off">
                <button onclick="adicionarProduto()">Adicionar</button>
                <input type="text" id="buscarProduto" placeholder="🔍 Buscar..." onkeyup="filtrarEstoque()" autocomplete="off">
                <button onclick="filtrarEstoque()">Buscar</button>
            </div>
            <div id="mensagem" class="mensagem"></div>
            <div class="caixaEstoque">
                <h2>Estoque Atual</h2>
                <ul id="listaEstoque"></ul>
            </div>
            
    
            
            <div id="caixaEditar" class="caixa">
                <h3>Editar Produto</h3>
                <input type="text" id="caixaNome" placeholder="Nome do produto">
                <input type="number" id="caixaQuantidade" placeholder="Quantidade">
             <div class="botoesCaixa">
                <button type="button" onclick="salvarEdicaoCaixa()">Salvar</button>
                <button type="button" onclick="fecharCaixa('caixaEditar')">Cancelar</button>   
          </div>
         </div>

            <div id="caixaExcluir" class="caixa">
                <h3>Excluir Produto?</h3>
                <div class="botoesCaixa">
                <button onclick="confirmarExclusaoCaixa()">Sim</button>
                <button onclick="fecharCaixa('caixaExcluir')">Cancelar</button>
            </div>
         
        

    <footer>
        <p>&copy; 2025 Minha Loja | Todos os direitos reservados.</p>
    </footer>

    <script src="home.js"></script>
    <script src="estoque.js"></script>
</body>
</html>

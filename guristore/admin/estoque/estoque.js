let estoque = [];
let indexEditando = null;
let indexExcluindo = null;

function adicionarProduto() {
    let nome = document.getElementById("nomeProduto").value.trim();
    let quantidade = parseInt(document.getElementById("quantidadeProduto").value);

    if (nome !== "" && quantidade > 0) {
        estoque.push({ nome, quantidade });
        document.getElementById("nomeProduto").value = "";
        document.getElementById("quantidadeProduto").value = "";
        atualizarLista();
        mostrarMensagem("✅ Produto adicionado com sucesso!");
    } else {
        mostrarMensagem("⚠️ Preencha os campos corretamente!", true);
    }
}

function atualizarLista() {
    let lista = document.getElementById("listaEstoque");
    lista.innerHTML = "";

    estoque.forEach((item, index) => {
        let li = document.createElement("li");
        li.textContent = `${item.nome} - ${item.quantidade} unidades`;

        // Botão Editar → abre caixinha
        let btnEditar = document.createElement("button");
        btnEditar.textContent = "Editar";
        btnEditar.onclick = () => {
            indexEditando = index;
            document.getElementById("caixaNome").value = item.nome;
            document.getElementById("caixaQuantidade").value = item.quantidade;
            abrirCaixa("caixaEditar");
        };

        // Botão Excluir → abre caixinha
        let btnExcluir = document.createElement("button");
        btnExcluir.textContent = "Excluir";
        btnExcluir.onclick = () => {
            indexExcluindo = index;
            abrirCaixa("caixaExcluir");
        };

        li.appendChild(btnEditar);
        li.appendChild(btnExcluir);
        lista.appendChild(li);
    });
    verificarEstoqueBaixo();
}

function verificarEstoqueBaixo() {
    estoque.forEach(item => {
        if(Performance.quantidade<= 5) {
            mostrarMensagem(`⚠️ Atenção; o produto "${item.nome}" está com apenas ${item.quantidade} unidades em estoque`, true);
        }

    })
}

// Abrir e fechar caixinhas
function abrirCaixa(id) {
    document.getElementById(id).style.display = "block";
}
function fecharCaixa(id) {
    document.getElementById(id).style.display = "none";
}

// Funções da caixinha de edição
function salvarEdicaoCaixa() {
    let novoNome = document.getElementById("caixaNome").value.trim();
    let novaQtd = parseInt(document.getElementById("caixaQuantidade").value);

    if (novoNome !== "" && novaQtd > 0) {
        estoque[indexEditando] = { nome: novoNome, quantidade: novaQtd };
        atualizarLista();
        mostrarMensagem("✏️ Produto editado com sucesso!");
        fecharCaixa("caixaEditar"); // <-- fecha a caixinha após salvar
    } else {
        mostrarMensagem("⚠️ Preencha os campos corretamente!", true);
    }
}


// Funções da caixinha de exclusão
function confirmarExclusaoCaixa() {
    estoque.splice(indexExcluindo, 1);
    atualizarLista();
    mostrarMensagem("❌ Produto excluído com sucesso!");
    fecharCaixa("caixaExcluir");
}

// Mensagens
function mostrarMensagem(texto, erro = false) {
    const msg = document.getElementById("mensagem");
    msg.textContent = texto;
    msg.className = "mensagem";
    if (erro) msg.classList.add("erro");
    msg.style.display = "block";
    setTimeout(() => msg.style.display = "none", 2000);
}

function filtrarEstoque() {
    let termo = document.getElementById("buscarProduto").value.toLowerCase();
    let lista = document.getElementById("listaEstoque");
    lista.innerHTML = "";

    estoque.forEach((item, index) => {
        if (item.nome.toLowerCase().includes(termo)) {
            let li = document.createElement("li");
            li.textContent = `${item.nome} - ${item.quantidade} unidades`;

            let btnEditar = document.createElement("button");
            btnEditar.textContent = "Editar";
            btnEditar.onclick = () => {
                indexEditando = index;
                document.getElementById("caixaNome").value = item.nome;
                document.getElementById("caixaQuantidade").value = item.quantidade;
                abrirCaixa("caixaEditar");
            };

            let btnExcluir = document.createElement("button");
            btnExcluir.textContent = "Excluir";
            btnExcluir.onclick = () => {
                indexExcluindo = index;
                abrirCaixa("caixaExcluir");
            };
            
        let usuarioLogado = false;

            window.onload = function(){
                if( usuarioLogado){
                    document.getElementById("btnLoguin").style.display = "none";
                    document.getElementById("btnCadastro").style.display = "none";
                }
            }

            li.appendChild(btnEditar);
            li.appendChild(btnExcluir);
            lista.appendChild(li);
        }
    });
}
  

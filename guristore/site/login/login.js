
       
       
function validarLogin(event) {
    event.preventDefault(); 

    let usuario = document.getElementById("username").value.trim();
    let senha = document.getElementById("password").value.trim();

    if (usuario === "" || senha === "") {
        alert("⚠️ Preencha usuário e senha para continuar!");
        return false;
    }

    window.location.href = "../home/home.html";
}

function abrirCadastro() {
    window.location.href = "../cadastro/cadastro.html";
}

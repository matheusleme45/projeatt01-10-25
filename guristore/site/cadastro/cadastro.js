
        function validarcadastro(event) {
            event.preventDefault(); 

            let email = document.getElementById("Email").value.trim();
            let senha = document.getElementById("password").value.trim();

            if (email === "" || senha === "") {
                alert("⚠️ Preencha Email e Senha para continuar!");
                return false;
            }

            alert("✅ Cadastro enviado com sucesso!");
            window.location.href = "../login/login.html";
        }

        function abrirLogin() {
            window.location.href = "../login/login.html";
        }
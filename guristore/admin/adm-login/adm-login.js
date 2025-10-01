function fazerLogin(event) {
    event.preventDefault();

    const usuario = document.getElementById("username").value.trim();
    const senha = document.getElementById("password").value.trim();

    if (usuario === "" || senha === "") {
        alert("⚠️ Preencha usuário e senha para continuar!");
        return;
    }

    if (usuario === "admin" && senha === "1234") {
        window.location.href = "../admin/admin.php";
    } else {
        alert("❌ Matrícula ou senha incorretos!");
    }
}

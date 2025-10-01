<?php
// Configurações do banco de dados
$servername = "localhost";
$username = "root";       // Usuário padrão do XAMPP
$password = "";           // Senha padrão (geralmente vazia)
$dbname = "gurisstore"; // O nome do banco de dados que você criou (por exemplo: guristore)

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}
?>
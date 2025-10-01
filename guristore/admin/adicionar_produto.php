<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $categoria = $_POST['categoria'];

    $target_dir = "../site/img/";
    $target_file = $target_dir . basename($_FILES["foto"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
        $imagem_path = $target_file;

        $sql = "INSERT INTO produtos (nome, preco, categoria, imagem) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdss", $nome, $preco, $categoria, $imagem_path);

        if ($stmt->execute()) {
            echo "Produto adicionado com sucesso!";
        } else {
            echo "Erro: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Desculpe, houve um erro ao enviar seu arquivo.";
    }
}
$conn->close();
?>
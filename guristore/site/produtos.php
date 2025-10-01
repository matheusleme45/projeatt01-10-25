<?php
// Conexão com banco (ajuste usuário/senha conforme seu ambiente)
$conn = new mysqli("localhost", "root", "", "gurisstore");

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Consulta somente produtos da categoria masculina
$sql = "SELECT nome, preco, categoria, imagem FROM produtos WHERE categoria = 'masculinas'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Produtos Masculinos</title>
    <style>



        
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        .produtos {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .produto {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 15px;
            width: 220px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .produto:hover {
            transform: scale(1.05);
        }
        .produto img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .produto h2 {
            font-size: 18px;
            margin: 10px 0;
        }
        .produto p {
            margin: 5px 0;
        }

body {
    line-height: 1.6;
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #d35811, #575858);
    flex-direction: column;
    align-items: center;
    overflow-x: hidden;
    overflow-y: auto;
}


header {
    background: #fcfafa;
    color: black;
    padding: 10px 0;
    text-align: center;
}

header nav ul {
    list-style: none;
}

header nav ul li {
    display: inline;
    margin: 0 15px;
}

header nav ul li a {
    color: black;
    text-decoration: none;
    font-size: 18px;
}

.topo {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 10px 30px;
    border-bottom: 1px solid #ddd;
    position: sticky;
    top: 0;
    z-index: 1000;
}


.logo img {
    height: 40px;
    cursor: pointer;
}


.menu {
    flex-grow: 1;
    text-align: center;
}

.menu a {
    margin: 0 15px;
    text-decoration: none;
    color: black;
    font-weight: 500;
    font-size: 18px;
    transition: color 0.3s;
}

.menu a:hover {
    color: #ff6600;
}

.image-slider {
    position: relative;
    width: 100%;
    height: 400px;
    overflow: hidden;
    margin-top: 20px;
}

.image-slider .slider-image {
    position: absolute;
    width: 100%;
    height: auto;
    opacity: 0;
    transition: opacity 1s ease-in-out;
}

    </style>
</head>
<body>

 <header class="topo">
  
  <div class="logo">
    <img src="../site/img/logo.jpg" alt="logo da Loja">
  </div>

  
  <nav class="menu">
    <ul>
      <li><a href="../site/home/home.php">Home</a></li>
      <li><a href="../contato/contato.php">Contato</a></li>
      <li><a href="../admin/adm-login/adm-login.php">Admin</a></li>
    </ul>
  </nav>
  
</header>



    <h1>Produtos Masculinos</h1>
    <div class="produtos">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='produto'>";
                echo "<img src='" . htmlspecialchars($row["imagem"]) . "' alt='" . htmlspecialchars($row["nome"]) . "'>";
                echo "<h2>" . htmlspecialchars($row["nome"]) . "</h2>";
                echo "<p><strong>Preço:</strong> R$ " . number_format($row["preco"], 2, ',', '.') . "</p>";
                echo "<p><strong>Categoria:</strong> " . htmlspecialchars($row["categoria"]) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>Nenhum produto masculino cadastrado.</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>


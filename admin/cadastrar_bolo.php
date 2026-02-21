<?php
session_start();
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../conexao.php';

$erro = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $preco_fatia = filter_input(INPUT_POST, 'preco_fatia', FILTER_VALIDATE_FLOAT);
    $preco_medio = filter_input(INPUT_POST, 'preco_medio', FILTER_VALIDATE_FLOAT);
    $preco_grande = filter_input(INPUT_POST, 'preco_grande', FILTER_VALIDATE_FLOAT);

    // Processamento da imagem
    $nome_arquivo = null;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $arquivo_tmp = $_FILES['imagem']['tmp_name'];
        $nome_original = basename($_FILES['imagem']['name']);
        $extensao = pathinfo($nome_original, PATHINFO_EXTENSION);
        $nome_arquivo = md5(uniqid()) . "." . $extensao; // Gera um nome único
        $diretorio_destino = '../_imagens/bolos/'; // Pasta onde as imagens serão salvas (crie esta pasta!)

        if (!is_dir($diretorio_destino)) {
            mkdir($diretorio_destino, 0755, true);
        }

        if (!move_uploaded_file($arquivo_tmp, $diretorio_destino . $nome_arquivo)) {
            $erro = "Erro ao fazer o upload da imagem.";
            $nome_arquivo = null; // Limpa o nome do arquivo em caso de erro
        }
    }

    if ($nome && is_numeric($preco_fatia) && is_numeric($preco_medio) && is_numeric($preco_grande)) {
        try {
            $stmt = $conn->prepare("INSERT INTO bolos (nome, preco_fatia, preco_medio, preco_grande, imagem) VALUES (:nome, :preco_fatia, :preco_medio, :preco_grande, :imagem)");
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':preco_fatia', $preco_fatia);
            $stmt->bindParam(':preco_medio', $preco_medio);
            $stmt->bindParam(':preco_grande', $preco_grande);
            $stmt->bindParam(':imagem', $nome_arquivo);

            if ($stmt->execute()) {
                header("Location: listar_bolos.php?success=cadastrado");
                exit();
            } else {
                $erro = "Erro ao cadastrar o bolo.";
            }
        } catch (PDOException $e) {
            $erro = "Erro no banco de dados: " . $e->getMessage();
        }
    } else {
        if (!$erro) { // Evita sobrescrever um erro de upload
            $erro = "Por favor, preencha todos os campos corretamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo Bolo</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button[type="submit"] {
            background-color: #e7b4e7;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button[type="submit"]:hover {
            background-color: #d19ed1;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        .back-to-list {
            margin-top: 20px;
            text-align: center;
        }

        .back-to-list a {
            text-decoration: none;
            color: #555;
        }

        .back-to-list a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cadastrar Novo Bolo</h1>
        <?php if ($erro): ?>
            <p class="error-message"><?php echo $erro; ?></p>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nome">Nome do Bolo:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
     
            <div class="form-group">
                <label for="preco_fatia">Preço Fatia :</label><!-- ========================================= -->
                <input type="number" id="preco_fatia" name="preco_fatia" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="preco_medio">Preço Médio:</label>
                <input type="number" id="preco_medio" name="preco_medio" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="preco_grande">Preço Grande:</label>
                <input type="number" id="preco_grande" name="preco_grande" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="imagem">Imagem do Bolo:</label>
                <input type="file" id="imagem" name="imagem">
                <small>Formatos permitidos: JPG, JPEG, PNG, GIF.</small>
            </div>
            <button type="submit">Cadastrar Bolo</button>
        </form>
        <div class="back-to-list">
            <a href="listar_bolos.php">Voltar para a Listagem de Bolos</a>
        </div>
    </div>
</body>
</html>
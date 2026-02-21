<?php
session_start();
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../conexao.php';

$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $preco_fatia = filter_input(INPUT_POST, 'preco_fatia', FILTER_VALIDATE_FLOAT);
    $preco_medio = filter_input(INPUT_POST, 'preco_medio', FILTER_VALIDATE_FLOAT);
    $preco_grande = filter_input(INPUT_POST, 'preco_grande', FILTER_VALIDATE_FLOAT);
    $imagem_atual = filter_input(INPUT_POST, 'imagem_atual', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $nome_arquivo = $imagem_atual; // Mantém a imagem atual por padrão

    // Processamento da nova imagem (se enviada)
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $arquivo_tmp = $_FILES['imagem']['tmp_name'];
        $nome_original = basename($_FILES['imagem']['name']);
        $extensao = pathinfo($nome_original, PATHINFO_EXTENSION);
        $novo_nome_arquivo = md5(uniqid()) . "." . $extensao;
        $diretorio_destino = '../_imagens/bolos/';

        if (!is_dir($diretorio_destino)) {
            mkdir($diretorio_destino, 0755, true);
        }

        if (move_uploaded_file($arquivo_tmp, $diretorio_destino . $novo_nome_arquivo)) {
            // Upload bem-sucedido, atualiza o nome do arquivo
            $nome_arquivo = $novo_nome_arquivo;
            // Remove a imagem antiga se existir e for diferente da nova
            if ($imagem_atual && $imagem_atual !== $novo_nome_arquivo && file_exists($diretorio_destino . $imagem_atual)) {
                unlink($diretorio_destino . $imagem_atual);
            }
        } else {
            $erro = "Erro ao fazer o upload da nova imagem.";
        }
    } elseif (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
        $erro = "Erro no upload da imagem: " . $_FILES['imagem']['error'];
    }

    if (!$erro && $nome && is_numeric($preco_fatia) && is_numeric($preco_medio) && is_numeric($preco_grande) && is_numeric($id)) {
        try {
            $stmt = $conn->prepare("UPDATE bolos SET nome = :nome, preco_fatia = :preco_fatia, preco_medio = :preco_medio, preco_grande = :preco_grande, imagem = :imagem WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':preco_fatia', $preco_fatia);
            $stmt->bindParam(':preco_medio', $preco_medio);
            $stmt->bindParam(':preco_grande', $preco_grande);
            $stmt->bindParam(':imagem', $nome_arquivo);

            if ($stmt->execute()) {
                header("Location: listar_bolos.php?success=editado");
                exit();
            } else {
                $erro = "Erro ao salvar as alterações do bolo.";
            }
        } catch (PDOException $e) {
            $erro = "Erro no banco de dados: " . $e->getMessage();
        }
    } else {
        if (!$erro) {
            $erro = "Por favor, preencha todos os campos corretamente.";
        }
    }
} else {
    header("Location: listar_bolos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro ao Editar Bolo</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            text-align: center;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 600px;
        }

        h1 {
            color: #d9534f;
            margin-bottom: 20px;
        }

        p {
            color: #333;
            margin-bottom: 15px;
        }

        .back-to-list {
            margin-top: 20px;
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
        <h1>Erro ao Processar Edição</h1>
        <?php if ($erro): ?>
            <p><?php echo $erro; ?></p>
        <?php else: ?>
            <p>Ocorreu um erro inesperado ao processar a edição do bolo.</p>
        <?php endif; ?>
        <p class="back-to-list"><a href="listar_bolos.php">Voltar para a Listagem de Bolos</a></p>
    </div>
</body>
</html>
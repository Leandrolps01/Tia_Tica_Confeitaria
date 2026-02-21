<?php
session_start();
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../conexao.php';

$erro = null;
$bolo = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    try {
        $stmt = $conn->prepare("SELECT id, nome, preco_fatia, preco_medio, preco_grande, imagem FROM bolos WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $bolo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$bolo) {
            $erro = "Bolo não encontrado.";
        }
    } catch (PDOException $e) {
        $erro = "Erro ao buscar bolo: " . $e->getMessage();
    }
} else {
    $erro = "ID inválido.";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Bolo</title>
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

        .current-image {
            margin-bottom: 15px;
            text-align: center;
        }

        .current-image img {
            max-width: 150px;
            height: auto;
            display: block;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 5px;
            border-radius: 4px;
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
        <h1>Editar Bolo</h1>
        <?php if ($erro): ?>
            <p class="error-message"><?php echo $erro; ?></p>
        <?php elseif ($bolo): ?>
            <div class="current-image">
                <?php if ($bolo['imagem']): ?>
                    <img src="../_imagens/bolos/<?php echo htmlspecialchars($bolo['imagem']); ?>" alt="<?php echo htmlspecialchars($bolo['nome']); ?>">
                    <p>Imagem atual</p>
                <?php else: ?>
                    <p>Sem imagem cadastrada.</p>
                <?php endif; ?>
            </div>
            <form method="POST" action="processar_edicao_bolo.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $bolo['id']; ?>">
                <input type="hidden" name="imagem_atual" value="<?php echo htmlspecialchars($bolo['imagem']); ?>">
                <div class="form-group">
                    <label for="nome">Nome do Bolo:</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($bolo['nome']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="preco_fatia">Preço Fatia:</label>
                    <input type="number" id="preco_fatia" name="preco_fatia" step="0.01" value="<?php echo htmlspecialchars($bolo['preco_fatia']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="preco_medio">Preço Médio:</label>
                    <input type="number" id="preco_medio" name="preco_medio" step="0.01" value="<?php echo htmlspecialchars($bolo['preco_medio']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="preco_grande">Preço Grande:</label>
                    <input type="number" id="preco_grande" name="preco_grande" step="0.01" value="<?php echo htmlspecialchars($bolo['preco_grande']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="imagem">Nova Imagem do Bolo (opcional):</label>
                    <input type="file" id="imagem" name="imagem">
                    <small>Formatos permitidos: JPG, JPEG, PNG, GIF. Se selecionar uma nova imagem, a antiga será substituída.</small>
                </div>
                <button type="submit">Salvar Alterações</button>
            </form>
        <?php endif; ?>
        <div class="back-to-list">
            <a href="listar_bolos.php">Voltar para a Listagem de Bolos</a>
        </div>
    </div>
</body>
</html>
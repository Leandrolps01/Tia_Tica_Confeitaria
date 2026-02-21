<?php
session_start();
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../conexao.php';

$erro = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

    try {
        // Primeiro, buscar o nome da imagem para excluir o arquivo
        $stmt_select = $conn->prepare("SELECT imagem FROM bolos WHERE id = :id");
        $stmt_select->bindParam(':id', $id);
        $stmt_select->execute();
        $bolo = $stmt_select->fetch(PDO::FETCH_ASSOC);

        $stmt_delete = $conn->prepare("DELETE FROM bolos WHERE id = :id");
        $stmt_delete->bindParam(':id', $id);

        if ($stmt_delete->execute()) {
            // Excluir a imagem se existir
            if ($bolo && $bolo['imagem']) {
                $caminho_imagem = '../_imagens/bolos/' . $bolo['imagem'];
                if (file_exists($caminho_imagem)) {
                    unlink($caminho_imagem);
                }
            }
            header("Location: listar_bolos.php?success=excluido");
            exit();
        } else {
            $erro = "Erro ao excluir o bolo.";
        }
    } catch (PDOException $e) {
        $erro = "Erro no banco de dados: " . $e->getMessage();
    }
} else {
    $erro = "ID inválido para exclusão.";
}

if ($erro) {
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erro ao Excluir Bolo</title>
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
            <h1>Erro ao Excluir Bolo</h1>
            <p><?php echo $erro; ?></p>
            <p class="back-to-list"><a href="listar_bolos.php">Voltar para a Listagem de Bolos</a></p>
        </div>
    </body>
    </html>
    <?php
}
?>
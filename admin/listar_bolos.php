<?php
session_start();
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header("Location: login.php");
    exit();
}
require_once '../conexao.php';

try {
    $stmt = $conn->prepare("SELECT id, nome, preco_fatia, preco_medio, preco_grande, imagem FROM bolos");
    $stmt->execute();
    $bolos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $erro_listar = "Erro ao buscar bolos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Bolos</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 960px;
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

        .error-message {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e7b4e7;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .bolo-imagem {
            max-width: 80px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .actions a {
            display: inline-block;
            margin-right: 10px;
            text-decoration: none;
            color: #e7b4e7;
        }

        .actions a:hover {
            color: #d19ed1;
        }

        .add-new {
            text-align: right;
            margin-bottom: 15px;
        }

        .add-new a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #e7b4e7;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .add-new a:hover {
            background-color: #d19ed1;
        }

        .back-to-admin {
            margin-top: 20px;
            text-align: center;
        }

        .back-to-admin a {
            text-decoration: none;
            color: #555;
        }

        .back-to-admin a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gerenciar Bolos</h1>
        <div class="add-new">
            <a href="cadastrar_bolo.php">Adicionar Novo Bolo</a>
        </div>
        <?php if (isset($erro_listar)): ?>
            <p class="error-message"><?php echo $erro_listar; ?></p>
        <?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Nome</th>
                    <th>Preço Fatia</th>
                    <th>Preço Médio</th>
                    <th>Preço Grande</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($bolos) && !empty($bolos)): ?>
                    <?php foreach ($bolos as $bolo): ?>
                        <tr>
                            <td><?php echo $bolo['id']; ?></td>
                            <td>
                                <?php if ($bolo['imagem']): ?>
                                    <img src="../_imagens/bolos/<?php echo htmlspecialchars($bolo['imagem']); ?>" alt="<?php echo htmlspecialchars($bolo['nome']); ?>" class="bolo-imagem">
                                <?php else: ?>
                                    Sem imagem
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($bolo['nome']); ?></td>
                            <td>R$ <?php echo number_format($bolo['preco_fatia'], 2, ',', '.'); ?></td>
                            <td>R$ <?php echo number_format($bolo['preco_medio'], 2, ',', '.'); ?></td>
                            <td>R$ <?php echo number_format($bolo['preco_grande'], 2, ',', '.'); ?></td>
                            <td class="actions">
                                <a href="editar_bolo.php?id=<?php echo $bolo['id']; ?>">Editar</a>
                                <a href="excluir_bolo.php?id=<?php echo $bolo['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir este bolo?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">Nenhum bolo cadastrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="back-to-admin">
            <a href="index.php">Voltar ao Painel Administrativo</a>
        </div>
    </div>
</body>
</html>
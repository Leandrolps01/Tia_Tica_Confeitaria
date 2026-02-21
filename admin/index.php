<?php
session_start();
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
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
        }

        .admin-actions {
            margin-top: 20px;
            text-align: center;
        }

        .admin-actions a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #e7b4e7;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 0 10px;
        }

        .admin-actions a:hover {
            background-color: #d19ed1;
        }

       /* ============================================================================================================ */
      
        /* Estilo para o novo botão "Voltar para o Site" */
        .back-to-site {
            margin-top: 20px; /* Adiciona um espaçamento acima do botão */
            text-align: center;
        }

        .back-to-site a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #a872e0; /* Um tom diferente para se destacar, ou pode usar #e7b4e7 */
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .back-to-site a:hover {
            background-color: #925cc7; /* Tom mais escuro no hover */
        }
/* ======================================================================================================= */
        /* Estilo para o novo botão "sir" */
        .logout {
            margin-top: 20px; /* Adiciona um espaçamento acima do botão */
            text-align: center;
        }

        .logout a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #a872e0; /* Um tom diferente para se destacar, ou pode usar #e7b4e7 */
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .logout a:hover {
            background-color: #925cc7; /* Tom mais escuro no hover */
        }


    </style>
</head>
<body>
    <div class="container">
        <h1>Bem-vindo ao Painel Administrativo!</h1>
        <div class="admin-actions">
            <a href="listar_bolos.php">Gerenciar Bolos</a>
            <div class="back-to-site">
                <a href="/delicias/index.html">Voltar para o Site</a>
            </div>
        </div>
        <div class="logout">
            <a href="logout.php">Sair</a>
        </div>
    </div>
</body>
</html>
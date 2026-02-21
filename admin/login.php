<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo - Delícias da Tia Tica</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif; /* Usando a mesma fonte do seu site principal, se disponível */
            background-color: #1a1a1a; /* Fundo bem escuro, quase preto */
            color: #f0f0f0; /* Cor do texto principal para contraste */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            overflow: hidden; /* Para evitar barras de rolagem indesejadas */
            position: relative; /* Para posicionar elementos de fundo, se quiser adicionar */
        }

        /* Opcional: Adicionar um padrão sutil de bolos ou granulados ao fundo */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://www.transparenttextures.com/patterns/clean-gray-paper.png'); /* Exemplo de textura sutil */
            /* Ou uma imagem de padrão mais relacionada a bolos, como: */
            /* background-image: url('caminho/para/sua/imagem/granulados.png'); */
            opacity: 0.05; /* Torna a textura bem sutil */
            pointer-events: none; /* Garante que não interfira com interações */
            z-index: -1; /* Manda para trás do conteúdo */
        }

        .login-container {
            background-color: #2b2b2b; /* Um cinza escuro para o container de login */
            padding: 40px; /* Aumenta o padding */
            border-radius: 12px; /* Bordas mais arredondadas */
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5); /* Sombra mais pronunciada */
            width: 400px; /* Aumenta a largura para um visual mais robusto */
            max-width: 90%; /* Garante que funcione bem em telas menores */
            text-align: center;
            border: 1px solid #444; /* Borda sutil para definir o container */
            position: relative; /* Para possíveis efeitos internos */
        }

        h2 {
            color: #ffc506; /* Usa a cor amarela vibrante do seu site */
            margin-bottom: 25px; /* Mais espaço abaixo do título */
            font-size: 2.8rem; /* Aumenta o tamanho do título */
            text-transform: uppercase; /* Deixa o título em maiúsculas */
            letter-spacing: 1.5px; /* Espaçamento entre letras */
        }

        .form-group {
            margin-bottom: 20px; /* Mais espaço entre os grupos de formulário */
            text-align: left; /* Alinha o label à esquerda */
        }

        label {
            display: block;
            margin-bottom: 8px; /* Mais espaço abaixo do label */
            color: #f0f0f0; /* Cor clara para os labels */
            font-weight: 500; /* Um pouco menos negrito que antes */
            font-size: 1.6rem; /* Tamanho da fonte dos labels */
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px; /* Aumenta o padding dos inputs */
            border: 1px solid #555; /* Borda mais escura para os inputs */
            border-radius: 6px; /* Bordas arredondadas nos inputs */
            box-sizing: border-box;
            background-color: #3a3a3a; /* Fundo dos inputs mais escuro */
            color: #f0f0f0; /* Texto dos inputs claro */
            font-size: 1.6rem; /* Tamanho da fonte dos inputs */
            transition: border-color 0.3s ease, box-shadow 0.3s ease; /* Transição para foco */
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #ffc506; /* Borda amarela ao focar */
            box-shadow: 0 0 0 3px rgba(255, 197, 6, 0.4); /* Sombra de foco amarela */
            outline: none; /* Remove o contorno padrão do navegador */
        }

        button[type="submit"] {
            background-color: #e50fb7; /* Um rosa/magenta vibrante do seu site */
            color: white;
            padding: 14px 20px; /* Padding maior para o botão */
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 1.8rem; /* Tamanho da fonte do botão */
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #c50dc5; /* Tom mais escuro de rosa/magenta no hover */
            transform: translateY(-2px); /* Leve efeito de "elevação" */
            box-shadow: 0 6px 15px rgba(229, 15, 183, 0.3); /* Sombra mais pronunciada no hover */
        }

        button[type="submit"]:active {
            background-color: #a80a8f; /* Tom ainda mais escuro ao clicar */
            transform: translateY(0); /* Retorna à posição original */
            box-shadow: none;
        }

        .error-message {
            color: #ff6b6b; /* Um vermelho vibrante para a mensagem de erro */
            margin-top: 20px;
            font-size: 1.5rem;
            font-weight: 500;
        }

        /* Opcional: Adicionar ícone de bolo ou chapéu de chef */
        .login-container::before {
            content: '🍰'; /* Ícone de bolo, você pode usar um SVG ou imagem aqui */
            position: absolute;
            top: -20px; /* Posição acima do container */
            left: 50%;
            transform: translateX(-50%);
            font-size: 4rem; /* Tamanho grande */
            line-height: 1; /* Para não afetar o espaçamento */
            color: #ffc506; /* Cor do ícone */
            text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
            z-index: 1; /* Garante que fique acima do container */
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login Administrativo</h2>
        <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
            <p class="error-message">Usuário ou senha incorretos. Tente novamente.</p>
        <?php endif; ?>
        <form action="processar_login.php" method="POST">
            <div class="form-group">
                <label for="usuario">Usuário:</label>
                <input type="text" id="usuario" name="usuario" required autocomplete="username">
            </div>
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required autocomplete="current-password">
            </div>
            <button type="submit">Entrar</button>
          
            
            
    </div>
</body>
</html>
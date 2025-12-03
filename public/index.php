<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_auth('auth/login.php');

$logoutToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Painel - NUMAPE</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .painel-container {
            display: flex;
            height: 100vh;
        }

        .menu-lateral {
            width: 250px;
            background-color: #0077cc;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .menu-lateral h2 {
            font-size: 22px;
            margin-bottom: 20px;
        }

        .menu-lateral a,
        .logout-form button {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px;
            border-radius: 5px;
            background-color: #005fa3;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
        }

        .menu-lateral a:hover,
        .logout-form button:hover {
            background-color: #004080;
        }

        .logout-form {
            margin: 0;
        }

        .conteudo {
            flex: 1;
            padding: 40px;
            background-color: #f0f4f8;
        }

        .conteudo h1 {
            color: #0077cc;
            margin-bottom: 20px;
        }

        .conteudo p {
            font-size: 18px;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="painel-container">
        <div class="menu-lateral">
            <h2>MENU</h2>
            <a href="usuarios/cadastro.php">Cadastrar Usuário</a>
            <a href="alunos/cadastro.php">Cadastrar Aluno</a>
            <a href="professores/cadastro.php">Cadastrar Professor</a>
            <a href="escolas/cadastro.php">Cadastrar Escola</a>
            <a href="usuarios/listar.php">Lista de Usuários</a>
            <a href="alunos/listar.php">Lista de Alunos</a>
            <a href="professores/listar.php">Lista de Professores</a>
            <a href="escolas/listar.php">Lista de Escolas</a>

            <form class="logout-form" method="POST" action="auth/logout.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($logoutToken, ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit">Sair</button>
            </form>
        </div>

        <div class="conteudo">
            <h1>Bem-vindo ao NUMAPE, <?php echo htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8'); ?>!</h1>
            <p>Você está logado com sucesso. Use o menu à esquerda para navegar pelo sistema.</p>
        </div>
    </div>
</body>

</html>
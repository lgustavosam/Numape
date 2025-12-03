<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

// Verifica se há termo de busca
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

$sql = "SELECT 
    aluno.id_aluno, 
    aluno.ra_aluno, 
    aluno.sexo, 
    aluno.dt_nasc, 
    aluno.nome_mae, 
    aluno.nome_pai, 
    usuario.nome AS nome_aluno
FROM aluno
LEFT JOIN usuario ON aluno.usuario_id_usuario = usuario.id_usuario";

if ($busca !== '') {
        $sql .= " WHERE aluno.ra_aluno LIKE ? 
            OR aluno.nome_mae LIKE ? 
            OR aluno.nome_pai LIKE ? 
            OR usuario.nome LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%$busca%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql .= " ORDER BY aluno.ra_aluno";
    $result = $conn->query($sql);
}

$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Alunos - NUMAPE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            padding: 40px;
        }

        h1 {
            color: #0077cc;
            margin-bottom: 10px;
        }

        form.busca-form {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 8px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 8px 16px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #005fa3;
        }

        .btn-excluir {
            background-color: #d9534f;
            border: none;
            color: white;
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-excluir:hover {
            background-color: #c9302c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #0077cc;
            color: white;
        }

        tr:hover {
            background-color: #eef;
        }

        .btn-voltar {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #0077cc;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-voltar:hover {
            background-color: #005fa3;
        }

        .link-saude {
            color: #0077cc;
            text-decoration: underline;
        }

        .link-saude:hover {
            color: #005fa3;
        }
    </style>
</head>

<body>
    <h1>Lista de Alunos</h1>

    <form method="GET" class="busca-form">
        <input type="text" name="busca" placeholder="Buscar por RA, nome do aluno, mãe ou pai" value="<?php echo htmlspecialchars($busca, ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit">Buscar</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>RA</th>
            <th>Nome</th>
            <th>Sexo</th>
            <th>Data de Nascimento</th>
            <th>Nome da Mãe</th>
            <th>Nome do Pai</th>
            <th>Ficha de Saúde</th>
            <th>Apagar</th>

        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo (int) $row['id_aluno']; ?></td>
                <td><?php echo htmlspecialchars($row['ra_aluno'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['nome_aluno'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['sexo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['dt_nasc'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['nome_mae'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['nome_pai'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="ficha_saude.php?id_aluno=<?php echo (int) $row['id_aluno']; ?>" class="link-saude">
                        Editar/Preencher
                    </a>
                </td>
                <td>
                    <form method="POST" action="actions/apagar_aluno.php" onsubmit="return confirm('Tem certeza que deseja apagar este aluno?');">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="id_aluno" value="<?php echo (int) $row['id_aluno']; ?>">
                        <button type="submit" class="btn-excluir">x</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <a href="../index.php" class="btn-voltar">Voltar ao Menu</a>
</body>

</html>
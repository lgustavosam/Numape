<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');
$sql = "SELECT p.id_professor, p.matricula, u.nome AS nome_usuario
        FROM professor p
        JOIN usuario u ON p.usuario_id_usuario = u.id_usuario
        ORDER BY u.nome";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Professores - NUMAPE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            padding: 40px;
        }

        h1 {
            color: #0077cc;
            margin-bottom: 20px;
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
    </style>
</head>

<body>
    <h1>Lista de Professores</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Matrícula</th>
            <th>Nome do Usuário</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo (int) $row['id_professor']; ?></td>
                <td><?php echo htmlspecialchars($row['matricula'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['nome_usuario'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        <?php } ?>
    </table>

    <a href="../index.php" class="btn-voltar">Voltar ao Menu</a>
</body>

</html>
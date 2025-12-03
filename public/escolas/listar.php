<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

$sql = "SELECT e.id_escola, e.nome, e.endereco_completo, e.telefone, u.nome AS responsavel
        FROM escola e
        JOIN usuario u ON e.usuario_id_usuario = u.id_usuario
        ORDER BY e.nome";

$resultado = $conn->query($sql);
$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Escolas</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .lista-box {
            background-color: #fff;
            width: 100%;
            margin: 40px auto;
            max-width: 900px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header-bar {
            background-color: #0077cc;
            color: white;
            padding: 15px 30px;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #f0f4f8;
            font-weight: bold;
        }

        .btn-voltar {
            display: inline-block;
            margin: 20px;
            padding: 10px 20px;
            background-color: #005fa3;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-voltar:hover {
            background-color: #004080;
        }

        .btn-editar {
            background-color: #28a745;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-editar:hover {
            background-color: #1e7e34;
        }

        .btn-excluir {
            background-color: #c00;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-excluir:hover {
            background-color: #900;
        }
    </style>
</head>

<body>
    <div class="lista-box">
        <div class="header-bar">LISTA DE ESCOLAS</div>

        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Endereço</th>
                    <th>Telefone</th>
                    <th>Responsável</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($escola = $resultado->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($escola['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($escola['endereco_completo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($escola['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($escola['responsavel'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="editar.php?id=<?= (int) $escola['id_escola'] ?>" class="btn-editar">Editar</a>
                        </td>
                        <td>
                            <form action="actions/excluir_escola.php" method="POST" onsubmit="return confirm('Deseja realmente excluir esta escola?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id_escola" value="<?= (int) $escola['id_escola'] ?>">
                                <button type="submit" class="btn-excluir">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <a href="../index.php" class="btn-voltar">VOLTAR</a>
    </div>
</body>

</html>
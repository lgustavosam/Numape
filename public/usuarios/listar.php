<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

$sql = "SELECT * FROM usuario ORDER BY nome";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Usuários - NUMAPE</title>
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

    th, td {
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

    .editar-link {
      text-decoration: none;
      font-size: 18px;
    }
  </style>
</head>
<body>
  <h1>Lista de Usuários</h1>

  <table>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Email</th>
      <th>Editar</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo (int) $row['id_usuario']; ?></td>
      <td><?php echo htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
      <td>
        <a href="editar.php?id_usuario=<?php echo (int) $row['id_usuario']; ?>" 
           class="editar-link" title="Editar usuário">✅</a>
      </td>
    </tr>
    <?php } ?>
  </table>

  <a href="../index.php" class="btn-voltar">Voltar ao Menu</a>
</body>
</html>
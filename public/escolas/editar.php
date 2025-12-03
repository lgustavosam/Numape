<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
  header('Location: listar.php');
  exit();
}

// Buscar dados da escola
$stmt = $conn->prepare("SELECT * FROM escola WHERE id_escola = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$escola = $result->fetch_assoc();
$stmt->close();

if (!$escola) {
  echo "<script>alert('Escola não encontrada.'); window.location.href='listar.php';</script>";
  exit();
}

// Buscar usuários
$usuarios = $conn->query("SELECT id_usuario, nome FROM usuario");
$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Escola</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <div class="form-box">
    <div class="header-bar">EDITAR ESCOLA</div>

    <div class="form-content">
      <form action="actions/atualizar_escola.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_escola" value="<?= (int) $escola['id_escola'] ?>">

        <label for="nome">Nome da Escola</label>
        <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($escola['nome'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="endereco_completo">Endereço completo</label>
        <input type="text" name="endereco_completo" id="endereco_completo" value="<?= htmlspecialchars($escola['endereco_completo'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="telefone">Telefone de contato</label>
        <input type="text" name="telefone" id="telefone" value="<?= htmlspecialchars($escola['telefone'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="usuario_id_usuario">Usuário Responsável</label>
        <select name="usuario_id_usuario" id="usuario_id_usuario" required>
          <option value="">Selecione</option>
          <?php while ($u = $usuarios->fetch_assoc()) { ?>
            <option value="<?= (int) $u['id_usuario'] ?>" <?= (int) $u['id_usuario'] === (int) $escola['usuario_id_usuario'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($u['nome'], ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php } ?>
        </select>

        <div class="form-buttons">
          <a href="listar.php" class="btn-voltar">VOLTAR</a>
          <button type="submit">SALVAR</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');
$usuarios = $conn->query("SELECT id_usuario, nome FROM usuario ORDER BY nome");
$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Professor - NUMAPE</title>
  <link rel="stylesheet" href="../assets/css/cadastro_aluno.css">
</head>
<body>
  <div class="form_box cadastro_aluno">
    <div class="header_bar">CADASTRO DE PROFESSOR</div>

    <div class="form_content">
      <h2 class="secao_titulo">DADOS DO PROFESSOR</h2>

      <form action="actions/processa_professor.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="form_grid">
          <!-- Coluna 1 -->
          <div class="form_column">
            <div class="form_group">
              <label>Matrícula</label>
              <input type="text" name="matricula" maxlength="6" required>
            </div>
          </div>

          <!-- Coluna 2 -->
          <div class="form_column">
            <div class="form_group">
              <label>Usuário Vinculado</label>
              <select name="usuario_id_usuario" required>
                <option value="">Selecione</option>
                <?php while ($row = $usuarios->fetch_assoc()) { ?>
                  <option value="<?php echo (int) $row['id_usuario']; ?>"><?php echo htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <!-- Coluna 3 -->
          <div class="form_column">
            <div class="form_group">
              <label>Observações</label>
              <textarea name="observacoes"></textarea>
            </div>
          </div>
        </div>

        <div class="form_actions">
          <a href="../index.php" class="btn btn_voltar">Voltar</a>
          <button type="submit" class="btn btn_criar">Cadastrar</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
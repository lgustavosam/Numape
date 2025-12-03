<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');
$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuário - NUMAPE</title>
  <link rel="stylesheet" href="../assets/css/cadastro_aluno.css">
</head>
<body>
  <div class="form_box cadastro_aluno">
    <div class="header_bar">CADASTRO DE USUÁRIO</div>

    <div class="form_content">
      <h2 class="secao_titulo">DADOS DO USUÁRIO</h2>

      <form action="actions/processa_usuario.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="form_grid">
          <!-- Coluna 1 -->
          <div class="form_column">
            <div class="form_group">
              <label>Nome</label>
              <input type="text" name="nome" required>
            </div>

            <div class="form_group">
              <label>CPF</label>
              <input type="text" name="cpf" maxlength="11" required>
            </div>

            <div class="form_group">
              <label>Sexo</label>
              <select name="sexo" required>
                <option value="">Selecione</option>
                <option value="Masculino">Masculino</option>
                <option value="Feminino">Feminino</option>
                <option value="Outro">Outro</option>
              </select>
            </div>
          </div>

          <!-- Coluna 2 -->
          <div class="form_column">
            <div class="form_group">
              <label>Email</label>
              <input type="email" name="email" required>
            </div>

            <div class="form_group">
              <label>Senha</label>
              <input type="password" name="senha" maxlength="45" required>
            </div>

            <div class="form_group">
              <label>Data de Cadastro</label>
              <input type="date" name="data_cadastro" required>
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
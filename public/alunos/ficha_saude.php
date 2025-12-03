<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

$id_aluno = isset($_GET['id_aluno']) ? (int) $_GET['id_aluno'] : 0;
if ($id_aluno <= 0) {
  header('Location: listar.php');
  exit();
}

$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Saúde - NUMAPE</title>
  <link rel="stylesheet" href="../assets/css/cadastro_aluno.css">
</head>
<body>
  <div class="form_box cadastro_aluno">
    <div class="header_bar">FICHA DE SAÚDE</div>

    <div class="form_content">
      <h2 class="secao_titulo">INFORMAÇÕES MÉDICAS</h2>

      <form action="actions/processa_saude.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="aluno_id_aluno" value="<?php echo (int) $id_aluno; ?>">

        <div class="form_grid">
          <!-- Coluna 1 -->
          <div class="form_column">
            <div class="form_group">
              <label>Alergia</label>
              <select name="alergia">
                <option value="">Selecione</option>
                <option value="0">Não</option>
                <option value="1">Sim</option>
              </select>
            </div>

            <div class="form_group">
              <label>Descrição da Alergia</label>
              <input type="text" name="alergia_desc">
            </div>

            <div class="form_group">
              <label>Cartão SUS</label>
              <input type="text" name="cartao_sus">
            </div>

            <div class="form_group">
              <label>Convênio</label>
              <input type="text" name="convenio">
            </div>

            <div class="form_group">
              <label>Medicamentos</label>
              <input type="text" name="medicamentos">
            </div>
          </div>

          <!-- Coluna 2 -->
          <div class="form_column">
            <div class="form_group">
              <label>Tratamento</label>
              <input type="text" name="tratamento">
            </div>

            <div class="form_group">
              <label>Prematuro</label>
              <select name="prematuro">
                <option value="">Selecione</option>
                <option value="0">Não</option>
                <option value="1">Sim</option>
              </select>
            </div>

            <div class="form_group">
              <label>Problema Cardíaco</label>
              <select name="problema_cardiaco">
                <option value="">Selecione</option>
                <option value="0">Não</option>
                <option value="1">Sim</option>
              </select>
            </div>

            <div class="form_group">
              <label>Descrição do Problema Cardíaco</label>
              <input type="text" name="desc_cardiaco">
            </div>
          </div>

          <!-- Coluna 3 -->
          <div class="form_column">
            <div class="form_group">
              <label>Observações</label>
              <textarea name="observacoes"></textarea>
            </div>

            <div class="form_group">
              <label>Data de Preenchimento</label>
              <input type="date" name="data_preenchimento">
            </div>
          </div>
        </div>

        <div class="form_actions">
          <a href="../index.php" class="btn btn_voltar">Voltar</a>
          <button type="submit" class="btn btn_criar">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
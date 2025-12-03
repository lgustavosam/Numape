<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

$usuarios = $conn->query("SELECT id_usuario, nome FROM usuario");
$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Escola</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    /* Estilo adicional para a barra azul */
    .header-bar {
      background-color: #0077cc;
      color: white;
      padding: 15px 30px;
      font-size: 24px;
      font-weight: bold;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    .form-box {
      background-color: #fff;
      margin: 40px auto;
      max-width: 600px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .form-content {
      padding: 30px;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .form-content label {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .form-content input,
    .form-content select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }

    .form-buttons {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }

    .btn-voltar,
    button {
      padding: 10px 20px;
      background-color: #005fa3;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
    }

    .btn-voltar:hover,
    button:hover {
      background-color: #004080;
    }
  </style>
</head>
<body>
  
  <div class="header-bar" style="text-align: center" >CADASTRO DE ESCOLA</div> <!-- 🔵 Barra azul com título -->

  <div class="form-content">
    <form action="actions/processa_escola.php" method="POST">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
        <label for="nome">Nome da Escola</label>
        <input type="text" name="nome" id="nome" required>

        <label for="endereco_completo">Endereço completo</label>
        <input type="text" name="endereco_completo" id="endereco_completo" required>

        <label for="telefone">Telefone de contato</label>
        <input type="text" name="telefone" id="telefone" required>

        <label for="usuario_id_usuario">Usuário Responsável</label>
        <select name="usuario_id_usuario" id="usuario_id_usuario" required>
          <option value="">Selecione</option>
          <?php while ($u = $usuarios->fetch_assoc()) { ?>
            <option value="<?= (int) $u['id_usuario'] ?>"><?= htmlspecialchars($u['nome'], ENT_QUOTES, 'UTF-8') ?></option>
          <?php } ?>
        </select>

        <div class="form-buttons">
          <a href="../index.php" class="btn-voltar">VOLTAR</a>
          <button type="submit">CADASTRAR</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

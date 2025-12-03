<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

if (!isset($_GET['id_usuario'])) {
    echo "<script>alert('ID do usuário não informado.'); window.location.href='listar.php';</script>";
    exit();
}

$id_usuario = (int) $_GET['id_usuario'];

// Busca os dados do usuário
$sql = "SELECT * FROM usuario WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Usuário não encontrado.'); window.location.href='listar.php';</script>";
    exit();
}

$usuario = $result->fetch_assoc();
$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Usuário - NUMAPE</title>
    <link rel="stylesheet" href="../assets/css/cadastro_aluno.css">
</head>

<body>
    <div class="form_box cadastro_aluno">
        <div class="header_bar">EDITAR USUÁRIO</div>

        <div class="form_content">
            <form action="actions/atualiza_usuario.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="id_usuario" value="<?php echo (int) $usuario['id_usuario']; ?>">

                <div class="form_group">
                    <label>Nome</label>
                    <input type="text" name="nome" value="<?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form_group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>


                <div class="form_group">
                    <label>CPF</label>
                    <input type="text" name="cpf" value="<?php echo htmlspecialchars($usuario['cpf'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="14">
                </div>

                <div class="form_group">
                    <label>Nova Senha</label>
                    <input type="password" name="nova_senha" placeholder="Deixe em branco para manter a atual">
                </div>


                <div class="form_actions">
                    <a href="listar.php" class="btn btn_voltar">Voltar</a>
                    <button type="submit" class="btn btn_criar">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
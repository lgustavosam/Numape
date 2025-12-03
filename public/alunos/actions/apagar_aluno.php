<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

if (isset($_POST['id_aluno'])) {
    $id = (int) $_POST['id_aluno'];

    if ($id <= 0) {
        echo "<script>alert('ID do aluno inválido.'); window.history.back();</script>";
        exit();
    }

    // Apaga ficha de saúde vinculada (se existir)
    $stmtFicha = $conn->prepare("DELETE FROM ficha_saude WHERE aluno_id_aluno = ?");
    $stmtFicha->bind_param("i", $id);
    $stmtFicha->execute();

    // Apaga o aluno
    $stmtAluno = $conn->prepare("DELETE FROM aluno WHERE id_aluno = ?");
    $stmtAluno->bind_param("i", $id);
    $stmtAluno->execute();

    echo "<script>alert('Aluno apagado com sucesso!'); window.location.href='../listar.php';</script>";
    exit();
} else {
    echo "<script>alert('ID do aluno não informado.'); window.history.back();</script>";
}
?>
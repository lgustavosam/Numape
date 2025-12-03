<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$id = (int) ($_POST['id_usuario'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$cpf = preg_replace('/\D+/', '', $_POST['cpf'] ?? '');
$nova_senha = $_POST['nova_senha'] ?? '';

if ($id <= 0 || $nome === '' || $email === '') {
    echo "<script>alert('Dados inválidos.'); window.history.back();</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Email inválido.'); window.history.back();</script>";
    exit();
}

$sql = "UPDATE usuario SET nome = ?, email = ?, telefone = ?, cpf = ? WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $nome, $email, $telefone, $cpf, $id);
$stmt->execute();

if (!empty($nova_senha)) {
    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
    $sql_senha = "UPDATE usuario SET senha = ? WHERE id_usuario = ?";
    $stmt_senha = $conn->prepare($sql_senha);
    $stmt_senha->bind_param("si", $senha_hash, $id);
    $stmt_senha->execute();
}

echo "<script>alert('Usuário atualizado com sucesso!'); window.location.href='../listar.php';</script>";
?>

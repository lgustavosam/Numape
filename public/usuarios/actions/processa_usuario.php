<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$nome = trim($_POST['nome'] ?? '');
$cpf = preg_replace('/\D+/', '', $_POST['cpf'] ?? '');
$sexo = $_POST['sexo'] ?? '';
$email = trim($_POST['email'] ?? '');
$senha_plain = $_POST['senha'] ?? '';
$data_cadastro = $_POST['data_cadastro'] ?? '';

if ($nome === '' || $cpf === '' || $sexo === '' || $email === '' || $senha_plain === '' || $data_cadastro === '') {
    echo "<script>alert('Preencha todos os campos.'); window.history.back();</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Email inválido.'); window.history.back();</script>";
    exit();
}

$senha = password_hash($senha_plain, PASSWORD_DEFAULT);

$sql_verifica = "SELECT id_usuario FROM usuario WHERE cpf = ? OR email = ?";
$stmt_verifica = $conn->prepare($sql_verifica);
$stmt_verifica->bind_param("ss", $cpf, $email);
$stmt_verifica->execute();
$stmt_verifica->store_result();

if ($stmt_verifica->num_rows > 0) {
    echo "<script>alert('CPF ou email já cadastrados!'); window.history.back();</script>";
    exit();
}

$sql = "INSERT INTO usuario (nome, cpf, sexo, email, senha, data_cadastro) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $nome, $cpf, $sexo, $email, $senha, $data_cadastro);
$stmt->execute();

header("Location: ../listar.php");
exit();

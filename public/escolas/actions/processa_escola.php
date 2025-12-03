<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$nome = trim($_POST['nome'] ?? '');
$endereco_completo = trim($_POST['endereco_completo'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$usuario_id = (int) ($_POST['usuario_id_usuario'] ?? 0);

if ($nome === '' || $endereco_completo === '' || $telefone === '' || $usuario_id <= 0) {
        echo "<script>alert('Preencha todos os campos obrigatórios.'); window.history.back();</script>";
        exit();
}

$sql = "INSERT INTO escola (nome, endereco_completo, telefone, usuario_id_usuario)
                VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $nome, $endereco_completo, $telefone, $usuario_id);
$stmt->execute();

header("Location: ../listar.php");
exit();
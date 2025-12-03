<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$id = (int) ($_POST['id_escola'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$endereco = trim($_POST['endereco_completo'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$usuario_id = (int) ($_POST['usuario_id_usuario'] ?? 0);

if ($id <= 0 || $nome === '' || $endereco === '' || $telefone === '' || $usuario_id <= 0) {
  echo "<script>alert('Dados inválidos.'); window.history.back();</script>";
  exit();
}

$stmt = $conn->prepare("UPDATE escola SET nome = ?, endereco_completo = ?, telefone = ?, usuario_id_usuario = ? WHERE id_escola = ?");
$stmt->bind_param("sssii", $nome, $endereco, $telefone, $usuario_id, $id);
$stmt->execute();
$stmt->close();

header("Location: ../listar.php");
exit();

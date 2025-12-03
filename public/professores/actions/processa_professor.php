<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$matricula = trim($_POST['matricula'] ?? '');
$usuario_id_usuario = (int) ($_POST['usuario_id_usuario'] ?? 0);

if ($matricula === '' || $usuario_id_usuario <= 0) {
	echo "<script>alert('Preencha todos os campos.'); window.history.back();</script>";
	exit();
}

$sql = "INSERT INTO professor (matricula, usuario_id_usuario) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $matricula, $usuario_id_usuario);
$stmt->execute();

header("Location: ../listar.php");
exit();
?>
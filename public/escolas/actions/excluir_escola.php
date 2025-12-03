<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$id = (int) ($_POST['id_escola'] ?? 0);

if ($id > 0) {
  $stmt = $conn->prepare("DELETE FROM escola WHERE id_escola = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
}

header("Location: ../listar.php");
exit();
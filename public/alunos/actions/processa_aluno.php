<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$ra_aluno = trim($_POST['ra_aluno'] ?? '');
$dt_nasc = $_POST['dt_nasc'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$cidade_nasc = trim($_POST['cidade_nasc'] ?? '');
$nome_mae = trim($_POST['nome_mae'] ?? '');
$cpf_mae = trim($_POST['cpf_mae'] ?? '');
$nome_pai = trim($_POST['nome_pai'] ?? '');
$cpf_pai = trim($_POST['cpf_pai'] ?? '');
$observacoes = trim($_POST['observacoes'] ?? '');
$usuario_id = (int) ($_POST['usuario_id_usuario'] ?? 0);

if ($ra_aluno === '' || $dt_nasc === '' || $sexo === '' || $cidade_nasc === '' || $nome_mae === '' || $usuario_id <= 0) {
    echo "<script>alert('Preencha todos os campos obrigatórios.'); window.history.back();</script>";
    exit();
}

$itinerancia = isset($_POST['itinerancia']) && (int) $_POST['itinerancia'] === 1 ? 1 : 0;
$sala_recursos = isset($_POST['sala_recursos']) && (int) $_POST['sala_recursos'] === 1 ? 1 : 0;
$ativo_numapo = isset($_POST['ativo_numapo']) && (int) $_POST['ativo_numapo'] === 1 ? 1 : 0;

$sql = "INSERT INTO aluno (
    ra_aluno, sexo, nome_mae, cpf_mae, nome_pai, cpf_pai,
    cidade_nasc, dt_nasc, itinerancia, sala_recursos, ativo_numapo,
    observacoes, usuario_id_usuario, responsavel_id_responsavel,
    endereco_id_endereco, sala_recursos_id_sala_recursos
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, NULL, NULL)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssssssiiisi",
    $ra_aluno,
    $sexo,
    $nome_mae,
    $cpf_mae,
    $nome_pai,
    $cpf_pai,
    $cidade_nasc,
    $dt_nasc,
    $itinerancia,
    $sala_recursos,
    $ativo_numapo,
    $observacoes,
    $usuario_id
);

$stmt->execute();

echo "<script>alert('Aluno cadastrado com sucesso!'); window.location.href='../../index.php';</script>";
exit();

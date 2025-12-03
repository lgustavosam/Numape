<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_auth('../../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$aluno_id_aluno = isset($_POST['aluno_id_aluno']) ? (int) $_POST['aluno_id_aluno'] : 0;
if ($aluno_id_aluno <= 0) {
    echo "<script>alert('ID do aluno inválido.'); window.history.back();</script>";
    exit();
}

$alergia = $_POST['alergia'] ?? null;
$alergia_desc = trim($_POST['alergia_desc'] ?? '');
$cartao_sus = trim($_POST['cartao_sus'] ?? '');
$convenio = trim($_POST['convenio'] ?? '');
$medicamentos = trim($_POST['medicamentos'] ?? '');
$tratamento = trim($_POST['tratamento'] ?? '');
$prematuro = $_POST['prematuro'] ?? null;
$problema_cardio = $_POST['problema_cardiaco'] ?? null;
$problema_cardio_desc = trim($_POST['desc_cardiaco'] ?? '');
$observacoes = trim($_POST['observacoes'] ?? '');
$data_preenchimento = $_POST['data_preenchimento'] ?? null;

$sql_verifica = "SELECT id_ficha_saude FROM ficha_saude WHERE aluno_id_aluno = ?";
$stmt_verifica = $conn->prepare($sql_verifica);
$stmt_verifica->bind_param("i", $aluno_id_aluno);
$stmt_verifica->execute();
$stmt_verifica->store_result();

if ($stmt_verifica->num_rows > 0) {
    $sql = "UPDATE ficha_saude SET 
        alergia=?, alergia_desc=?, cartao_sus=?, convenio=?, medicamentos=?, 
        tratamento=?, prematuro=?, problema_cardio=?, problema_cardio_desc=?, observacoes=?, data_preenchimento=? 
        WHERE aluno_id_aluno=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssi",
        $alergia,
        $alergia_desc,
        $cartao_sus,
        $convenio,
        $medicamentos,
        $tratamento,
        $prematuro,
        $problema_cardio,
        $problema_cardio_desc,
        $observacoes,
        $data_preenchimento,
        $aluno_id_aluno
    );
} else {
    $sql = "INSERT INTO ficha_saude (
        aluno_id_aluno, alergia, alergia_desc, cartao_sus, convenio, medicamentos, 
        tratamento, prematuro, problema_cardio, problema_cardio_desc, observacoes, data_preenchimento
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "isssssssssss",
        $aluno_id_aluno,
        $alergia,
        $alergia_desc,
        $cartao_sus,
        $convenio,
        $medicamentos,
        $tratamento,
        $prematuro,
        $problema_cardio,
        $problema_cardio_desc,
        $observacoes,
        $data_preenchimento
    );
}

$stmt->execute();
$stmt->close();

header("Location: ../listar.php");
exit();
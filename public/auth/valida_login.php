<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

validate_csrf($_POST['csrf_token'] ?? null);

$login = trim($_POST['login'] ?? '');
$senha = $_POST['senha'] ?? '';
error_log('LOGIN_DEBUG: senha_digitada_b64=' . base64_encode($senha) . ' len=' . strlen($senha));

if ($login === '' || $senha === '') {
    echo "<script>alert('Informe login e senha.'); window.location.href='login.php';</script>";
    exit();
}

$stmt = $conn->prepare("SELECT id_usuario, nome, senha FROM usuario WHERE email = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

error_log("LOGIN_DEBUG: email={$login} registros={$result->num_rows}");

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();
    $senhaBanco = $usuario['senha'] ?? '';
    $senhaValida = false;
    error_log("LOGIN_DEBUG: usuario={$usuario['id_usuario']} hash=" . substr($senhaBanco, 0, 10) . '...');

    if ($senhaBanco !== '') {
        $passwordInfo = password_get_info($senhaBanco);

        if (!empty($passwordInfo['algo'])) {
            // Senha já está hasheada usando password_hash
            $senhaValida = password_verify($senha, $senhaBanco);
            error_log("LOGIN_DEBUG: password_verify=" . ($senhaValida ? 'true' : 'false'));

            if ($senhaValida && password_needs_rehash($senhaBanco, PASSWORD_DEFAULT)) {
                $novoHash = password_hash($senha, PASSWORD_DEFAULT);
                $stmtUpdate = $conn->prepare("UPDATE usuario SET senha = ? WHERE id_usuario = ?");
                $stmtUpdate->bind_param("si", $novoHash, $usuario['id_usuario']);
                $stmtUpdate->execute();
            }
        } else {
            // Senha legada em texto plano: compara diretamente e converte para hash seguro
            $senhaValida = hash_equals($senhaBanco, $senha);
            error_log("LOGIN_DEBUG: legacy_plaintext=" . ($senhaValida ? 'true' : 'false'));

            if ($senhaValida) {
                $novoHash = password_hash($senha, PASSWORD_DEFAULT);
                $stmtUpdate = $conn->prepare("UPDATE usuario SET senha = ? WHERE id_usuario = ?");
                $stmtUpdate->bind_param("si", $novoHash, $usuario['id_usuario']);
                $stmtUpdate->execute();
            }
        }
    }

    if ($senhaValida) {
        error_log("LOGIN_DEBUG: autenticado={$usuario['id_usuario']}");
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario['nome'];
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        header("Location: ../index.php");
        exit();
    }
}

error_log("LOGIN_DEBUG: falha para {$login}");

echo "<script>alert('Login ou senha inválidos'); window.location.href='login.php';</script>";

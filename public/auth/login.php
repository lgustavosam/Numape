<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

if (!empty($_SESSION['usuario'])) {
    header('Location: ../index.php');
    exit();
}

$csrfToken = csrf_token();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - NUMAPE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="left">
            <img src="../assets/img/brasao.png" alt="Brasão Mongaguá">
            <p class="cidade">Piracicaba - SP</p>
        </div>
        <div class="right">
            <h1>NUMAPE</h1>
            <p class="subtitulo">Núcleo Municipal de Apoio Pedagógico de Educação Especial</p>
            <form action="valida_login.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="text" name="login" placeholder="Login" required>
                <input type="password" name="senha" placeholder="Senha" required>
                <button type="submit">Entrar</button>
            </form>
        </div>
    </div>
</body>

</html>
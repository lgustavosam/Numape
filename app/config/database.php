<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "localhost";     // IP local do servidor MySQL
$port = "3306";                // Porta padrão do MySQL
$username = "root";            // Usuário padrão do Wamp
$password = "";                // Senha padrão (em branco)
$database = "numape";          // Nome do seu banco de dados

// Criar conexão com porta especificada
$conn = new mysqli($servername, $username, $password, $database, $port);
$conn->set_charset('utf8mb4');

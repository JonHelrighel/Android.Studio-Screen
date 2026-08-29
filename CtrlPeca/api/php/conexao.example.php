<?php

// Copie este arquivo para "conexao.php" e preencha com os dados reais do seu banco.
// NUNCA cometa o arquivo "conexao.php" com credenciais reais no Git — ele já está
// listado no .gitignore deste repositório.

$servername = getenv('DB_HOST')     ?: 'localhost';
$port       = getenv('DB_PORT')     ?: 3306;
$username   = getenv('DB_USER')     ?: 'root';
$password   = getenv('DB_PASSWORD') ?: '';
$dbname     = getenv('DB_NAME')     ?: 'tipopeca';

// Cria a conexão (orientação a objetos)
$con = new mysqli($servername, $username, $password, $dbname, $port);

// Verifica a conexão
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

?>

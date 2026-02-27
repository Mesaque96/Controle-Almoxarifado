<?php
// Conexão com PostgreSQL
$host = "localhost";
$port = "5432";
$dbname = "controle_materiais";
$user = "postgres";  // Ajuste conforme sua configuração
$password = "postgres";  // Ajuste conforme sua configuração

try {
    $conexao = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

<?php
$host = "localhost";
$user = "root";
$pass = "A_TUA_SENHA_DO_DOCKER"; // Coloca a tua senha do MySQL
$dbname = "empregaja_db";
$port = 3307; // Porta mapeada no Docker

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
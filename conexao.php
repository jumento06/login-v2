<?php

$servidor = "localhost";
$porta = 3307;
$usuario = "root";
$senha = "";
$banco = "cadastro_db";

$conexao = new mysqli(
    $servidor,
    $usuario,
    $senha,
    $banco,
    $porta
);

if ($conexao->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");

?>

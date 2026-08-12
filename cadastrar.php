<?php

include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $verificar = "SELECT id FROM usuarios WHERE email = ?";

    $stmt_verificar = $conexao->prepare($verificar);
    $stmt_verificar->bind_param("s", $email);
    $stmt_verificar->execute();
    $resultado = $stmt_verificar->get_result();

    if ($resultado->num_rows > 0) {

        header("Location: index.html?cadastro=email_existente");
        exit;
    }

    $stmt_verificar->close();

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("sss", $nome, $email, $senha_hash);

    if ($stmt->execute()) {

        header("Location: index.html?cadastro=sucesso");
        exit;

    } else {

        header("Location: index.html?cadastro=erro");
        exit;
    }

    $stmt->close();
}

$conexao->close();

?>

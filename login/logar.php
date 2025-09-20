<?php
session_start();
require("../conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'campoEmailLogin', FILTER_SANITIZE_EMAIL);
    $senha = $_POST["campoSenhaLogin"];

    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE EMAIL = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && $senha === $usuario["SENHA"]) {
        $_SESSION["id"] = $usuario["IDUSUARIO"];
        $_SESSION["nome"] = $usuario["NOME"];
        $_SESSION["email"] = $usuario["EMAIL"];
        $_SESSION["is_adm"] = $usuario["IS_ADM"];
        header("Location: ../agendamento/inicial.php");
        exit;
    } else {
        header("Location: ../index.php?erro=1");
        exit;
    }
}

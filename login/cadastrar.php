<?php

session_start();

require("/xampp/htdocs/TCC/TrainingHub/Classes/Usuario.php");

$nome = htmlspecialchars($_POST["campoNome"]);
$sexo = htmlspecialchars($_POST["campoSexo"]);
$email = htmlspecialchars($_POST["campoEmailCadastro"]);
$cpf = htmlspecialchars($_POST["campoCPF"]);
$celular = htmlspecialchars($_POST["campoCelular"]);
$endereco = htmlspecialchars($_POST["campoEndereco"]);
$complemento = !empty($_POST["campoComplemento"]) ? htmlspecialchars($_POST["campoComplemento"]) : null;
$senha = htmlspecialchars($_POST["campoSenhaCadastro"]);
$user = new Usuario();

$resultado = $user->inserirUsuario($nome, $sexo, $email, $cpf, $celular, $endereco, $complemento, $senha);

if ($resultado == 'Sucesso: usuário cadastrado com sucesso') {
    echo "<script> 
        alert('$resultado'); 
        window.location.href='../index.php';
            </script>";
} else {
    echo "<script> 
        alert('$resultado'); 
        window.location.href='../index.php';
            </script>";
}

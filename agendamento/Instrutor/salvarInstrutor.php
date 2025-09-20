<?php
require("../../Classes/Instrutor.php");

$nome = htmlspecialchars($_POST["nome"]);
$sexo = htmlspecialchars($_POST["campoSexo"]);
$email = htmlspecialchars($_POST["email"]);
$cpf = htmlspecialchars($_POST["cpf"]);
$cnpj = htmlspecialchars($_POST["cnpj"]);
$celular = htmlspecialchars($_POST["celular"]);
$endereco = htmlspecialchars($_POST["endereco"]);
$formacao = htmlspecialchars($_POST["formacao"]);

$instrutor = new Instrutor();

if (!isset($_POST["idInstrutor"]) || $_POST["idInstrutor"] == 0) {
  $resultado = $instrutor->inserirInstrutor($nome, $sexo, $email, $cpf, $cnpj, $celular, $endereco, $formacao);
} else {
  $idInstrutor = (int) $_POST["idInstrutor"];
  $resultado = $instrutor->alterarInstrutor($idInstrutor, $nome, $sexo, $email, $cpf, $cnpj, $celular, $endereco, $formacao);
}

echo "<script>
    alert('$resultado');
    window.location.href='../instrutores.php'; 
    </script>";

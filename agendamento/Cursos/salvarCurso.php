<?php

require("../../Classes/Curso.php");

$nome = htmlspecialchars($_POST["campoNome"]);
$descricao = htmlspecialchars($_POST["campoDescricao"]);
$duracao = htmlspecialchars($_POST["campoDuracao"]);
$carga_horaria = htmlspecialchars($_POST["campoCargaHoraria"]);
$curso = new Curso();

if (!isset($_POST["idCurso"])) {
  $resultado = $curso->inserirCurso($nome, $descricao, $duracao, $carga_horaria);
} else {
  $idCurso = (int) $_POST["idCurso"];
  $resultado = $curso->alterarCurso($idCurso, $nome, $descricao, $duracao, $carga_horaria);
}

echo "<script>
    alert('$resultado');
    window.location.href='../cursos.php'; 
    </script>";

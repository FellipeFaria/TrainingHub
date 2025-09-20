<?php

require("../../Classes/Curso.php");
$curso = new Curso();

$idCurso = htmlspecialchars((int) ($_GET["idCurso"]));

$resultado = $curso->excluirCurso($idCurso);

echo "<script>
  alert(`$resultado`);
  window.location.href = `../cursos.php`;
</script>";

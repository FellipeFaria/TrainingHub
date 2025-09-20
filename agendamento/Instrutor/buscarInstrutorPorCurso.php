<?php
require("../../Classes/Instrutor.php");

if (isset($_GET["idCurso"])) {
  $idCurso = intval($_GET["idCurso"]);

  $instrutor = new Instrutor();
  $instrutores = $instrutor->listarInstrutorPorCurso($idCurso);

  foreach ($instrutores as $linha) {
    echo "<option value='{$linha["IDINSTRUTOR"]}'>{$linha["NOME"]}</option>";
  }
}

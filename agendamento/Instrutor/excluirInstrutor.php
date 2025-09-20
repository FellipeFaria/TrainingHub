<?php

require("../../Classes/Instrutor.php");
$instrutor = new Instrutor();

$idInstrutor = htmlspecialchars((int) ($_GET["idInstrutor"]));

$resultado = $instrutor->excluirInstrutor($idInstrutor);

echo "<script>
  alert(`$resultado`);
  window.location.href = `../instrutores.php`;
</script>";

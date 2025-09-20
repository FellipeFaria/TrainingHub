<?php

require_once "../Classes/Agenda.php";

$idAgendamento = $_GET["id"];

$agendaObj = new Agenda();

if (!isset($_GET['confirm'])) {
  echo "<script>
    if (confirm('Tem certeza que deseja excluir este agendamento?')) {
      window.location.href = '?id=" . urlencode($idAgendamento) . "&confirm=1';
    } else {
      window.location.href = 'listaAgenda.php';
    }
  </script>";
  exit();
}

if ($agendaObj->excluirAgendamento($idAgendamento)) {
  header("Location: listaAgenda.php?msg=Agendamento excluído com sucesso");
  exit();
} else {
  header("Location: listaAgenda.php?msg=Erro ao excluir agendamento");
  exit();
}

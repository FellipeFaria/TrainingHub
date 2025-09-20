<?php
session_start();

if (!isset($_SESSION["id"])) {
  echo "<script>alert('Sessão expirada. Faça login novamente.'); window.location.href = '../index.php';</script>";
  exit;
}

require("../Classes/Agenda.php");

$agenda = new Agenda();

$idAgendamento = isset($_POST["idAgendamento"]) ? (int)$_POST["idAgendamento"] : 0;
$solicitante = (int)$_SESSION["id"];
$curso = isset($_POST["campoCurso"]) ? (int)$_POST["campoCurso"] : 0;
$data_inicio = isset($_POST["campoDataInicio"]) ? trim($_POST["campoDataInicio"]) : "";
$data_fim = isset($_POST["campoDataFim"]) ? trim($_POST["campoDataFim"]) : "";
$turno = isset($_POST["campoTurno"]) ? (int)$_POST["campoTurno"] : 0;
$instrutor = isset($_POST["campoInstrutor"]) ? (int)$_POST["campoInstrutor"] : 0;

if ($curso == 0 || empty($data_inicio) || empty($data_fim) || $turno == 0 || $instrutor == 0) {
  echo "<script>alert('Por favor, preencha todos os campos obrigatórios.'); window.history.back();</script>";
  exit;
}

if ($idAgendamento > 0) {
  $resultado = $agenda->alterarAgendamento(
    $idAgendamento,
    $solicitante,
    $curso,
    $data_inicio,
    $data_fim,
    $turno,
    $instrutor
  );
} else {
  $resultado = $agenda->inserirAgendamento(
    $solicitante,
    $curso,
    $data_inicio,
    $data_fim,
    $turno,
    $instrutor
  );
}

if (strpos($resultado, 'Sucesso:') !== false) {
  $mensagem = str_replace("Sucesso:", "", $resultado);
  echo "<script>
        alert('" . trim($mensagem) . "');
        window.location.href = 'listaAgenda.php';
    </script>";
} else {
  $mensagem = str_replace("Erro:", "", $resultado);
  echo "<script>
        alert('" . trim($mensagem) . "');
        window.history.back();
    </script>";
}

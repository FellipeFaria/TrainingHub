<?php
session_start();

if (!isset($_SESSION["nome"])) {
  header("Location: ../index.php");
  exit();
}

require_once "../Classes/Agenda.php";

$agenda = new Agenda();
$agendamentos = ($_SESSION["is_adm"]) ?
  $agenda->listarAgendamentos() :
  $agenda->listarAgendamentoPorUsuario($_SESSION["id"]);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JFR | Agendamentos NR</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f5f5f5;
    }

    .header {
      text-align: center;
      margin-bottom: 30px;
    }

    .header h1 {
      color: #2c3e50;
      margin-bottom: 10px;
    }

    .agendamentos-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 25px;
      max-width: 1200px;
      margin: 20px auto;
    }

    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-header {
      background: #3498db;
      color: white;
      padding: 15px;
      min-height: 80px;
    }

    .card-header h3 {
      margin: 0;
      font-size: 1.3rem;
    }

    .card-body {
      padding: 20px;
    }

    .info-item {
      display: flex;
      margin-bottom: 12px;
      align-items: center;
    }

    .info-item i {
      width: 25px;
      color: #3498db;
      margin-right: 10px;
      text-align: center;
    }

    .info-label {
      font-weight: bold;
      color: #2c3e50;
      margin-right: 5px;
      min-width: 100px;
    }

    .card-footer {
      padding: 15px;
      background: #f8f9fa;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      align-items: center;
    }

    .btn {
      padding: 8px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      gap: 5px;
      text-decoration: none;
    }

    .btn-edit {
      background: #3498db;
      color: white;
    }

    .btn-edit:hover {
      background: #2980b9;
    }

    .btn-delete {
      background: #e74c3c;
      color: white;
    }

    .btn-delete:hover {
      background: #c0392b;
    }

    @media (max-width: 768px) {
      .agendamentos-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <?php require("../header.php"); ?>

  <div class="agendamentos-container">
    <?php foreach ($agendamentos as $agendamento):
      $hora_inicio = '';
      $hora_fim = '';

      switch ($agendamento["IDTURNO"]) {
        case 1:
          $hora_inicio = "07:00";
          break;
        case 2:
          $hora_inicio = "15:30";
          break;
        case 3:
          $hora_inicio = "23:30";
          break;
      }

      $hora_fim = date('H:i', strtotime($hora_inicio) + ($agendamento["CARGA_HORARIA"] * 3600));
      $horario_turno = $hora_inicio . " às " . $hora_fim;
    ?>
      <div class="card">
        <div class="card-header">
          <h3><?php echo htmlspecialchars($agendamento['CUR_NOME'] . " - " . htmlspecialchars($agendamento['DESCRICAO'])); ?></h3>
        </div>
        <div class="card-body">
          <div class="info-item">
            <i class="fas fa-calendar-day"></i>
            <span class="info-label">Início:</span>
            <span><?php echo htmlspecialchars(date('d/m/Y', strtotime($agendamento['DATA_INICIO']))); ?></span>
          </div>
          <div class="info-item">
            <i class="fas fa-calendar-check"></i>
            <span class="info-label">Término:</span>
            <span><?php echo htmlspecialchars(date('d/m/Y', strtotime($agendamento['DATA_TERMINO']))); ?></span>
          </div>
          <div class="info-item">
            <i class="fas fa-clock"></i>
            <span class="info-label">Turno:</span>
            <span><?php echo htmlspecialchars($horario_turno); ?></span>
          </div>
          <div class="info-item">
            <i class="fas fa-chalkboard-teacher"></i>
            <span class="info-label">Instrutor:</span>
            <span><?php echo htmlspecialchars($agendamento['INS_NOME']); ?></span>
          </div>
          <div class="info-item" style="display: <?php echo ($_SESSION["is_adm"]) ? "flex" : "none" ?>">
            <i class="fas fa-user"></i>
            <span class="info-label">Solicitante:</span>
            <span><?php echo htmlspecialchars($agendamento['USER_NOME']); ?></span>
          </div>
        </div>
        <div class="card-footer">
          <?php if (!$_SESSION["is_adm"]): ?>
            <a href="agendar.php?id=<?php echo $agendamento['IDAGENDAMENTO']; ?>" class="btn btn-edit">
              <i class="fas fa-edit"></i> Editar
            </a>
          <?php endif; ?>

          <a href="excluirAgendamento.php?id=<?php echo $agendamento['IDAGENDAMENTO']; ?>" class="btn btn-delete">
            <?php if ($_SESSION["is_adm"]): ?>
              <i class="fas fa-trash"></i> Excluir
            <?php else: ?>
              <i class="fas fa-cancel"></i> Cancelar
            <?php endif; ?>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</body>

</html>
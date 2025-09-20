<?php
session_start();
if (!isset($_SESSION["nome"])) {
  header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <title>JFR | Cursos</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: "Itim", cursive;
    }

    body {
      background-color: #f0f0f0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .page-title {
      color: #007bff;
      margin-bottom: 25px;
      text-align: center;
      font-size: 2rem;
    }

    .courses-table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 4px 8px rgba(0, 123, 255, 0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    .courses-table th,
    .courses-table td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #e0e0e0;
    }

    .courses-table th {
      background-color: #007bff;
      color: white;
      font-weight: bold;
    }

    .courses-table tr:hover {
      background-color: #f5f9ff;
    }

    .courses-table tr:last-child td {
      border-bottom: none;
    }

    .action-btn {
      padding: 8px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 0.9rem;
      transition: all 0.3s;
      margin-right: 5px;
    }

    .edit-btn {
      background-color: #ffc107;
      color: #212529;
    }

    .delete-btn {
      background-color: #dc3545;
      color: white;
    }

    .action-btn:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }

    #btnAddCurso {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: normal;
      cursor: pointer;
      margin: 20px auto 30px;
      display: block;
      transition: all 0.3s ease;
      box-shadow: 0 2px 4px rgba(0, 123, 255, 0.2);
      font-family: "Itim", cursive;
    }

    #btnAddCurso:hover {
      background-color: #0069d9;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
    }

    #btnAddCurso:active {
      transform: translateY(0);
      box-shadow: 0 1px 2px rgba(0, 123, 255, 0.2);
    }

    #btnAddCurso::before {
      content: "\f067";
      font-family: "Font Awesome 6 Free";
      font-weight: 900;
      margin-right: 8px;
    }

    @media (max-width: 768px) {
      .courses-table {
        display: block;
        overflow-x: auto;
      }

      .page-title {
        font-size: 1.5rem;
      }
    }

    @media (max-width: 480px) {

      .courses-table th,
      .courses-table td {
        padding: 10px 8px;
        font-size: 0.9rem;
      }

      .action-btn {
        padding: 6px 8px;
        font-size: 0.8rem;
      }
    }
  </style>
</head>

<body>
  <?php require("../header.php"); ?>

  <main class="main-content">
    <h1 class="page-title">Lista de Cursos</h1>

    <?php if ($_SESSION["is_adm"]) { ?>
      <button id="btnAddCurso" onclick="navegar('Cursos/formCurso.php')">Adicionar curso</button>
    <?php } ?>

    <table class="courses-table">
      <thead>
        <tr>
          <?php if ($_SESSION["is_adm"]) { ?>
            <th>ID</th>
          <?php } ?>
          <th>Nome do Curso</th>
          <th>Descrição</th>
          <th>Duração</th>
          <th>Carga Horaria</th>

          <?php if ($_SESSION["is_adm"]) { ?>
            <th>Ações</th>
          <?php } ?>
        </tr>
      </thead>
      <tbody>
        <?php
        require("../Classes/Curso.php");
        $curso = new Curso();
        $listagem = $curso->listarCursos();

        foreach ($listagem as $reg) {
          $idCurso = $reg["IDCURSO"];
          $nome = $reg["NOME"];
          $descricao = $reg["DESCRICAO"];
          $duracao = $reg["DURACAO"];
          $cargo_horaria = $reg["CARGA_HORARIA"];

        ?>
          <tr>
            <?php if ($_SESSION["is_adm"]) { ?>
              <td><?php echo $idCurso; ?></td>
            <?php } ?>
            <td><?php echo $nome; ?></td>
            <td><?php echo $descricao; ?></td>
            <td><?php echo $duracao; ?>h</td>
            <td><?php echo $cargo_horaria; ?>h</td>
            <?php if ($_SESSION["is_adm"]) { ?>
              <td>
                <button class="action-btn edit-btn" onclick="navegar('Cursos/formCurso.php', <?php echo $idCurso ?>)">
                  <i class="fas fa-edit"></i> Editar
                </button>
                <button class="action-btn delete-btn" onclick="navegar('Cursos/excluirCurso.php', <?php echo $idCurso ?>)">
                  <i class="fas fa-trash"></i> Excluir
                </button>
              </td>
            <?php } ?>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <?php if ($_SESSION["is_adm"]) { ?>
      <button id="btnAddCurso" onclick="navegar('Cursos/formCurso.php')">Adicionar curso</button>
    <?php } ?>
  </main>

  <script>
    function navegar(link, props = '') {
      window.location.href = (props) ? `${link}?idCurso=${props}` : link;
    }
  </script>
</body>

</html>
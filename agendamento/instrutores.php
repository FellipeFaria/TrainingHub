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

    #btnAddInstrutor {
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

    #btnAddInstrutor:hover {
      background-color: #0069d9;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
    }

    #btnAddInstrutor:active {
      transform: translateY(0);
      box-shadow: 0 1px 2px rgba(0, 123, 255, 0.2);
    }

    #btnAddInstrutor::before {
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
    <h1 class="page-title">Lista de Instrutores</h1>

    <?php if ($_SESSION["is_adm"]) { ?>
      <button id="btnAddInstrutor" onclick="navegar(`Instrutor/formInstrutor.php`)">Adicionar instrutor</button>
    <?php } ?>

    <table class="courses-table">
      <thead>
        <tr>
          <?php if ($_SESSION["is_adm"]) { ?>
            <th>ID</th>
          <?php } ?>
          <th>Instrutor</th>
          <th>Sexo</th>
          <th>Email</th>
          <th>CPF</th>
          <th>CNPJ</th>
          <th>Celular</th>
          <th>Endereço</th>
          <th>Formação</th>

          <?php if ($_SESSION["is_adm"]) { ?>
            <th>Ações</th>
          <?php } ?>
        </tr>
      </thead>
      <tbody>
        <?php
        require("../Classes/Instrutor.php");
        $instrutor = new Instrutor();
        $listagem = $instrutor->listarInstrutor();

        foreach ($listagem as $reg) {
          $idInstrutor = $reg["IDINSTRUTOR"];
          $nome = $reg["NOME"];
          $sexo = $reg["SEXO"];
          $email = $reg["EMAIL"];
          $cpf = $reg["CPF"];
          $cnpj = $reg["CNPJ"];
          $celular = $reg["CELULAR"];
          $endereco = $reg["ENDERECO"];
          $formacao = $reg["FORMACAO"];

        ?>
          <tr>
            <?php if ($_SESSION["is_adm"]) { ?>
              <td><?php echo $idInstrutor; ?></td>
            <?php } ?>
            <td><?php echo $nome; ?></td>
            <td><?php echo $sexo; ?></td>
            <td><?php echo $email; ?></td>
            <td><?php echo $cpf; ?></td>
            <td><?php echo $cnpj; ?></td>
            <td><?php echo $celular; ?></td>
            <td><?php echo $endereco; ?></td>
            <td><?php echo $formacao; ?></td>
            <?php if ($_SESSION["is_adm"]) { ?>
              <td>
                <button class="action-btn edit-btn" onclick="navegar(`Instrutor/formInstrutor.php`, <?php echo $idInstrutor ?>)">
                  <i class="fas fa-edit"></i> Editar
                </button>
                <button class="action-btn delete-btn" onclick="navegar(`Instrutor/excluirInstrutor.php`, <?php echo $idInstrutor ?>)">
                  <i class="fas fa-trash-alt"></i> Excluir
                </button>
              </td>
            <?php } ?>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <?php if ($_SESSION["is_adm"]) { ?>
      <button id="btnAddInstrutor" onclick="navegar(`Instrutor/formInstrutor.php`)">Adicionar instrutor</button>
    <?php } ?>
  </main>

  <script>
    function navegar(link, props = '') {
      window.location.href = (props) ? `${link}?idInstrutor=${props}` : link;
    }
  </script>
</body>

</html>
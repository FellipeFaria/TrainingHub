<?php
session_start();
if (!isset($_SESSION["nome"])) {
  header("Location: ../index.php");
}

$idCurso = 0;
$nome = "";
$descricao = "";
$duracao = "";
$cargaHoraria = "";

if (isset($_GET["idCurso"])) {
  $idCurso = htmlspecialchars($_GET["idCurso"]);
  $nome = "";
  $descricao = "";
  $duracao = 0;
  $cargaHoraria = 0;

  if ($idCurso != 0) {
    require("../../Classes/Curso.php");

    $curso = new Curso();
    $curso->consultarCurso($idCurso);
    $nome = $curso->getNome();
    $descricao = $curso->getDescricao();
    $duracao = $curso->getDuracao();
    $cargaHoraria = $curso->getCargaHoraria();
  }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <title>JFR | Cadastro de Curso</title>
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

    .form-container {
      max-width: 800px;
      margin: 30px auto;
      padding: 30px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 123, 255, 0.1);
    }

    .page-title {
      color: #007bff;
      margin-bottom: 25px;
      text-align: center;
      font-size: 2rem;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #555;
      font-size: 1.1rem;
    }

    .form-control {
      width: 100%;
      padding: 12px;
      border: 2px solid #ced4da;
      border-radius: 5px;
      font-size: 1rem;
      transition: border 0.3s;
    }

    .form-control:focus {
      outline: none;
      border-color: #007bff;
    }

    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-top: 30px;
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-primary {
      background-color: #007bff;
      color: white;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      transform: translateY(-1px);
    }

    .btn-secondary {
      background-color: #6c757d;
      color: white;
    }

    .btn-secondary:hover {
      background-color: #5a6268;
      transform: translateY(-1px);
    }

    .form-control.invalid {
      border-color: #dc3545;
      background-color: #fff3f3;
    }

    .error-message {
      color: #dc3545;
      font-size: 0.85rem;
      margin-top: 5px;
      display: none;
    }

    .error-message.show {
      display: block;
    }

    @media (max-width: 768px) {
      .form-container {
        margin: 20px;
        padding: 20px;
      }

      .page-title {
        font-size: 1.5rem;
      }
    }

    @media (max-width: 480px) {
      .form-container {
        margin: 15px;
        padding: 15px;
      }

      .form-control {
        padding: 10px;
      }

      .btn {
        padding: 10px 20px;
      }
    }
  </style>
</head>

<body>
  <?php require("../../header.php"); ?>

  <main class="main-content">
    <div class="form-container">
      <h1 class="page-title"><?php echo (isset($_GET["idCurso"])) ? 'Editar Curso' : 'Cadastrar Curso'; ?></h1>

      <form id="formCurso" action="salvarCurso.php" method="post" novalidate>
        <?php if ($idCurso != 0): ?>
          <input type="hidden" id="id" name="idCurso" value="<?php echo $idCurso ?>">
        <?php endif; ?>


        <div class="form-group">
          <label for="nome">*Nome do Curso:</label>
          <input type="text" class="form-control" id="nome" name="campoNome"
            placeholder="Nome do curso"
            value="<?php echo $nome ?>"
            oninput="validarNome(event)">
          <span class="error-message" id="nome-error"></span>
        </div>

        <div class="form-group">
          <label for="descricao">*Descrição:</label>
          <input class="form-control" id="descricao" name="campoDescricao"
            placeholder="Descrição detalhada do curso"
            oninput="validarDescricao(event)"
            value="<?php echo $descricao ?>" />
          <span class="error-message" id="descricao-error"></span>
        </div>

        <div class="form-group">
          <label for="duracao">*Duração (horas):</label>
          <input type="number" class="form-control" id="duracao" name="campoDuracao"
            placeholder="Duração em horas"
            value="<?php echo $duracao ?>"
            oninput="validarDuracao(event)">
          <span class="error-message" id="duracao-error"></span>
        </div>

        <div class="form-group">
          <label for="carga_horaria">*Carga Horária (horas):</label>
          <input type="number" class="form-control" id="carga_horaria" name="campoCargaHoraria"
            placeholder="Carga horária em horas"
            value="<?php echo $cargaHoraria ?>"
            oninput="validarCargaHoraria(event)">
          <span class="error-message" id="carga_horaria-error"></span>
        </div>

        <div class="form-actions">
          <a href="cursos.php" class="btn btn-secondary">Cancelar</a>
          <button type="submit" class="btn btn-primary"><?php echo ($idCurso == 0) ? "Salvar" : "Atualizar" ?></button>
        </div>
      </form>
    </div>

    <script>
      function validarNome(event) {
        const input = event.target;
        const errorElement = document.getElementById('nome-error');

        if (input.value.length < 3) {
          input.classList.add('invalid');
          errorElement.textContent = 'O nome deve ter pelo menos 3 caracteres';
          errorElement.classList.add('show');
          input.setCustomValidity('Nome inválido');
        } else if (input.value.length > 100) {
          input.classList.add('invalid');
          errorElement.textContent = 'O nome deve ter no máximo 100 caracteres';
          errorElement.classList.add('show');
          input.setCustomValidity('Nome inválido');
        } else {
          input.classList.remove('invalid');
          errorElement.classList.remove('show');
          input.setCustomValidity('');
        }
      }

      function validarDescricao(event) {
        const input = event.target;
        const errorElement = document.getElementById('descricao-error');

        if (input.value.length < 10) {
          input.classList.add('invalid');
          errorElement.textContent = 'A descrição deve ter pelo menos 10 caracteres';
          errorElement.classList.add('show');
          input.setCustomValidity('Descrição inválida');
        } else if (input.value.length > 500) {
          input.classList.add('invalid');
          errorElement.textContent = 'A descrição deve ter no máximo 500 caracteres';
          errorElement.classList.add('show');
          input.setCustomValidity('Descrição inválida');
        } else {
          input.classList.remove('invalid');
          errorElement.classList.remove('show');
          input.setCustomValidity('');
        }
      }

      function validarDuracao(event) {
        const input = event.target;
        const errorElement = document.getElementById('duracao-error');
        const value = parseInt(input.value);

        if (isNaN(value) || value <= 0) {
          input.classList.add('invalid');
          errorElement.textContent = 'Duração deve ser um número positivo';
          errorElement.classList.add('show');
          input.setCustomValidity('Duração inválida');
        } else if (value > 1000) {
          input.classList.add('invalid');
          errorElement.textContent = 'Duração máxima é 1000 horas';
          errorElement.classList.add('show');
          input.setCustomValidity('Duração inválida');
        } else {
          input.classList.remove('invalid');
          errorElement.classList.remove('show');
          input.setCustomValidity('');
        }

        const cargaHoraria = document.getElementById('carga_horaria');
        if (cargaHoraria.value) {
          validarCargaHoraria({
            target: cargaHoraria
          });
        }
      }

      function validarCargaHoraria(event) {
        const input = event.target;
        const errorElement = document.getElementById('carga_horaria-error');
        const value = parseInt(input.value);

        if (isNaN(value) || value <= 0) {
          input.classList.add('invalid');
          errorElement.textContent = 'Carga horária deve ser um número positivo';
          errorElement.classList.add('show');
          input.setCustomValidity('Carga horária inválida');
        } else if (value > 2000) {
          input.classList.add('invalid');
          errorElement.textContent = 'Carga horária máxima é 2000 horas';
          errorElement.classList.add('show');
          input.setCustomValidity('Carga horária inválida');
        } else {
          input.classList.remove('invalid');
          errorElement.classList.remove('show');
          input.setCustomValidity('');
        }
      }

      document.getElementById('formCurso').addEventListener('submit', function(event) {
        let formIsValid = true;

        const inputs = document.querySelectorAll('#formCurso input, #formCurso textarea');
        inputs.forEach(input => {
          const event = {
            target: input
          };
          switch (input.id) {
            case 'nome':
              validarNome(event);
              break;
            case 'descricao':
              validarDescricao(event);
              break;
            case 'duracao':
              validarDuracao(event);
              break;
            case 'carga_horaria':
              validarCargaHoraria(event);
              break;
          }

          if (input.classList.contains('invalid')) {
            formIsValid = false;
          }
        });

        if (!formIsValid) {
          event.preventDefault();
          const firstError = document.querySelector('.invalid');
          if (firstError) {
            firstError.scrollIntoView({
              behavior: 'smooth',
              block: 'center'
            });
          }
        }
      });
    </script>
  </main>
</body>

</html>
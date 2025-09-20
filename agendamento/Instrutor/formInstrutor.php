<?php
session_start();
if (!isset($_SESSION["nome"])) {
  header("Location: ../index.php");
}

require("../../Classes/Curso.php");

$idInstrutor = 0;
$nome = $sexo = $email = $cpf = $cnpj = $celular = $endereco = $formacao = "";

if (isset($_GET["idInstrutor"])) {
  $idInstrutor = htmlspecialchars($_GET["idInstrutor"]);

  if ($idInstrutor != 0) {
    require("../../Classes/Instrutor.php");
    $instrutor = new Instrutor();
    $instrutor->consultarInstrutor($idInstrutor);

    $nome = $instrutor->getNome();
    $sexo = $instrutor->getSexo();
    $email = $instrutor->getEmail();
    $cpf = $instrutor->getCpf();
    $cnpj = $instrutor->getCnpj();
    $celular = $instrutor->getCelular();
    $endereco = $instrutor->getEndereco();
    $formacao = $instrutor->getFormacao();
  }
}

$cursoObj = new Curso();
$cursos = $cursoObj->listarCursos();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>JFR | Cadastro de Instrutor</title>
  <style>
    /* mesmo estilo do formCurso */
    body {
      background-color: #f0f0f0;
      font-family: "Itim", cursive;
      margin: 0;
      padding: 0;
    }

    .form-container {
      max-width: 800px;
      margin: 30px auto;
      padding: 30px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 123, 255, 0.1);
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-size: 1.1rem;
      margin-bottom: 8px;
    }

    .form-control {
      width: 100%;
      padding: 10px;
      font-size: 1rem;
      border: 2px solid #ced4da;
      border-radius: 5px;
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .btn {
      padding: 10px 20px;
      font-size: 1rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .btn-primary {
      background-color: #007bff;
      color: white;
    }

    .btn-secondary {
      background-color: #6c757d;
      color: white;
    }

    .page-title {
      text-align: center;
      font-size: 2rem;
      margin-bottom: 20px;
    }
  </style>
</head>

<body>
  <?php require("../../header.php"); ?>

  <main class="main-content">
    <div class="form-container">
      <h1 class="page-title"><?php echo ($idInstrutor == 0) ? "Cadastrar Instrutor" : "Editar Instrutor"; ?></h1>

      <form action="salvarInstrutor.php" method="post">
        <?php if ($idInstrutor != 0): ?>
          <input type="hidden" name="idInstrutor" value="<?php echo $idInstrutor; ?>">
        <?php endif ?>

        <div class="form-group">
          <label for="nome">*Nome:</label>
          <input type="text" name="nome" id="nome" class="form-control" placeholder="Nome do instrutor" required value="<?php echo $nome; ?>">
        </div>

        <div class="form-group">
          <label for="sexo">*Sexo:</label>
          <select class="form-control" id="sexo" name="campoSexo" onchange="validarSexo(event)">
            <option value="">Selecione...</option>
            <option value="M" <?php echo ($sexo == 'M') ? 'selected' : ''; ?>>Masculino</option>
            <option value="F" <?php echo ($sexo == 'F') ? 'selected' : ''; ?>>Feminino</option>
          </select>
          <span class="error-message" id="sexo-error"></span>
        </div>

        <div class="form-group">
          <label for="email">*Email:</label>
          <input type="email" name="email" id="email" class="form-control" placeholder="Email do instrutor" required value="<?php echo $email; ?>">
        </div>

        <div class="form-group">
          <label for="cpf">*CPF:</label>
          <input type="text" name="cpf" id="cpf" class="form-control" maxlength="11" placeholder="CPF do instrutor" required value="<?php echo $cpf; ?>">
        </div>

        <div class="form-group">
          <label for="cnpj">*CNPJ:</label>
          <input type="text" name="cnpj" id="cnpj" class="form-control" maxlength="14" placeholder="CNPJ do instrutor" required value="<?php echo $cnpj; ?>">
        </div>

        <div class="form-group">
          <label for="celular">*Celular:</label>
          <input type="text" name="celular" id="celular" class="form-control" maxlength="12" placeholder="Celular do instrutor" required value="<?php echo $celular; ?>">
        </div>

        <div class="form-group">
          <label for="endereco">*Endereço:</label>
          <input type="text" name="endereco" id="endereco" class="form-control" placeholder="Endereço do instrutor" required value="<?php echo $endereco; ?>">
        </div>

        <div class="form-group">
          <label for="formacao">*Formação (Curso):</label>
          <select name="formacao" id="formacao" class="form-control" required>
            <option value="">Selecione um curso</option>
            <?php foreach ($cursos as $curso): ?>
              <option value="<?php echo $curso["IDCURSO"]; ?>" <?php echo ($formacao == $curso["IDCURSO"]) ? "selected" : ""; ?>>
                <?php echo $curso["NOME"]; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-actions">
          <a href="../instrutores.php" class="btn btn-secondary">Cancelar</a>
          <button type="submit" class="btn btn-primary"><?php echo ($idInstrutor == 0) ? "Salvar" : "Atualizar"; ?></button>
        </div>
      </form>
    </div>
  </main>
</body>

</html>
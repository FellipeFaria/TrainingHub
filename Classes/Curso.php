<?php
class Curso
{
  private $idCurso;
  private $nome;
  private $descricao;
  private $duracao;
  private $carga_horaria;

  public function setIdCurso($idCurso)
  {
    $this->idCurso = $idCurso;
  }

  public function setNome($nome)
  {
    $this->nome = $nome;
  }

  public function setDescricao($descricao)
  {
    $this->descricao = $descricao;
  }

  public function setDuracao($duracao)
  {
    $this->duracao = $duracao;
  }

  public function setCargaHoraria($carga_horaria)
  {
    $this->carga_horaria = $carga_horaria;
  }

  public function getIdCurso()
  {
    return $this->idCurso;
  }

  public function getNome()
  {
    return $this->nome;
  }

  public function getDescricao()
  {
    return $this->descricao;
  }

  public function getDuracao()
  {
    return $this->duracao;
  }

  public function getCargaHoraria()
  {
    return $this->carga_horaria;
  }

  public function inserirCurso($nome, $descricao, $duracao, $carga_horaria)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT inserirCurso(:nome, :descricao, :duracao, :carga_horaria) AS Resultado";
    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":descricao", $descricao);
    $stmt->bindParam(":duracao", $duracao);
    $stmt->bindParam(":carga_horaria", $carga_horaria);

    $stmt->execute();

    foreach ($stmt as $linha) {
      $resultado = $linha["Resultado"];
    }

    return $resultado;
  }

  public function alterarCurso($idCurso, $nome, $descricao, $duracao, $carga_horaria)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT alterarCurso(:idCurso,:nome,:descricao, :duracao, :carga_horaria) AS Resultado";

    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":idCurso", $idCurso);
    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":descricao", $descricao);
    $stmt->bindParam(":duracao", $duracao);
    $stmt->bindParam(":carga_horaria", $carga_horaria);

    $stmt->execute();

    $resultado = null;

    foreach ($stmt as $linha) {
      $resultado =  $linha["Resultado"];
    }

    return $resultado;
  }

  public function excluirCurso($idCurso)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT excluirCurso(:idCurso) AS Resultado;";

    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":idCurso", $idCurso);

    $stmt->execute();

    $resultado = null;

    foreach ($stmt as $linha) {
      $resultado =  $linha["Resultado"];
    }

    return $resultado;
  }

  public function consultarCurso($idCurso)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT * FROM curso WHERE IDCURSO=:idCurso";

    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":idCurso", $idCurso);
    $stmt->execute();

    foreach ($stmt as $linha) {
      $this->idCurso = $linha["IDCURSO"];
      $this->nome = $linha["NOME"];
      $this->descricao = $linha["DESCRICAO"];
      $this->duracao = $linha["DURACAO"];
      $this->carga_horaria = $linha["CARGA_HORARIA"];
    }
  }

  public function listarCursos()
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT * FROM curso";
    $stmt = $pdo->prepare($comando);
    $stmt->execute();
    return $stmt;
  }
}

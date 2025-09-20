<?php
class Instrutor
{
  private $idInstrutor;
  private $nome;
  private $sexo;
  private $email;
  private $cpf;
  private $cnpj;
  private $celular;
  private $endereco;
  private $formacao;

  public function setIdInstrutor($idInstrutor)
  {
    $this->idInstrutor = $idInstrutor;
  }

  public function setNome($nome)
  {
    $this->nome = $nome;
  }

  public function setSexo($sexo)
  {
    $this->sexo = $sexo;
  }

  public function setEmail($email)
  {
    $this->email = $email;
  }

  public function setCpf($cpf)
  {
    $this->cpf = $cpf;
  }

  public function setCnpj($cnpj)
  {
    $this->cnpj = $cnpj;
  }

  public function setCelular($celular)
  {
    $this->celular = $celular;
  }

  public function setEndereco($endereco)
  {
    $this->endereco = $endereco;
  }

  public function setFormacao($formacao)
  {
    $this->formacao = $formacao;
  }

  public function getIdInstrutor()
  {
    return $this->idInstrutor;
  }

  public function getNome()
  {
    return $this->nome;
  }

  public function getSexo()
  {
    return $this->sexo;
  }

  public function getEmail()
  {
    return $this->email;
  }

  public function getCpf()
  {
    return $this->cpf;
  }

  public function getCnpj()
  {
    return $this->cnpj;
  }

  public function getCelular()
  {
    return $this->celular;
  }

  public function getEndereco()
  {
    return $this->endereco;
  }

  public function getFormacao()
  {
    return $this->formacao;
  }

  public function inserirInstrutor($nome, $sexo, $email, $cpf, $cnpj, $celular, $endereco, $formacao)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT inserirInstrutor(:nome, :sexo, :email, :cpf, :cnpj, :celular, :endereco, :formacao) AS Resultado";
    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":sexo", $sexo);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":cpf", $cpf);
    $stmt->bindParam(":cnpj", $cnpj);
    $stmt->bindParam(":celular", $celular);
    $stmt->bindParam(":endereco", $endereco);
    $stmt->bindParam(":formacao", $formacao);

    $stmt->execute();

    $resultado = "";
    foreach ($stmt as $linha) {
      $resultado = $linha["Resultado"];
    }

    return $resultado;
  }

  public function alterarInstrutor($idInstrutor, $nome, $sexo, $email, $cpf, $cnpj, $celular, $endereco, $formacao)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT alterarInstrutor(:idInstrutor, :nome, :sexo, :email, :cpf, :cnpj, :celular, :endereco, :formacao) AS Resultado;";

    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":idInstrutor", $idInstrutor);
    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":sexo", $sexo);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":cpf", $cpf);
    $stmt->bindParam(":cnpj", $cnpj);
    $stmt->bindParam(":celular", $celular);
    $stmt->bindParam(":endereco", $endereco);
    $stmt->bindParam(":formacao", $formacao);

    $stmt->execute();

    $resultado = null;

    foreach ($stmt as $linha) {
      $resultado =  $linha["Resultado"];
    }

    return $resultado;
  }

  public function excluirInstrutor($idInstrutor)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT excluirInstrutor(:idInstrutor) AS Resultado;";

    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":idInstrutor", $idInstrutor);

    $stmt->execute();

    $resultado = null;

    foreach ($stmt as $linha) {
      $resultado =  $linha["Resultado"];
    }

    return $resultado;
  }

  public function consultarInstrutor($idInstrutor)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT * FROM instrutor WHERE IDINSTRUTOR=:idInstrutor";

    $stmt = $pdo->prepare($comando);

    $stmt->bindParam(":idInstrutor", $idInstrutor);
    $stmt->execute();

    foreach ($stmt as $linha) {
      $this->idInstrutor = $linha["IDINSTRUTOR"];
      $this->nome = $linha["NOME"];
      $this->sexo = $linha["SEXO"];
      $this->email = $linha["EMAIL"];
      $this->cpf = $linha["CPF"];
      $this->cnpj = $linha["CNPJ"];
      $this->celular = $linha["CELULAR"];
      $this->endereco = $linha["ENDERECO"];
      $this->formacao = $linha["FORMACAO"];
    }
  }

  public function listarInstrutor()
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT 
                  instrutor.IDINSTRUTOR,
                  instrutor.NOME,
                  instrutor.SEXO,
                  instrutor.EMAIL,
                  instrutor.CPF,
                  instrutor.CNPJ,
                  instrutor.CELULAR,
                  instrutor.ENDERECO,
                  curso.NOME AS FORMACAO
                FROM instrutor
                INNER JOIN curso ON curso.IDCURSO = instrutor.FORMACAO
                ";
    $stmt = $pdo->prepare($comando);
    $stmt->execute();
    return $stmt;
  }

  public function listarInstrutorPorCurso($idCurso)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT * FROM instrutor WHERE FORMACAO = :idCurso";

    $stmt = $pdo->prepare($comando);
    $stmt->bindParam(":idCurso", $idCurso);
    $stmt->execute();

    return $stmt;
  }
}

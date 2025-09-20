<?php
class Agenda
{
  private $idAgenda;
  private $solicitante;
  private $curso;
  private $data_inicio;
  private $data_termino;
  private $turno;
  private $instrutor;
  private $observacao;

  public function setIdAgenda($idAgenda)
  {
    $this->idAgenda = $idAgenda;
  }

  public function setSolicitante($solicitante)
  {
    $this->solicitante = $solicitante;
  }

  public function setCurso($curso)
  {
    $this->curso = $curso;
  }

  public function setDataInicio($data_inicio)
  {
    $this->data_inicio = $data_inicio;
  }

  public function setDataTermino($data_termino)
  {
    $this->data_termino = $data_termino;
  }

  public function setTurno($turno)
  {
    $this->turno = $turno;
  }

  public function setInstrutor($instrutor)
  {
    $this->instrutor = $instrutor;
  }

  public function setObservacao($observacao)
  {
    $this->observacao = $observacao;
  }

  public function getIdAgenda()
  {
    return $this->idAgenda;
  }

  public function getSolicitante()
  {
    return $this->solicitante;
  }

  public function getCurso()
  {
    return $this->curso;
  }

  public function getDataInicio()
  {
    return $this->data_inicio;
  }

  public function getDataTermino()
  {
    return $this->data_termino;
  }

  public function getTurno()
  {
    return $this->turno;
  }

  public function getInstrutor()
  {
    return $this->instrutor;
  }

  public function getObservacao()
  {
    return $this->observacao;
  }

  public function inserirAgendamento($solicitante, $curso, $data_inicio, $data_termino, $turno, $instrutor)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    try {
      $comando = "SELECT inserirAgendamento(:solicitante, :curso, :data_inicio, :data_termino, :turno, :instrutor) AS Resultado";
      $stmt = $pdo->prepare($comando);

      $stmt->bindParam(":solicitante", $solicitante, PDO::PARAM_INT);
      $stmt->bindParam(":curso", $curso, PDO::PARAM_INT);
      $stmt->bindParam(":data_inicio", $data_inicio);
      $stmt->bindParam(":data_termino", $data_termino);
      $stmt->bindParam(":turno", $turno, PDO::PARAM_INT);
      $stmt->bindParam(":instrutor", $instrutor, PDO::PARAM_INT);

      $stmt->execute();

      $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
      return $resultado['Resultado']; // Corrigido aqui

    } catch (PDOException $e) {
      error_log("Erro ao inserir agendamento: " . $e->getMessage());
      return "Erro ao cadastrar agendamento. Por favor, tente novamente.";
    }
  }

  public function alterarAgendamento($idAgendamento, $solicitante, $curso, $data_inicio, $data_termino, $turno, $instrutor)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    try {
      $comando = "SELECT alterarAgendamento(:idAgendamento, :solicitante, :curso, :data_inicio, :data_termino, :turno, :instrutor) AS Resultado";
      $stmt = $pdo->prepare($comando);

      $stmt->bindParam(":idAgendamento", $idAgendamento, PDO::PARAM_INT);
      $stmt->bindParam(":solicitante", $solicitante, PDO::PARAM_INT);
      $stmt->bindParam(":curso", $curso, PDO::PARAM_INT);
      $stmt->bindParam(":data_inicio", $data_inicio);
      $stmt->bindParam(":data_termino", $data_termino);
      $stmt->bindParam(":turno", $turno, PDO::PARAM_INT);
      $stmt->bindParam(":instrutor", $instrutor, PDO::PARAM_INT);

      $stmt->execute();

      $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
      return $resultado['Resultado'];
    } catch (PDOException $e) {
      error_log("Erro ao alterar agendamento: " . $e->getMessage());
      return "Erro ao atualizar agendamento. Por favor, tente novamente.";
    }
  }

  public function excluirAgendamento($idAgendamento)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    try {
      $comando = "SELECT excluirAgendamento(:idAgendamento) As Resultado";
      $stmt = $pdo->prepare($comando);
      $stmt->bindParam(":idAgendamento", $idAgendamento, PDO::PARAM_INT);

      $stmt->execute();

      $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
      return $resultado['Resultado'];
    } catch (PDOException $e) {
      error_log("Erro ao excluir agendamento: " . $e->getMessage());
      return false;
    }
  }

  public function consultarAgendamentos($idAgenda)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    try {
      $comando = "SELECT * FROM agendamento WHERE IDAGENDAMENTO = :idAgenda";
      $stmt = $pdo->prepare($comando);
      $stmt->bindParam(":idAgenda", $idAgenda, PDO::PARAM_INT);
      $stmt->execute();

      if ($stmt->rowCount() > 0) {
        $linha = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->idAgenda = $linha["IDAGENDAMENTO"];
        $this->solicitante = $linha["SOLICITANTE"];
        $this->curso = $linha["CURSO"];
        $this->data_inicio = $linha["DATA_INICIO"];
        $this->data_termino = $linha["DATA_TERMINO"];
        $this->turno = $linha["TURNO"];
        $this->instrutor = $linha["INSTRUTOR"];
        $this->observacao = $linha["OBSERVACAO"];
        return true;
      }
      return false;
    } catch (PDOException $e) {
      error_log("Erro ao consultar agendamento: " . $e->getMessage());
      return false;
    }
  }

  public function listarAgendamentos()
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT 
                    IDAGENDAMENTO,
                    usuario.NOME as USER_NOME,
                    curso.NOME as CUR_NOME,
                    curso.DESCRICAO,
                    DATA_INICIO,
                    DATA_TERMINO,
                    turno.IDTURNO,
                    curso.CARGA_HORARIA,
                    instrutor.NOME as INS_NOME
                FROM agendamento
                INNER JOIN usuario ON agendamento.SOLICITANTE = usuario.IDUSUARIO
                INNER JOIN curso ON agendamento.CURSO = curso.IDCURSO
                INNER JOIN turno ON agendamento.TURNO = turno.IDTURNO
                INNER JOIN instrutor ON agendamento.INSTRUTOR = instrutor.IDINSTRUTOR
              ";
    $stmt = $pdo->prepare($comando);
    $stmt->execute();
    return $stmt;
  }

  public function listarAgendamentoPorUsuario($idUsuario)
  {
    require("/xampp/htdocs/TCC/TrainingHub/conexao.php");

    $comando = "SELECT 
                  IDAGENDAMENTO,
                  curso.NOME as CUR_NOME,
                  curso.DESCRICAO,
                  DATA_INICIO,
                  DATA_TERMINO,
                  turno.IDTURNO,
                  curso.CARGA_HORARIA,
                  instrutor.NOME as INS_NOME
              FROM agendamento
              INNER JOIN curso ON agendamento.CURSO = curso.IDCURSO
              INNER JOIN turno ON agendamento.TURNO = turno.IDTURNO
              INNER JOIN instrutor ON agendamento.INSTRUTOR = instrutor.IDINSTRUTOR
              WHERE agendamento.SOLICITANTE = :idUsuario";

    $stmt = $pdo->prepare($comando);
    $stmt->bindParam(":idUsuario", $idUsuario);

    $stmt->execute();

    return $stmt;
  }
}

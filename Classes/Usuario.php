<?php

class Usuario
{
    private $idUsuario;
    private $nome;
    private $email;
    private $sexo;
    private $cpf;
    private $celular;
    private $endereco;
    private $complemento;
    private $senha;
    private $is_adm;

    public function setIdUsuario($id)
    {
        $this->idUsuario = $id;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setSexo($sexo)
    {
        $this->sexo = $sexo;
    }

    public function setCpf($cpf)
    {
        $this->cpf = $cpf;
    }

    public function setCelular($celular)
    {
        $this->celular = $celular;
    }

    public function setEndereco($endereco)
    {
        $this->endereco = $endereco;
    }

    public function setComplemento($complemento)
    {
        $this->complemento = $complemento;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
    }

    public function setIsAdm($is_adm)
    {
        $this->is_adm = $is_adm;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getSexo()
    {
        return $this->sexo;
    }

    public function getCpf()
    {
        return $this->cpf;
    }

    public function getCelular()
    {
        return $this->celular;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function getComplemento()
    {
        return $this->complemento;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function getIsAdm()
    {
        return $this->is_adm;
    }

    public function inserirUsuario($nome, $sexo, $email, $cpf, $celular, $endereco, $complemento, $senha)
    {
        require("../conexao.php");

        $comando = "SELECT inserirUsuario(:nome,:sexo,:email,:cpf,:celular,:endereco,:complemento,:senha) AS Resultado";
        $stmt = $pdo->prepare($comando);

        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":sexo", $sexo);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":cpf", $cpf);
        $stmt->bindParam(":celular", $celular);
        $stmt->bindParam(":endereco", $endereco);
        $stmt->bindParam(":complemento", $complemento);
        $stmt->bindParam(":senha", $senha);

        $stmt->execute();

        foreach ($stmt as $linha) {
            $resultado = $linha["Resultado"];
        }

        return $resultado;
    }

    public function consultarUsuario($idUsuario)
    {
        require("../conexao.php");

        $comando = "SELECT * FROM usuario WHERE IDUSUARIO=:idUsuario";

        $stmt = $pdo->prepare($comando);

        $stmt->bindParam(":idUsuario", $idUsuario);
        $stmt->execute();

        foreach ($stmt as $linha) {
            $this->idUsuario = $linha["IDUSUARIO"];
            $this->nome = $linha["NOME"];
            $this->sexo = $linha["SEXO"];
            $this->email = $linha["EMAIL"];
            $this->cpf = $linha["CPF"];
            $this->celular = $linha["CELULAR"];
            $this->endereco = $linha["ENDERECO"];
            $this->complemento = $linha["COMPLEMENTO"];
            $this->senha = $linha["SENHA"];
            $this->is_adm = $linha["IS_ADM"];
        }
    }

    public function consultarUsuarioPorEmail($email)
    {
        require("../conexao.php");

        $comando = "SELECT IDUSUARIO FROM usuario WHERE EMAIL=:email";

        $stmt = $pdo->prepare($comando);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        return $stmt;
    }

    public function listarUsuario()
    {
        require("../conexao.php");

        $comando = "SELECT * FROM usuario";
        $stmt = $pdo->prepare($comando);
        $stmt->execute();
        return $stmt;
    }
}

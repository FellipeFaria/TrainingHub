CREATE TABLE historico (
    IDHISTORICO INT PRIMARY KEY AUTO_INCREMENT,
    ACAO VARCHAR(10) NOT NULL,
    TABELA VARCHAR(50) NOT NULL,
    ID INT NOT NULL,
    DTHISTORICO DATE,
    HRHISTORICO TIME
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE usuario (
    IDUSUARIO INT AUTO_INCREMENT PRIMARY KEY,
    NOME VARCHAR(100) NOT NULL,
    EMAIL VARCHAR(100) NOT NULL UNIQUE,
    SENHA VARCHAR(255) NOT NULL,
    IS_ADM BOOLEAN DEFAULT FALSE,
    SEXO VARCHAR(1) NOT NULL,
    CPF VARCHAR(14) UNIQUE,
    CELULAR VARCHAR(15),
    ENDERECO VARCHAR(100),
    COMPLEMENTO VARCHAR(100)
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE bkpusuario (
    IDBKPUSUARIO INT PRIMARY KEY AUTO_INCREMENT,
    IDUSUARIO INT,
    NOME VARCHAR(25) NOT NULL,
    SEXO VARCHAR(1) NOT NULL,
    EMAIL VARCHAR(50) NOT NULL UNIQUE,
    CPF VARCHAR(11) NOT NULL UNIQUE,
    CELULAR VARCHAR(12) NOT NULL UNIQUE,
    ENDERECO VARCHAR(100) NOT NULL,
    COMPLEMENTO VARCHAR(100),
    SENHA VARCHAR(16) NOT NULL,
    IS_ADM BOOLEAN DEFAULT FALSE,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME,
    DTBKP DATE,
    HRBKP TIME
)ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE instrutor (
    IDINSTRUTOR INT PRIMARY KEY AUTO_INCREMENT,
    NOME VARCHAR(50) NOT NULL,
    SEXO VARCHAR(1) NOT NULL,
    EMAIL VARCHAR(50) NOT NULL UNIQUE,
    CPF VARCHAR(11) NOT NULL UNIQUE,
    CNPJ VARCHAR(14) NOT NULL UNIQUE,
    CELULAR VARCHAR(12) NOT NULL UNIQUE,
    ENDERECO VARCHAR(50) NOT NULL,
    FORMACAO INT,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME,
    FOREIGN KEY (FORMACAO) REFERENCES curso(IDCURSO)
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE bkpinstrutor (
    IDBKPINSTRUTOR INT PRIMARY KEY AUTO_INCREMENT,
    NOME VARCHAR(25) NOT NULL,
    SEXO VARCHAR(1) NOT NULL,
    EMAIL VARCHAR(50) NOT NULL UNIQUE,
    CPF VARCHAR(11) NOT NULL UNIQUE,
    CNPJ VARCHAR(14) NOT NULL UNIQUE,
    ENDERECO VARCHAR(100) NOT NULL,
    CELULAR VARCHAR(12) NOT NULL UNIQUE,
    FORMACAO INT,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME,
    DTBKP DATE,
    HRBKP TIME,
    FOREIGN KEY (FORMACAO) REFERENCES curso(IDCURSO)
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE curso (
    IDCURSO INT PRIMARY KEY AUTO_INCREMENT,
    NOME VARCHAR(50) NOT NULL,
    DESCRICAO VARCHAR(200) NOT NULL,
    DURACAO INT NOT NULL,
    CARGA_HORARIA INT NOT NULL,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE bkpcurso (
    IDBKPCURSO INT PRIMARY KEY AUTO_INCREMENT,
    IDCURSO INT,
    NOME VARCHAR(50) NOT NULL,
    DESCRICAO VARCHAR(200) NOT NULL,
    DURACAO VARCHAR(50) NOT NULL,
    CARGA_HORARIA INT NOT NULL,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME,
    DTBKP DATE,
    HRBKP TIME
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE turno (
    IDTURNO INT PRIMARY KEY AUTO_INCREMENT,
    NOME VARCHAR(100) NOT NULL UNIQUE,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE bkpturno (
    IDBKPTURNO INT PRIMARY KEY AUTO_INCREMENT,
    IDTURNO INT,
    NOME VARCHAR(100) NOT NULL UNIQUE,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME,
    DTBKP DATE,
    HRBKP TIME
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE agendamento (
    IDAGENDAMENTO INT PRIMARY KEY AUTO_INCREMENT,
    SOLICITANTE INT,
    CURSO INT,
    DATA_INICIO DATE NOT NULL,
    DATA_TERMINO DATE NOT NULL,
    TURNO INT,
    INSTRUTOR INT,
    OBSERVACAO VARCHAR(500),
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME,
    FOREIGN KEY (SOLICITANTE) REFERENCES usuario(IDUSUARIO),
    FOREIGN KEY (CURSO) REFERENCES curso(IDCURSO),
    FOREIGN KEY (TURNO) REFERENCES turno(IDTURNO),
    FOREIGN KEY (INSTRUTOR) REFERENCES instrutor(IDINSTRUTOR)
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

CREATE TABLE bkpagendamento (
    IDBKPAGENDAMENTO INT PRIMARY KEY AUTO_INCREMENT,
    IDAGENDAMENTO INT,
    SOLICITANTE VARCHAR(50) NOT NULL,
    CURSO INT,
    DATA_INICIO DATE NOT NULL,
    DATA_TERMINO DATE NOT NULL,
    TURNO INT,
    INSTRUTOR INT,
    OBSERVACAO VARCHAR(500),
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

DROP TRIGGER IF EXISTS antesInserirUsuario;
DELIMITER $$
CREATE TRIGGER antesInserirUsuario BEFORE INSERT ON usuario FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.SEXO = UPPER(NEW.SEXO);
    SET NEW.ENDERECO = UPPER(NEW.ENDERECO);

    if locate("@jfr.br.com", NEW.EMAIL) > 0 then
        SET NEW.IS_ADM = TRUE;
    end if;
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesAlterarUsuario;
DELIMITER $$
CREATE TRIGGER antesAlterarUsuario BEFORE UPDATE ON usuario FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.SEXO = UPPER(NEW.SEXO);
    SET NEW.ENDERECO = UPPER(NEW.ENDERECO);
    SET NEW.DTUPDATE = CURRENT_DATE();
    SET NEW.HRUPDATE = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisInserirUsuario;
DELIMITER $$
CREATE TRIGGER depoisInserirUsuario AFTER INSERT ON usuario FOR EACH ROW
BEGIN 
    INSERT INTO bkpusuario (IDUSUARIO, NOME, SEXO, EMAIL, CPF, CELULAR, ENDERECO, SENHA, IS_ADM, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE) 
    VALUES 
    (
        NEW.IDUSUARIO,
        NEW.NOME,
        NEW.SEXO,
        NEW.EMAIL,
        NEW.CPF,
        NEW.CELULAR,
        NEW.ENDERECO,
        NEW.SENHA,
        NEW.IS_ADM,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("INSERT", "usuario", NEW.IDUSUARIO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisAlterarUsuario;
DELIMITER $$
CREATE TRIGGER depoisAlterarUsuario AFTER UPDATE ON usuario FOR EACH ROW
BEGIN 
    INSERT INTO bkpusuario (IDUSUARIO, NOME, SEXO, EMAIL, CPF, CELULAR, ENDERECO, SENHA, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE) 
    VALUES 
    (
        NEW.IDUSUARIO,
        NEW.NOME,
        NEW.SEXO,
        NEW.EMAIL,
        NEW.CPF,
        NEW.CELULAR,
        NEW.ENDERECO,
        NEW.SENHA,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("UPDATE", "usuario", NEW.IDUSUARIO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisExcluirUsuario;
DELIMITER $$
CREATE TRIGGER depoisExcluirUsuario AFTER DELETE ON usuario FOR EACH ROW
BEGIN 
    INSERT INTO bkpusuario (IDUSUARIO, NOME, SEXO, EMAIL, CPF, CELULAR, ENDERECO, SENHA, IS_ADM,DTINSERT, HRINSERT, DTUPDATE, HRUPDATE) 
    VALUES 
    (
        OLD.IDUSUARIO,
        OLD.NOME,
        OLD.SEXO,
        OLD.EMAIL,
        OLD.CPF,
        OLD.CELULAR,
        OLD.ENDERECO,
        OLD.SENHA,
        OLD.IS_ADM,
        OLD.DTINSERT,
        OLD.HRINSERT,
        OLD.DTUPDATE,
        OLD.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("DELETE", "usuario", OLD.IDUSUARIO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirInstrutor;
DELIMITER $$
CREATE TRIGGER antesInserirInstrutor BEFORE INSERT ON instrutor FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.SEXO = UPPER(NEW.SEXO);
    SET NEW.ENDERECO = UPPER(NEW.ENDERECO);
    SET NEW.FORMACAO = UPPER(NEW.FORMACAO);
    SET NEW.DTINSERT = CURRENT_DATE();
    SET NEW.HRINSERT = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesAlterarInstrutor;
DELIMITER $$
CREATE TRIGGER antesAlterarInstrutor BEFORE UPDATE ON instrutor FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.SEXO = UPPER(NEW.SEXO);
    SET NEW.ENDERECO = UPPER(NEW.ENDERECO);
    SET NEW.FORMACAO = UPPER(NEW.FORMACAO);
    SET NEW.DTUPDATE = CURRENT_DATE();
    SET NEW.HRUPDATE = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisInserirInstrutor;
DELIMITER $$
CREATE TRIGGER depoisInserirInstrutor AFTER INSERT ON instrutor FOR EACH ROW
BEGIN 
    INSERT INTO bkpinstrutor (IDINSTRUTOR, NOME, SEXO, EMAIL, CPF, CNPJ, CELULAR, ENDERECO, FORMACAO, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE) 
    VALUES 
    (
        NEW.IDINSTRUTOR,
        NEW.NOME,
        NEW.SEXO,
        NEW.EMAIL,
        NEW.CPF,
        NEW.CNPJ,
        NEW.CELULAR,
        NEW.ENDERECO,
        NEW.FORMACAO,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("INSERT", "instrutor", NEW.IDINSTRUTOR);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisAlterarInstrutor;
DELIMITER $$
CREATE TRIGGER depoisAlterarInstrutor AFTER UPDATE ON instrutor FOR EACH ROW
BEGIN 
    INSERT INTO bkpinstrutor (IDINSTRUTOR, NOME, SEXO, EMAIL, CPF, CNPJ, CELULAR, ENDERECO, FORMACAO, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE) 
    VALUES 
    (
        NEW.IDINSTRUTOR,
        NEW.NOME,
        NEW.SEXO,
        NEW.EMAIL,
        NEW.CPF,
        NEW.CNPJ,
        NEW.CELULAR,
        NEW.ENDERECO,
        NEW.FORMACAO,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("UPDATE", "instrutor", NEW.IDINSTRUTOR);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisExcluirInstrutor;
DELIMITER $$
CREATE TRIGGER depoisExcluirInstrutor AFTER DELETE ON instrutor FOR EACH ROW
BEGIN 
    INSERT INTO bkpinstrutor (IDINSTRUTOR, NOME, SEXO, EMAIL, CPF, CNPJ, CELULAR, ENDERECO, FORMACAO, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE) 
    VALUES 
    (
        OLD.IDINSTRUTOR,
        OLD.NOME,
        OLD.SEXO,
        OLD.EMAIL,
        OLD.CPF,
        OLD.CNPJ,
        OLD.CELULAR,
        OLD.ENDERECO,
        OLD.FORMACAO,
        OLD.DTINSERT,
        OLD.HRINSERT,
        OLD.DTUPDATE,
        OLD.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("DELETE", "instrutor", OLD.IDINSTRUTOR);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirCurso;
DELIMITER $$
CREATE TRIGGER antesInserirCurso BEFORE INSERT ON curso FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.DTINSERT = CURRENT_DATE();
    SET NEW.HRINSERT = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesAlterarCurso;
DELIMITER $$
CREATE TRIGGER antesAlterarCurso BEFORE UPDATE ON curso FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.DTUPDATE = CURRENT_DATE();
    SET NEW.HRUPDATE = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisInserirCurso;
DELIMITER $$
CREATE TRIGGER depoisInserirCurso AFTER INSERT ON curso FOR EACH ROW
BEGIN 
    INSERT INTO bkpcurso (IDCURSO, NOME, DESCRICAO, DURACAO, CARGA_HORARIA, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        NEW.IDCURSO,
        NEW.NOME,
        NEW.DESCRICAO,
        NEW.DURACAO,
        NEW.CARGA_HORARIA,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("INSERT", "curso", NEW.IDCURSO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisAlterarCurso;
DELIMITER $$
CREATE TRIGGER depoisAlterarCurso AFTER UPDATE ON curso FOR EACH ROW
BEGIN 
    INSERT INTO bkpcurso (IDCURSO, NOME, DESCRICAO, DURACAO, CARGA_HORARIA, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        NEW.IDCURSO,
        NEW.NOME,
        NEW.DESCRICAO,
        NEW.DURACAO,
        NEW.CARGA_HORARIA,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("UPDATE", "curso", NEW.IDCURSO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisExcluirCurso;
DELIMITER $$
CREATE TRIGGER depoisExcluirCurso AFTER DELETE ON curso FOR EACH ROW
BEGIN 
    INSERT INTO bkpcurso (IDCURSO, NOME, DESCRICAO, DURACAO, CARGA_HORARIA, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        OLD.IDCURSO,
        OLD.NOME,
        OLD.DESCRICAO,
        OLD.DURACAO,
        OLD.CARGA_HORARIA,
        OLD.DTINSERT,
        OLD.HRINSERT,
        OLD.DTUPDATE,
        OLD.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("DELETE", "curso", OLD.IDCURSO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirTurno;
DELIMITER $$
CREATE TRIGGER antesInserirTurno BEFORE INSERT ON turno FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.DTINSERT = CURRENT_DATE();
    SET NEW.HRINSERT = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesAlterarTurno;
DELIMITER $$
CREATE TRIGGER antesAlterarTurno BEFORE UPDATE ON turno FOR EACH ROW
BEGIN 
    SET NEW.NOME = UPPER(NEW.NOME);
    SET NEW.DTUPDATE = CURRENT_DATE();
    SET NEW.HRUPDATE = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisInserirTurno;
DELIMITER $$
CREATE TRIGGER depoisInserirTurno AFTER INSERT ON turno FOR EACH ROW
BEGIN 
    INSERT INTO bkpturno (IDTURNO, NOME, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        NEW.IDTURNO,
        NEW.NOME,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("INSERT", "turno", NEW.IDTURNO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisAlterarTurno;
DELIMITER $$
CREATE TRIGGER depoisAlterarTurno AFTER UPDATE ON turno FOR EACH ROW
BEGIN 
    INSERT INTO bkpturno (IDTURNO, NOME, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        NEW.IDTURNO,
        NEW.NOME,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("UPDATE", "turno", NEW.IDTURNO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisExcluirTurno;
DELIMITER $$
CREATE TRIGGER depoisExcluirTurno AFTER DELETE ON turno FOR EACH ROW
BEGIN 
    INSERT INTO bkpturno (IDTURNO, NOME, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        OLD.IDTURNO,
        OLD.NOME,
        OLD.DTINSERT,
        OLD.HRINSERT,
        OLD.DTUPDATE,
        OLD.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("DELETE", "turno", OLD.IDTURNO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirAgendamento;
DELIMITER $$
CREATE TRIGGER antesInserirAgendamento BEFORE INSERT ON agendamento FOR EACH ROW
BEGIN
    SET NEW.DTINSERT = CURRENT_DATE();
    SET NEW.HRINSERT = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesAlterarAgendamento;
DELIMITER $$
CREATE TRIGGER antesAlterarAgendamento BEFORE UPDATE ON agendamento FOR EACH ROW
BEGIN
    SET NEW.DTUPDATE = CURRENT_DATE();
    SET NEW.HRUPDATE = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirBkpusuario;
DELIMITER $$
CREATE TRIGGER antesInserirBkpusuario BEFORE INSERT ON bkpusuario FOR EACH ROW
BEGIN
	SET NEW.DTBKP = CURRENT_DATE();
	SET NEW.HRBKP = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisInserirAgendamento;
DELIMITER $$
CREATE TRIGGER depoisInserirAgendamento AFTER INSERT ON agendamento FOR EACH ROW
BEGIN 
    INSERT INTO bkpagendamento (IDAGENDAMENTO, SOLICITANTE, CURSO, DATA_INICIO, DATA_TERMINO, TURNO, INSTRUTOR, OBSERVACAO, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        NEW.IDAGENDAMENTO,
        NEW.SOLICITANTE,
        NEW.CURSO,
        NEW.DATA_INICIO,
        NEW.DATA_TERMINO,
        NEW.TURNO,
        NEW.INSTRUTOR,
        NEW.OBSERVACAO,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("INSERT", "agendamento", NEW.IDAGENDAMENTO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisAlterarAgendamento;
DELIMITER $$
CREATE TRIGGER depoisAlterarAgendamento AFTER UPDATE ON agendamento FOR EACH ROW
BEGIN 
    INSERT INTO bkpagendamento (IDAGENDAMENTO, SOLICITANTE, CURSO, DATA_INICIO, DATA_TERMINO, TURNO, INSTRUTOR, OBSERVACAO, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        NEW.IDAGENDAMENTO,
        NEW.SOLICITANTE,
        NEW.CURSO,
        NEW.DATA_INICIO,
        NEW.DATA_TERMINO,
        NEW.TURNO,
        NEW.INSTRUTOR,
        NEW.OBSERVACAO,
        NEW.DTINSERT,
        NEW.HRINSERT,
        NEW.DTUPDATE,
        NEW.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("UPDATE", "agendamento", NEW.IDAGENDAMENTO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS depoisExcluirAgendamento;
DELIMITER $$
CREATE TRIGGER depoisExcluirAgendamento AFTER DELETE ON agendamento FOR EACH ROW
BEGIN 
    INSERT INTO bkpagendamento (IDAGENDAMENTO, SOLICITANTE, CURSO, DATA_INICIO, DATA_TERMINO, TURNO, INSTRUTOR, OBSERVACAO, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE)
    VALUES (
        OLD.IDAGENDAMENTO,
        OLD.SOLICITANTE,
        OLD.CURSO,
        OLD.DATA_INICIO,
        OLD.DATA_TERMINO,
        OLD.TURNO,
        OLD.INSTRUTOR,
        OLD.OBSERVACAO,
        OLD.DTINSERT,
        OLD.HRINSERT,
        OLD.DTUPDATE,
        OLD.HRUPDATE
    );

    INSERT INTO historico (ACAO, TABELA, ID) VALUES ("DELETE", "agendamento", OLD.IDAGENDAMENTO);
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirBkpinstrutor;
DELIMITER $$
CREATE TRIGGER antesInserirBkpinstrutor BEFORE INSERT ON bkpinstrutor FOR EACH ROW
BEGIN
	SET NEW.DTBKP = CURRENT_DATE();
	SET NEW.HRBKP = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirBkpturno;
DELIMITER $$
CREATE TRIGGER antesInserirBkpturno BEFORE INSERT ON bkpturno FOR EACH ROW
BEGIN
	SET NEW.DTBKP = CURRENT_DATE();
	SET NEW.HRBKP = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirBkpcurso;
DELIMITER $$
CREATE TRIGGER antesInserirBkpcurso BEFORE INSERT ON bkpcurso FOR EACH ROW
BEGIN
	SET NEW.DTBKP = CURRENT_DATE();
	SET NEW.HRBKP = CURRENT_TIME();
END $$
DELIMITER ;

DROP TRIGGER IF EXISTS antesInserirBkpagendamento;
DELIMITER $$
CREATE TRIGGER antesInserirBkpagendamento BEFORE INSERT ON bkpagendamento FOR EACH ROW
BEGIN
	SET NEW.DTBKP = CURRENT_DATE();
	SET NEW.HRBKP = CURRENT_TIME();
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS inserirUsuario;
DELIMITER $$
CREATE FUNCTION inserirUsuario(pNOME VARCHAR(25), pSEXO VARCHAR(20), pEMAIL VARCHAR(50), pCPF VARCHAR(11), pCELULAR VARCHAR(12), pENDERECO VARCHAR(100), pCOMPLEMENTO VARCHAR(100), pSENHA VARCHAR(16)) RETURNS TEXT DETERMINISTIC
BEGIN
    DECLARE textoResultado TEXT;

    if CHAR_LENGTH(pNOME) < 4 then
        SET textoResultado = 'Erro: O nome deve ter pelomenos 4 caracteres';
    elseif CHAR_LENGTH(pEMAIL) < 13 then
        SET textoResultado = 'Erro: O email deve ter pelomenos 13 caracteres';
    elseif CHAR_LENGTH(pCPF) != 11 then
        SET textoResultado = 'Erro: O CPF deve ter exatamente 11 caracteres';
    elseif CHAR_LENGTH(pCELULAR) < 11 then
        SET textoResultado = 'Erro: A senha deve ter pelomenos 11 caracteres';
    elseif CHAR_LENGTH(pCELULAR) > 12 then
        SET textoResultado = 'Erro: A senha deve ter no maximo 12 caracteres';
    elseif CHAR_LENGTH(pENDERECO) < 10 then
        SET textoResultado = 'Erro: O endereço deve ter pelomenos 10 caracteres';
    elseif CHAR_LENGTH(pCOMPLEMENTO) < 4 then
        SET textoResultado = 'Erro: O complemento deve ter pelomenos 4 caracteres';
    elseif CHAR_LENGTH(pSENHA) < 8 then
        SET textoResultado = 'Erro: A senha deve ter pelomenos 8 caracteres';
    elseif pNOME not REGEXP '^[A-Za-zÀ-ÿ ]+$' then
        SET textoResultado = 'Erro: O nome deve conter apenas letras (incluindo acentuação e cedilha)';
    elseif pEMAIL not REGEXP '^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$' then
        SET textoResultado = 'Erro: Não é permitidido espaços no email.';
    elseif pCPF not REGEXP '^[0-9 ]*$' then
        SET textoResultado = 'Erro: O CPF deve conter apenas números';
    elseif pCELULAR not REGEXP '^[0-9 ]*$' then
        SET textoResultado = 'Erro: O número de celular deve conter apenas números';
    elseif (select count(*) from usuario where NOME = pNOME) > 0 then
        SET textoResultado = 'Erro: Este nome de usuário ja está sendo utilizado';
    elseif (select count(*) from usuario where EMAIL = pEMAIL) > 0 then
        SET textoResultado = 'Erro: Esse email já existe';
    else 
        INSERT INTO usuario (NOME, SEXO, EMAIL, CPF, CELULAR, ENDERECO, COMPLEMENTO, SENHA) VALUES (
            pNOME, pSEXO, pEMAIL, pCPF, pCELULAR, pENDERECO, pCOMPLEMENTO, pSENHA);
        
        SET textoResultado = 'Sucesso: usuário cadastrado com sucesso';
    end if;

    RETURN textoResultado;
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS alterarUsuario;
DELIMITER $$
CREATE FUNCTION alterarUsuario(pIDUSUARIO INT, pNOME VARCHAR(25), pCELULAR VARCHAR(12), pENDERECO VARCHAR(100), pCOMPLEMENTO VARCHAR(100), pSENHA VARCHAR(16)) RETURNS TEXT DETERMINISTIC
BEGIN 
    DECLARE textoResultado TEXT;

    if (select count(*) from usuario where IDUSUARIO=pIDUSUARIO) = 0 then
        SET textoResultado = 'Erro: Esse ID não existe';
    elseif CHAR_LENGTH(pNOME) < 4 then
        SET textoResultado = 'Erro: O nome deve ter pelomenos 4 caracteres';
    elseif CHAR_LENGTH(pCELULAR) < 11 then
        SET textoResultado = 'Erro: A senha deve ter pelomenos 11 caracteres';
    elseif CHAR_LENGTH(pCELULAR) > 12 then
        SET textoResultado = 'Erro: A senha deve ter no maximo 12 caracteres';
    elseif CHAR_LENGTH(pENDERECO) < 10 then
        SET textoResultado = 'Erro: O endereço deve ter pelomenos 10 caracteres';
    elseif CHAR_LENGTH(pCOMPLEMENTO) < 4 then
        SET textoResultado = 'Erro: O complemento deve ter pelomenos 4 caracteres';
    elseif CHAR_LENGTH(pSENHA) < 8 then
        SET textoResultado = 'Erro: A senha deve ter pelomenos 8 caracteres';
    elseif pNOME not REGEXP '^[A-Za-zÀ-ÿ ]+$' then
        SET textoResultado = 'Erro: O nome deve conter apenas letras (incluindo acentuação e cedilha)';
    elseif pCELULAR not REGEXP '^[0-9 ]*$' then
        SET textoResultado = 'Erro: O número de celular deve conter apenas números';
    elseif (select count(*) from usuario where NOME = pNOME) > 0 then
        SET textoResultado = 'Erro: Este nome de usuário ja está sendo utilizado';
    else
        UPDATE usuario SET NOME=pNOME, SENHA=pSENHA, CELULAR=pCELULAR, ENDERECO=pENDERECO, COMPLEMENTO=pCOMPLEMENTO WHERE IDUSUARIO=pIDUSUARIO;
        SET textoResultado = 'Sucesso: O usuário foi atualizado com sucesso';
    end if;

    RETURN textoResultado;
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS inserirInstrutor;
DELIMITER $$
CREATE FUNCTION inserirInstrutor(
    pNOME VARCHAR(50),
    pSEXO VARCHAR(1),
    pEMAIL VARCHAR(50),
    pCPF VARCHAR(11),
    pCNPJ VARCHAR(14),
    pCELULAR VARCHAR(12),
    pENDERECO VARCHAR(100),
    pFORMACAO INT
) RETURNS TEXT DETERMINISTIC
BEGIN 
    DECLARE textoResultado TEXT;
    
    IF CHAR_LENGTH(pNOME) < 4 THEN
        SET textoResultado = 'Erro: Nome muito curto (mínimo 4 caracteres)';
    ELSEIF pSEXO NOT IN ('M', 'F', 'O') THEN
        SET textoResultado = 'Erro: Sexo inválido (use M, F ou O)';
    ELSEIF pEMAIL NOT LIKE '%@%.%' THEN
        SET textoResultado = 'Erro: Formato de email inválido';
    ELSEIF EXISTS (SELECT 1 FROM instrutor WHERE EMAIL = pEMAIL) THEN
        SET textoResultado = 'Erro: Email já cadastrado';
    ELSEIF CHAR_LENGTH(pCPF) != 11 OR pCPF REGEXP '[^0-9]' THEN
        SET textoResultado = 'Erro: CPF deve ter 11 dígitos numéricos';
    ELSEIF CHAR_LENGTH(pCNPJ) != 14 OR pCNPJ REGEXP '[^0-9]' THEN
        SET textoResultado = 'Erro: CNPJ deve ter 14 dígitos numéricos';
    ELSEIF CHAR_LENGTH(pCELULAR) < 11 OR pCELULAR REGEXP '[^0-9]' THEN
        SET textoResultado = 'Erro: Celular inválido (mínimo 11 dígitos)';
    ELSEIF CHAR_LENGTH(pENDERECO) < 10 THEN
        SET textoResultado = 'Erro: Endereço muito curto (mínimo 10 caracteres)';
    ELSE
        INSERT INTO instrutor (
            NOME, SEXO, EMAIL, CPF, CNPJ, CELULAR, ENDERECO, FORMACAO,
            DTINSERT, HRINSERT
        ) VALUES (
            pNOME, pSEXO, pEMAIL, pCPF, pCNPJ, pCELULAR, pENDERECO, pFORMACAO,
            CURDATE(), CURTIME()
        );
        SET textoResultado = 'Instrutor cadastrado com sucesso!';
    END IF;
    
    RETURN textoResultado;
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS alterarInstrutor;
DELIMITER $$
CREATE FUNCTION alterarInstrutor(
    pIDINSTRUTOR INT,   
    pNOME VARCHAR(50),
    pSEXO VARCHAR(1),
    pEMAIL VARCHAR(50),
    pCPF VARCHAR(11),
    pCNPJ VARCHAR(14),
    pCELULAR VARCHAR(12),
    pENDERECO VARCHAR(100),
    pFORMACAO INT) RETURNS TEXT DETERMINISTIC
BEGIN 
        DECLARE textoResultado TEXT;
    
    -- Validações básicas
    IF CHAR_LENGTH(pNOME) < 4 THEN
        SET textoResultado = 'Erro: Nome muito curto (mínimo 4 caracteres)';
    ELSEIF pSEXO NOT IN ('M', 'F', 'O') THEN
        SET textoResultado = 'Erro: Sexo inválido (use M, F ou O)';
    ELSEIF pEMAIL NOT LIKE '%@%.%' THEN
        SET textoResultado = 'Erro: Formato de email inválido';
    ELSEIF CHAR_LENGTH(pCPF) != 11 OR pCPF REGEXP '[^0-9]' THEN
        SET textoResultado = 'Erro: CPF deve ter 11 dígitos numéricos';
    ELSEIF CHAR_LENGTH(pCNPJ) != 14 OR pCNPJ REGEXP '[^0-9]' THEN
        SET textoResultado = 'Erro: CNPJ deve ter 14 dígitos numéricos';
    ELSEIF CHAR_LENGTH(pCELULAR) < 11 OR pCELULAR REGEXP '[^0-9]' THEN
        SET textoResultado = 'Erro: Celular inválido (mínimo 11 dígitos)';
    ELSEIF CHAR_LENGTH(pENDERECO) < 10 THEN
        SET textoResultado = 'Erro: Endereço muito curto (mínimo 10 caracteres)';
    ELSE
        UPDATE instrutor 
        SET NOME=pNOME, EMAIL=pEMAIL, CELULAR=pCELULAR, ENDERECO=pENDERECO, FORMACAO=pFORMACAO 
        WHERE IDINSTRUTOR=pIDINSTRUTOR;

        SET textoResultado = 'Instrutor alterado com sucesso!';
    END IF;
    
    RETURN textoResultado;
END $$
DELIMITER ;



DROP FUNCTION IF EXISTS excluirInstrutor;
DELIMITER $$                             
CREATE FUNCTION excluirInstrutor (pIDINSTRUTOR INT) RETURNS TEXT DETERMINISTIC
BEGIN
    DECLARE vRETORNO TEXT;

    IF (SELECT COUNT(*) FROM instrutor WHERE IDINSTRUTOR = pIDINSTRUTOR) = 0 THEN
        SET vRETORNO = 'Erro: O instrutor com o ID informado não existe.';
    ELSE
        DELETE FROM instrutor WHERE IDINSTRUTOR = pIDINSTRUTOR;        
        SET vRETORNO = 'Sucesso: O instrutor foi excluído corretamente.';
    END IF;

    RETURN vRETORNO;
END$$
DELIMITER ;


DROP FUNCTION IF EXISTS inserirCurso;
DELIMITER $$
CREATE FUNCTION inserirCurso(pNOME VARCHAR(50), pDESCRICAO VARCHAR(200), pDURACAO INT, pCARGA_HORARIA INT) RETURNS TEXT DETERMINISTIC
BEGIN 
    DECLARE textoResultado TEXT;

    IF (SELECT COUNT(*) FROM curso WHERE NOME = pNOME) > 0 THEN
        SET textoResultado = 'Erro: Curso já cadastrado';
    ELSEIF CHAR_LENGTH(pNOME) < 4 THEN
        SET textoResultado = 'Erro: O nome deve ter pelo menos 4 caracteres';
    ELSEIF CHAR_LENGTH(pDESCRICAO) < 10 THEN
        SET textoResultado = 'Erro: A descrição deve ter pelo menos 10 caracteres';
    ELSEIF pCARGA_HORARIA < 4 THEN
        SET textoResultado = 'Erro: A carga horária maxima é 4 horas';
    ELSEIF pCARGA_HORARIA > 8 THEN
        SET textoResultado = 'Erro: A carga horária maxima é 8 horas';
    ELSE
        INSERT INTO curso (NOME, DESCRICAO, DURACAO, CARGA_HORARIA)
        VALUES (pNOME, pDESCRICAO, pDURACAO, pCARGA_HORARIA);
        SET textoResultado = 'Sucesso: Curso cadastrado com sucesso';
    END IF;

    RETURN textoResultado;
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS alterarCurso;
DELIMITER $$
CREATE FUNCTION alterarCurso(pIDCURSO INT, pNOME VARCHAR(50), pDESCRICAO VARCHAR(200), pDURACAO INT, pCARGA_HORARIA INT) RETURNS TEXT DETERMINISTIC
BEGIN 
    DECLARE textoResultado TEXT;

    if (select count(*) from curso where IDCURSO=pIDCURSO) = 0 then
        SET textoResultado = 'Erro: Esse ID não existe';
    ELSEIF CHAR_LENGTH(pNOME) < 4 THEN
        SET textoResultado = 'Erro: O nome deve ter pelo menos 4 caracteres';
    ELSEIF CHAR_LENGTH(pDESCRICAO) < 10 THEN
        SET textoResultado = 'Erro: A descrição deve ter pelo menos 10 caracteres';
    ELSEIF pDESCRICAO NOT REGEXP '^[A-Za-zÀ-ÿ0-9 ]+$' THEN
        SET textoResultado = 'Erro: A descrição não pode conter caracteres especiais';
    ELSEIF pCARGA_HORARIA < 4 THEN
        SET textoResultado = 'Erro: A carga horária maxima é 4 horas';
    ELSEIF pCARGA_HORARIA > 8 THEN
        SET textoResultado = 'Erro: A carga horária maxima é 8 horas';
    ELSE
        UPDATE curso SET NOME=pNOME, DESCRICAO=pDESCRICAO, DURACAO=pDURACAO, CARGA_HORARIA=pCARGA_HORARIA WHERE IDCURSO=pIDCURSO;
        SET textoResultado = 'Sucesso: Curso alterado com sucesso';
    END IF;

    RETURN textoResultado;
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS excluirCurso;
DELIMITER $$                             
CREATE FUNCTION excluirCurso (pIDCURSO INT) RETURNS TEXT DETERMINISTIC
BEGIN
    DECLARE vRETORNO TEXT;

    IF (SELECT COUNT(*) FROM curso WHERE IDCURSO = pIDCURSO) = 0 THEN
        SET vRETORNO = 'Erro: O curso com o ID informado não existe.';
    ELSE
        DELETE FROM curso WHERE IDCURSO = pIDCURSO;        
        SET vRETORNO = 'Sucesso: O curso foi excluído corretamente.';
    END IF;

    RETURN vRETORNO;
END$$
DELIMITER ;

DROP FUNCTION IF EXISTS inserirAgendamento;
DELIMITER $$
CREATE FUNCTION inserirAgendamento(pSOLICITANTE VARCHAR(50), pCURSO INT, pDATA_INICIO DATE, pDATA_TERMINO DATE, pTURNO INT, pINSTRUTOR INT) RETURNS TEXT DETERMINISTIC
BEGIN 
    DECLARE textoResultado TEXT;

    INSERT agendamento (SOLICITANTE, CURSO, DATA_INICIO, DATA_TERMINO, TURNO, INSTRUTOR) VALUES
    (pSOLICITANTE, pCURSO, pDATA_INICIO, pDATA_TERMINO, pTURNO, pINSTRUTOR);

    SET textoResultado = 'Sucesso: Seu treinamento foi agendado';

    RETURN textoResultado;
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS alterarAgendamento;
DELIMITER $$
CREATE FUNCTION alterarAgendamento(pIDAGENDAMENTO INT, pSOLICITANTE VARCHAR(50), pCURSO INT, pDATA_INICIO DATE, pDATA_TERMINO DATE, pTURNO INT, pINSTRUTOR INT) RETURNS TEXT DETERMINISTIC
BEGIN 
    DECLARE textoResultado TEXT;

    UPDATE agendamento SET SOLICITANTE=pSOLICITANTE, CURSO=pCURSO, DATA_INICIO=pDATA_INICIO, DATA_TERMINO=pDATA_TERMINO, TURNO=pTURNO, INSTRUTOR=pINSTRUTOR WHERE IDAGENDAMENTO=pIDAGENDAMENTO;

    SET textoResultado = 'Sucesso: Seu treinamento foi alterado';

    RETURN textoResultado;
END $$
DELIMITER ;

DROP FUNCTION IF EXISTS excluirAgendamento;
DELIMITER $$
CREATE FUNCTION excluirAgendamento(pIDAGENDAMENTO INT) RETURNS TEXT DETERMINISTIC
BEGIN
    DECLARE vRETORNO TEXT;

    IF (SELECT COUNT(*) FROM agendamento WHERE IDAGENDAMENTO = pIDAGENDAMENTO) = 0 THEN
        SET vRETORNO = 'Erro: O agendamento com o ID informado não existe.';
    ELSE
        DELETE FROM agendamento WHERE IDAGENDAMENTO = pIDAGENDAMENTO;
        SET vRETORNO = 'Sucesso: O agendamento foi excluído corretamente.';
    END IF;

    RETURN vRETORNO;
END $$
DELIMITER ;

LOAD DATA LOCAL INFILE 'C:/xampp/mysql/data/traininghub/instrutor.csv'
REPLACE
INTO TABLE instrutor
FIELDS TERMINATED BY ','
LINES TERMINATED BY '\r\n'
IGNORE 1 LINES
(NOME, SEXO, EMAIL, CPF, CNPJ, CELULAR, ENDERECO, FORMACAO, DTINSERT, HRINSERT, DTUPDATE, HRUPDATE);


CREATE TABLE instrutor (
    IDINSTRUTOR INT PRIMARY KEY AUTO_INCREMENT,
    NOME VARCHAR(50) NOT NULL,
    SEXO VARCHAR(1) NOT NULL,
    EMAIL VARCHAR(50) NOT NULL UNIQUE,
    CPF VARCHAR(11) NOT NULL UNIQUE,
    CNPJ VARCHAR(14) NOT NULL UNIQUE,
    CELULAR VARCHAR(12) NOT NULL UNIQUE,
    ENDERECO VARCHAR(50) NOT NULL,
    FORMACAO INT,
    DTINSERT DATE,
    HRINSERT TIME,
    DTUPDATE DATE,
    HRUPDATE TIME,
    FOREIGN KEY (FORMACAO) REFERENCES curso(IDCURSO)
) ENGINE=INNODB DEFAULT CHARSET=LATIN1;

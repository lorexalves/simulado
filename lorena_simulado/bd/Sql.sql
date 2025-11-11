CREATE DATABASE IF NOT EXISTS `Simulado` DEFAULT CHARACTER SET utf8;
USE `Simulado`;

CREATE TABLE IF NOT EXISTS `Simulado`.`tipo_usuario` (
    `idtipo_usuario` INT NOT NULL AUTO_INCREMENT,
    `tipo` VARCHAR(45) NOT NULL,
    PRIMARY KEY (`idtipo_usuario`)
);

CREATE TABLE IF NOT EXISTS `Simulado`.`Usuario` (
    `idUsuario` INT NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `email` VARCHAR(80) NOT NULL,
    `senha` VARCHAR(100) NULL,
    `telefone` VARCHAR(20) NOT NULL,
    `tipo_usuario_idtipo_usuario` INT NOT NULL,
    PRIMARY KEY (`idUsuario`),
    INDEX `fk_Usuario_tipo_usuario1_idx` (`tipo_usuario_idtipo_usuario` ASC),
    CONSTRAINT `fk_Usuario_tipo_usuario1`
        FOREIGN KEY (`tipo_usuario_idtipo_usuario`)
        REFERENCES `Simulado`.`tipo_usuario` (`idtipo_usuario`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION
);

CREATE TABLE IF NOT EXISTS `Simulado`.`Materia` (
    `idMateria` INT NOT NULL AUTO_INCREMENT,
    `materia` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`idMateria`)
);

CREATE TABLE IF NOT EXISTS `Simulado`.`Topicos` (
    `idTopicos` INT NOT NULL AUTO_INCREMENT,
    `topico` VARCHAR(100) NOT NULL,
    `Materia_idMateria` INT NULL,
    PRIMARY KEY (`idTopicos`, `Materia_idMateria`),
    INDEX `fk_Topicos_Materia1_idx` (`Materia_idMateria` ASC),
    CONSTRAINT `fk_Topicos_Materia1`
        FOREIGN KEY (`Materia_idMateria`)
        REFERENCES `Simulado`.`Materia` (`idMateria`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION
);

CREATE TABLE IF NOT EXISTS `Simulado`.`questoes` (
    `idquestoes` INT NOT NULL AUTO_INCREMENT,
    `questao` VARCHAR(500) NOT NULL,
    `Topicos_idTopicos` INT NULL,
    PRIMARY KEY (`idquestoes`),
    INDEX `fk_Questoes_Topicos1_idx` (`Topicos_idTopicos` ASC),
    CONSTRAINT `fk_Questoes_Topicos1`
        FOREIGN KEY (`Topicos_idTopicos`)
        REFERENCES `Simulado`.`Topicos` (`idTopicos`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION
);

CREATE TABLE IF NOT EXISTS `Simulado`.`contato` (
    `idcontato` INT NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `texto` VARCHAR(200) NOT NULL,
    `assunto` VARCHAR(200) NOT NULL,
    `mensagem` VARCHAR(500) NOT NULL,
    PRIMARY KEY (`idcontato`)
);

CREATE TABLE IF NOT EXISTS `Simulado`.`respostas` (
    `idrespostas` INT NOT NULL AUTO_INCREMENT,
    `resposta` VARCHAR(200) NOT NULL,
    `Questoes_idQuestoes` INT NOT NULL,
    `valor` INT NOT NULL,
    PRIMARY KEY (`idrespostas`, `Questoes_idQuestoes`),
    INDEX `fk_resposta_Questoes1_idx` (`Questoes_idQuestoes` ASC),
    CONSTRAINT `fk_resposta_Questoes1`
        FOREIGN KEY (`Questoes_idQuestoes`)
        REFERENCES `Simulado`.`questoes` (`idquestoes`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION
);

CREATE TABLE IF NOT EXISTS `Simulado`.`questionario` (
    `idquestionario` INT NOT NULL AUTO_INCREMENT,
    `titulo` VARCHAR(100) NULL,
    `descricao` VARCHAR(500) NULL,
    `numerodequestoes` INT NULL,
    PRIMARY KEY (`idquestionario`)
);

CREATE TABLE IF NOT EXISTS `Simulado`.`questionario_has_questoes` (
    `idquestionario_questoes` INT NOT NULL AUTO_INCREMENT,
    `idquestionario` INT NOT NULL,
    `idquestoes` INT NOT NULL,
    PRIMARY KEY (`idquestionario_questoes`),
    INDEX `fk_questionario_has_questoes_questoes1_idx` (`idquestoes` ASC),
    INDEX `fk_questionario_has_questoes_questionario1_idx` (`idquestionario` ASC),
    CONSTRAINT `fk_questionario_has_questoes_questionario1`
        FOREIGN KEY (`idquestionario`)
        REFERENCES `Simulado`.`questionario` (`idquestionario`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION,
    CONSTRAINT `fk_questionario_has_questoes_questoes1`
        FOREIGN KEY (`idquestoes`)
        REFERENCES `Simulado`.`questoes` (`idquestoes`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION
);

CREATE TABLE IF NOT EXISTS `Simulado`.`Notas` (
    `Usuario_idUsuario` INT NOT NULL,
    `questionario_idquestionario` INT NOT NULL,
    `acertos` INT NULL,
    PRIMARY KEY (`Usuario_idUsuario`, `questionario_idquestionario`),
    INDEX `fk_Usuario_has_questionario_questionario1_idx` (`questionario_idquestionario` ASC),
    INDEX `fk_Usuario_has_questionario_Usuario1_idx` (`Usuario_idUsuario` ASC),
    CONSTRAINT `fk_Usuario_has_questionario_Usuario1`
        FOREIGN KEY (`Usuario_idUsuario`)
        REFERENCES `Simulado`.`Usuario` (`idUsuario`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION,
    CONSTRAINT `fk_Usuario_has_questionario_questionario1`
        FOREIGN KEY (`questionario_idquestionario`)
        REFERENCES `Simulado`.`questionario` (`idquestionario`)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION
);

INSERT INTO `tipo_usuario` (`tipo`) VALUES ('Usuário'), ('Administrador');


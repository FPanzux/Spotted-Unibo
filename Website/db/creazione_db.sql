-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- Schema spotted

CREATE SCHEMA IF NOT EXISTS `spotted` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `spotted` ;

-- Table `spotted`.`autori`

CREATE TABLE IF NOT EXISTS `spotted`.`autori` (
  `idAutore`    INT NOT NULL AUTO_INCREMENT,
  `username`    VARCHAR(100) NOT NULL,
  `password`    VARCHAR(512) NOT NULL,
  `nome`        VARCHAR(45) NOT NULL,
  `isAdmin`     TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`idAutore`))
ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `spotted`.`tags`

CREATE TABLE IF NOT EXISTS `spotted`.`tags` (
  `idTag`       INT NOT NULL AUTO_INCREMENT,
  `nomeTag`     VARCHAR(50) NOT NULL UNIQUE,
  PRIMARY KEY (`idTag`))
ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `spotted`.`posts`

CREATE TABLE IF NOT EXISTS `spotted`.`posts` (
  `idPost`          INT NOT NULL AUTO_INCREMENT,
  `titoloPost`      VARCHAR(100) NOT NULL,
  `testoPost`       MEDIUMTEXT NOT NULL,
  `dataPost`        DATE NOT NULL,
  `autore`          INT NOT NULL,
  `tag`             INT NOT NULL,
  `soddisfatta`     BOOLEAN NOT NULL DEFAULT FALSE,
  PRIMARY KEY (`idPost`),
  INDEX `fk_articolo_autore_idx` (`autore` ASC),
  INDEX fk_post_tag_idx (tag ASC),
  CONSTRAINT `fk_articolo_autore`
    FOREIGN KEY (`autore`)
    REFERENCES `spotted`.`autori` (`idAutore`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_post_tag`
    FOREIGN KEY (`tag`)
    REFERENCES `spotted`.`tags` (`idTag`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `spotted`.`risposte`

CREATE TABLE IF NOT EXISTS `spotted`.`risposte` (
  `idRisposta`    INT          NOT NULL AUTO_INCREMENT,
  `testoRisposta` MEDIUMTEXT   NOT NULL,
  `dataRisposta`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `post`          INT          NOT NULL,
  `autore`        INT          NOT NULL,
  PRIMARY KEY (`idRisposta`),
  INDEX `fk_risposta_post_idx`   (`post`   ASC),
  INDEX `fk_risposta_autore_idx` (`autore` ASC),
  CONSTRAINT `fk_risposta_post`
    FOREIGN KEY (`post`)
    REFERENCES `spotted`.`posts` (`idPost`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_risposta_autore`
    FOREIGN KEY (`autore`)
    REFERENCES `spotted`.`autori` (`idAutore`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

CREATE DATABASE `Vizsga`
CHARACTER SET utf8
COLLATE utf8_hungarian_ci;

USE `Vizsga`;


CREATE TABLE `kapcsolattarto`(
 `TermekAzonosito` VARCHAR(50) PRIMARY KEY,
 `Vnev` VARCHAR(50) NOT NULL,
 `Knev` VARCHAR(50) NOT NULL,
 `Unev` VARCHAR(50) NOT NULL,
 `TelefonSzam` VARCHAR(50) NOT NULL,
 `Email` VARCHAR(50) NOT NULL
);

CREATE TABLE `szervizeltTermek` (
`Szeriaszam` VARCHAR(50) PRIMARY KEY,
`Gyarto` VARCHAR(50) NOT NULL,
`Tipus`VARCHAR(50) NOT NULL,
`LeadasDatuma` DATE,
`Statusz` VARCHAR(50) NOT NULL,
`UtolsoStatuszModositas` DATE,

CONSTRAINT `FK_szervizeltTermek.Szeriaszam_kapcsolattarto.TermekAzonosito` FOREIGN KEY (`Szeriaszam`) REFERENCES `kapcsolattarto` (`TermekAzonosito`)
);

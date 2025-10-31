-- phpMyAdmin SQL Dump
-- version 5.1.4-dev+20220429.6af017a6ad
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 12-Ago-2023 às 02:09
-- Versão do servidor: 10.4.24-MariaDB
-- versão do PHP: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: "ARMAS"
--
DROP DATABASE IF EXISTS ARM;

CREATE DATABASE ARM;
-- --------------------------------------------------------

USE ARM;
--
-- Estrutura da tabela `Shilds`
--

CREATE TABLE Shilds (
  usuario int(20) NOT NULL,
  nome varchar(255) DEFAULT NULL,
  Shilds varchar(20) DEFAULT NULL,
  Extra text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela "Swords"
--

INSERT INTO Shilds (usuario, nome, Shilds, Extra) VALUES
(1, 'Guts', 'Dragon Slayer' '11999998888', 'The Dark Sword Man'),
(2, 'Ronoroa Zoro', 'Wado Ichimonji, Sandai Kitetsu e Enma' '11999998888', 'The Hell King'),
(3, 'Ichigo Kurosaki', 'Zangetsu' '11999998888', 'The Savior of Soul Society'),
(4, 'Genryuusai Shigekune Yamamoto', 'Ryujin Jakka' '11999998888', 'Capitain Commander of Gotei 13'),


--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela "Shilds"
--
ALTER TABLE 
  ADD PRIMARY KEY (usuario);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela "Shilds"
--
ALTER TABLE Shilds
  MODIFY usuario int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23/01/2025 às 23:37
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `mwtech63_matricula`
--

-- --------------------------------------------------------

--
-- Estrutura para view `vwfaixaetaria`
--

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwfaixaetaria`  AS SELECT (select count(0) from `tbaluno` where timestampdiff(YEAR,str_to_date(`tbaluno`.`Nascimento`,'%d/%m/%Y'),curdate()) < 18) AS `Infantojuvenil`, (select count(0) from `tbaluno` where timestampdiff(YEAR,str_to_date(`tbaluno`.`Nascimento`,'%d/%m/%Y'),curdate()) >= 60) AS `60+`, (select count(0) from `tbaluno` where timestampdiff(YEAR,str_to_date(`tbaluno`.`Nascimento`,'%d/%m/%Y'),curdate()) between 18 and 59) AS `Outros` ;

--
-- VIEW `vwfaixaetaria`
-- Dados: Nenhum
--

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

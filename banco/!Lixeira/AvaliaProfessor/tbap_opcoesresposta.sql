-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 27/01/2025 às 23:19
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
-- Estrutura para tabela `tbap_opcoesresposta`
--

CREATE TABLE `tbap_opcoesresposta` (
  `IdOpcao` int(11) NOT NULL,
  `ValorOpcao` int(11) NOT NULL,
  `TextoOpcao` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `tbap_opcoesresposta`
--

INSERT INTO `tbap_opcoesresposta` (`IdOpcao`, `ValorOpcao`, `TextoOpcao`) VALUES
(1, 1, 'Não se aplica à mim'),
(2, 2, 'Não tenho dificuldade'),
(3, 3, 'Pouca dificuldade'),
(4, 4, 'Média dificuldade'),
(5, 5, 'Grande dificuldade'),
(6, 6, 'Não consigo');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tbap_opcoesresposta`
--
ALTER TABLE `tbap_opcoesresposta`
  ADD PRIMARY KEY (`IdOpcao`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tbap_opcoesresposta`
--
ALTER TABLE `tbap_opcoesresposta`
  MODIFY `IdOpcao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 27/01/2025 às 23:20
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
-- Estrutura para tabela `tbap_respostas`
--

CREATE TABLE `tbap_respostas` (
  `IdResposta` int(11) NOT NULL,
  `IdPergunta` int(11) NOT NULL,
  `IdOpcao` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `tbap_respostas`
--

INSERT INTO `tbap_respostas` (`IdResposta`, `IdPergunta`, `IdOpcao`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 4, 1),
(5, 5, 1),
(6, 6, 1),
(7, 7, 1),
(8, 8, 1),
(9, 9, 1),
(10, 10, 1),
(11, 11, 1),
(12, 12, 1),
(13, 1, 2),
(14, 2, 3),
(15, 3, 3),
(16, 4, 6),
(17, 5, 2),
(18, 6, 4),
(19, 7, 2),
(20, 8, 3),
(21, 9, 3),
(22, 10, 3),
(23, 11, 3),
(24, 12, 4);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tbap_respostas`
--
ALTER TABLE `tbap_respostas`
  ADD PRIMARY KEY (`IdResposta`),
  ADD KEY `IdPergunta` (`IdPergunta`),
  ADD KEY `IdOpcao` (`IdOpcao`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tbap_respostas`
--
ALTER TABLE `tbap_respostas`
  MODIFY `IdResposta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tbap_respostas`
--
ALTER TABLE `tbap_respostas`
  ADD CONSTRAINT `tbap_respostas_ibfk_1` FOREIGN KEY (`IdPergunta`) REFERENCES `tbap_perguntas` (`IdPergunta`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbap_respostas_ibfk_2` FOREIGN KEY (`IdOpcao`) REFERENCES `tbap_opcoesresposta` (`IdOpcao`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

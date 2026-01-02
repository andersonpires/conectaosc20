-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 31/10/2025 às 15:45
-- Versão do servidor: 5.7.23-23
-- Versão do PHP: 8.1.33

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
-- Estrutura para tabela `tbAluno`
--

CREATE TABLE `tbAluno` (
  `IdUsuario` int(11) NOT NULL,
  `IdTipo` int(11) NOT NULL,
  `Foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Nome` text COLLATE utf8_unicode_ci NOT NULL,
  `Apelido` text COLLATE utf8_unicode_ci,
  `SexoBio` text COLLATE utf8_unicode_ci NOT NULL,
  `Nascimento` text COLLATE utf8_unicode_ci NOT NULL,
  `CPF` varchar(14) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Identidade` text COLLATE utf8_unicode_ci,
  `NomeResp1` text COLLATE utf8_unicode_ci,
  `Parentesco` text COLLATE utf8_unicode_ci,
  `CpfResp1` varchar(14) COLLATE utf8_unicode_ci DEFAULT NULL,
  `TelefoneResp1` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `WhatsAppResp1` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `NomeResp2` text COLLATE utf8_unicode_ci,
  `NIS` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Endereco` text COLLATE utf8_unicode_ci NOT NULL,
  `Bairro` text COLLATE utf8_unicode_ci NOT NULL,
  `Cidade` text COLLATE utf8_unicode_ci NOT NULL,
  `UF` text COLLATE utf8_unicode_ci NOT NULL,
  `Telefone` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `WhatsApp` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Email` text COLLATE utf8_unicode_ci,
  `Escolaridade` text COLLATE utf8_unicode_ci,
  `Profissao` text COLLATE utf8_unicode_ci,
  `EstadoCivil` text COLLATE utf8_unicode_ci,
  `Obs` mediumtext COLLATE utf8_unicode_ci,
  `Habilitado` tinyint(1) NOT NULL,
  `IdColaboradorEnt` int(11) DEFAULT NULL,
  `TimeEntrada` text COLLATE utf8_unicode_ci,
  `IdColaboradorAlt` int(11) DEFAULT NULL,
  `TimeAlterado` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tbAluno`
--
ALTER TABLE `tbAluno`
  ADD PRIMARY KEY (`IdUsuario`),
  ADD KEY `FK_tbAluno_tbUser` (`IdColaboradorEnt`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tbAluno`
--
ALTER TABLE `tbAluno`
  MODIFY `IdUsuario` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tbAluno`
--
ALTER TABLE `tbAluno`
  ADD CONSTRAINT `FK_tbAluno_tbUser` FOREIGN KEY (`IdColaboradorEnt`) REFERENCES `tbUser` (`IdColaborador`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

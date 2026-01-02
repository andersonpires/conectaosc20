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
-- Estrutura para tabela `tbap_temas`
--

CREATE TABLE `tbap_temas` (
  `IdTema` int(11) NOT NULL,
  `NomeTema` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `tbap_temas`
--

INSERT INTO `tbap_temas` (`IdTema`, `NomeTema`) VALUES
(1, 'Gestão de Tempo'),
(2, 'Individualização do Ensino'),
(3, 'Criação de Material Didático'),
(4, 'Inclusão e Acessibilidade'),
(5, 'Engajamento e Criatividade'),
(6, 'Correção e Avaliação'),
(7, 'Infraestrutura e Recursos'),
(8, 'Pressão e Expectativas'),
(9, 'Equilíbrio pessoal e profissional');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tbap_temas`
--
ALTER TABLE `tbap_temas`
  ADD PRIMARY KEY (`IdTema`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tbap_temas`
--
ALTER TABLE `tbap_temas`
  MODIFY `IdTema` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

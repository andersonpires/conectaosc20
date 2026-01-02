-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 18/12/2025 às 01:17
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
-- Estrutura para tabela `tbaluno`
--

CREATE TABLE `tbaluno` (
  `IdUsuario` int(11) NOT NULL,
  `IdTipo` int(11) NOT NULL,
  `Foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Nome` text NOT NULL,
  `Apelido` text DEFAULT NULL,
  `SexoBio` text NOT NULL,
  `Nascimento` text NOT NULL,
  `CPF` varchar(14) DEFAULT NULL,
  `Identidade` text DEFAULT NULL,
  `NomeResp1` text DEFAULT NULL,
  `Parentesco` text DEFAULT NULL,
  `CpfResp1` varchar(14) DEFAULT NULL,
  `TelefoneResp1` varchar(16) DEFAULT NULL,
  `WhatsAppResp1` varchar(16) DEFAULT NULL,
  `NomeResp2` text DEFAULT NULL,
  `NIS` varchar(15) DEFAULT NULL,
  `Endereco` text NOT NULL,
  `Bairro` text NOT NULL,
  `Cidade` text NOT NULL,
  `UF` text NOT NULL,
  `Telefone` varchar(16) DEFAULT NULL,
  `WhatsApp` varchar(16) DEFAULT NULL,
  `Email` text DEFAULT NULL,
  `Escolaridade` text DEFAULT NULL,
  `Profissao` text DEFAULT NULL,
  `EstadoCivil` text DEFAULT NULL,
  `Obs` mediumtext DEFAULT NULL,
  `Habilitado` tinyint(1) NOT NULL,
  `IdColaboradorEnt` int(11) DEFAULT NULL,
  `TimeEntrada` text DEFAULT NULL,
  `IdColaboradorAlt` int(11) DEFAULT NULL,
  `TimeAlterado` text DEFAULT NULL,
  `NumPessoasReside` int(11) DEFAULT NULL,
  `ComQuemMora` varchar(30) DEFAULT NULL,
  `DependentesResponsabilidade` text DEFAULT NULL,
  `PCDEmCasa` tinyint(1) DEFAULT NULL,
  `DeficienciasCasa` text DEFAULT NULL,
  `ParticipaProgramaSocial` varchar(100) DEFAULT NULL,
  `RendaMensal` decimal(10,2) DEFAULT NULL,
  `RendaFamiliar` decimal(10,2) DEFAULT NULL,
  `BenefOutroProjeto` text DEFAULT NULL,
  `SituacaoMoradia` varchar(30) DEFAULT NULL,
  `TipoConstrucao` varchar(30) DEFAULT NULL,
  `AbastecimentoAgua` varchar(30) DEFAULT NULL,
  `EsgotamentoSanitario` varchar(30) DEFAULT NULL,
  `PossuiRedeEletrica` tinyint(1) DEFAULT NULL,
  `PossuiIluminacaoPublica` tinyint(1) DEFAULT NULL,
  `TransporteUtilizado` varchar(100) DEFAULT NULL,
  `TemCuidador` tinyint(1) DEFAULT NULL,
  `NomeContatoCuidador` text DEFAULT NULL,
  `AcompanhamentoMedico` tinyint(1) DEFAULT NULL,
  `MotivoAcompanhamento` text DEFAULT NULL,
  `UsoMedicamentos` tinyint(1) DEFAULT NULL,
  `QuaisMedicamentos` text DEFAULT NULL,
  `DoencaCronica` varchar(255) DEFAULT NULL,
  `CirurgiaRealizada` tinyint(1) DEFAULT NULL,
  `QualCirurgiaQuando` text DEFAULT NULL,
  `LimitacoesLocomocao` text DEFAULT NULL,
  `TratamentoFisioterapia` tinyint(1) DEFAULT NULL,
  `MotivoFisioterapia` text DEFAULT NULL,
  `PraticaAtividadeFisica` tinyint(1) DEFAULT NULL,
  `TipoFrequenciaAtividade` text DEFAULT NULL,
  `RecomendacaoEsforcoFisico` tinyint(1) DEFAULT NULL,
  `Fumante` tinyint(1) DEFAULT NULL,
  `TempoFumante` varchar(50) DEFAULT NULL,
  `BebidaAlcoolica` tinyint(1) DEFAULT NULL,
  `FrequenciaAlcool` varchar(50) DEFAULT NULL,
  `HistoricoFamiliarDoencas` text DEFAULT NULL,
  `AlergiaMedicamento` tinyint(1) DEFAULT NULL,
  `QuaisAlergias` text DEFAULT NULL,
  `ObsSaude` mediumtext DEFAULT NULL,
  `AvaliacaoVulnerabilidadeIA` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tbaluno`
--
ALTER TABLE `tbaluno`
  ADD PRIMARY KEY (`IdUsuario`),
  ADD KEY `FK_tbAluno_tbUser` (`IdColaboradorEnt`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tbaluno`
--
ALTER TABLE `tbaluno`
  MODIFY `IdUsuario` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tbaluno`
--
ALTER TABLE `tbaluno`
  ADD CONSTRAINT `FK_tbAluno_tbUser` FOREIGN KEY (`IdColaboradorEnt`) REFERENCES `tbuser` (`IdColaborador`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 02/11/2025 às 17:04
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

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
  `NumPessoasReside` int(11) DEFAULT NULL COMMENT 'Número de pessoas na residência',
  `ComQuemMora` varchar(50) DEFAULT NULL COMMENT 'Com quem mora',
  `DependentesResponsabilidade` text DEFAULT NULL COMMENT 'Dependentes sob responsabilidade',
  `ParticipaProgramaSocial` varchar(100) DEFAULT NULL COMMENT 'Programas sociais que participa',
  `RendaMensal` decimal(10,2) DEFAULT NULL COMMENT 'Renda mensal individual',
  `RendaFamiliar` decimal(10,2) DEFAULT NULL COMMENT 'Renda familiar total',
  `BenefOutroProjeto` text DEFAULT NULL COMMENT 'Outros projetos sociais que participa',
  `SituacaoMoradia` varchar(30) DEFAULT NULL COMMENT 'Situação de moradia',
  `TipoConstrucao` varchar(20) DEFAULT NULL COMMENT 'Tipo da construção da residência',
  `AbastecimentoAgua` varchar(20) DEFAULT NULL COMMENT 'Abastecimento de água',
  `EsgotamentoSanitario` varchar(20) DEFAULT NULL COMMENT 'Esgotamento sanitário',
  `PossuiRedeEletrica` tinyint(1) DEFAULT NULL COMMENT 'Possui rede elétrica (0/1)',
  `PossuiIluminacaoPublica` tinyint(1) DEFAULT NULL COMMENT 'Possui iluminação pública (0/1)',
  `TransporteUtilizado` varchar(100) DEFAULT NULL COMMENT 'Transporte utilizado para chegar',
  `TemCuidador` tinyint(1) DEFAULT NULL COMMENT 'Tem cuidador (0/1)',
  `NomeContatoCuidador` varchar(255) DEFAULT NULL COMMENT 'Nome e contato do cuidador',
  `AcompanhamentoMedico` tinyint(1) DEFAULT NULL COMMENT 'Está em acompanhamento médico (0/1)',
  `MotivoAcompanhamento` varchar(255) DEFAULT NULL COMMENT 'Motivo ou especialidade do acompanhamento',
  `UsoMedicamentos` tinyint(1) DEFAULT NULL COMMENT 'Uso contínuo de medicamentos (0/1)',
  `QuaisMedicamentos` text DEFAULT NULL COMMENT 'Medicamentos utilizados',
  `DoencaCronica` varchar(255) DEFAULT NULL COMMENT 'Doença crônica diagnosticada',
  `CirurgiaRealizada` tinyint(1) DEFAULT NULL COMMENT 'Já realizou cirurgia (0/1)',
  `QualCirurgiaQuando` varchar(255) DEFAULT NULL COMMENT 'Qual cirurgia e quando',
  `LimitacoesLocomocao` varchar(255) DEFAULT NULL COMMENT 'Limitações físicas ou locomoção',
  `TratamentoFisioterapia` tinyint(1) DEFAULT NULL COMMENT 'Já fez fisioterapia (0/1)',
  `MotivoFisioterapia` varchar(255) DEFAULT NULL COMMENT 'Motivo da fisioterapia',
  `PraticaAtividadeFisica` tinyint(1) DEFAULT NULL COMMENT 'Pratica atividade física (0/1)',
  `TipoFrequenciaAtividade` varchar(255) DEFAULT NULL COMMENT 'Tipo e frequência da atividade física',
  `RecomendacaoEsforcoFisico` tinyint(1) DEFAULT NULL COMMENT 'Recomendação para evitar esforço físico (0/1)',
  `Fumante` tinyint(1) DEFAULT NULL COMMENT 'É fumante (0/1)',
  `TempoFumante` varchar(255) DEFAULT NULL COMMENT 'Tempo como fumante',
  `BebidaAlcoolica` tinyint(1) DEFAULT NULL COMMENT 'Faz uso de bebida alcoólica (0/1)',
  `FrequenciaAlcool` varchar(255) DEFAULT NULL COMMENT 'Frequência de consumo de álcool',
  `HistoricoFamiliarDoencas` text DEFAULT NULL COMMENT 'Histórico familiar de doenças',
  `AlergiaMedicamento` tinyint(1) DEFAULT NULL COMMENT 'Alergia a medicamentos (0/1)',
  `QuaisAlergias` varchar(255) DEFAULT NULL COMMENT 'Quais alergias',
  `ObsSaude` text DEFAULT NULL COMMENT 'Observações adicionais de saúde'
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

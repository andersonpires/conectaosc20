-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 30/03/2025 às 02:17
-- Versão do servidor: 5.7.23-23
-- Versão do PHP: 8.1.32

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
-- Estrutura para tabela `InscritosEvento`
--

CREATE TABLE `InscritosEvento` (
  `IdInscrito` int(11) NOT NULL,
  `NomeCompleto` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `Email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `Telefone` varchar(16) COLLATE utf8_unicode_ci NOT NULL,
  `Telefone2` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `DataNascimento` date NOT NULL,
  `OrganizacaoSocial` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `CargoOuFuncao` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `EnderecoOrganizacao` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  `MotivacaoEvento` text COLLATE utf8_unicode_ci,
  `NecessidadesEspeciais` text COLLATE utf8_unicode_ci,
  `ConfirmacaoParticipacao` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------

--
-- Estrutura para tabela `tbAlerta`
--

CREATE TABLE `tbAlerta` (
  `idAlerta` int(11) NOT NULL,
  `alertaFaltoso` int(11) NOT NULL COMMENT 'Número de faltas para alerta de aluno faltoso',
  `corFaltoso` varchar(7) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Cor hexadecimal para aluno faltoso',
  `alertaExcluido` int(11) NOT NULL COMMENT 'Número de faltas para alerta de exclusão',
  `corExcluido` varchar(7) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Cor hexadecimal para aluno excluído'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbap_opcoesresposta`
--

CREATE TABLE `tbap_opcoesresposta` (
  `IdOpcao` int(11) NOT NULL,
  `ValorOpcao` int(11) NOT NULL,
  `TextoOpcao` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbap_perguntas`
--

CREATE TABLE `tbap_perguntas` (
  `IdPergunta` int(11) NOT NULL,
  `IdTema` int(11) NOT NULL,
  `TextoPergunta` text COLLATE utf8_unicode_ci NOT NULL,
  `Identificador` char(1) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
-- Estrutura para tabela `tbap_temas`
--

CREATE TABLE `tbap_temas` (
  `IdTema` int(11) NOT NULL,
  `NomeTema` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbChamada`
--

CREATE TABLE `tbChamada` (
  `IdChamada` int(11) NOT NULL,
  `IdMatricula` int(11) NOT NULL,
  `IdAluno` int(11) DEFAULT NULL,
  `IdCurso` int(11) NOT NULL,
  `IdTurma` int(11) NOT NULL,
  `Dia` int(11) NOT NULL,
  `Mes` int(11) NOT NULL,
  `Ano` int(11) NOT NULL,
  `Data` text COLLATE utf8mb4_unicode_ci,
  `presenca` tinyint(1) NOT NULL DEFAULT '0',
  `falta` tinyint(1) NOT NULL DEFAULT '0',
  `faltajust` tinyint(1) NOT NULL DEFAULT '0',
  `IdColaborador` int(11) DEFAULT NULL,
  `Obs` longtext COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------

--
-- Estrutura para tabela `tbCurso`
--

CREATE TABLE `tbCurso` (
  `IdCurso` int(11) NOT NULL,
  `NomeCurso` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `Duracao` float NOT NULL,
  `Tipo` text COLLATE utf8_unicode_ci NOT NULL,
  `CargaHoraria` float NOT NULL,
  `Termo` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `IdProjeto` int(11) DEFAULT NULL,
  `Programa` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Informacoes` mediumtext COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `tbCurso`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbInteresse`
--

CREATE TABLE `tbInteresse` (
  `IdInteresse` int(11) NOT NULL,
  `IdProjeto` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `Valor` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------

--
-- Estrutura para tabela `tbLogEmailTarefa`
--

CREATE TABLE `tbLogEmailTarefa` (
  `IdLog` int(11) NOT NULL,
  `IdTarefa` int(11) NOT NULL,
  `TipoEnvio` enum('criado','lembrete') COLLATE utf8_unicode_ci NOT NULL,
  `DataEnvio` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbMatricula`
--

CREATE TABLE `tbMatricula` (
  `IdMatricula` int(11) NOT NULL,
  `IdCurso` int(11) NOT NULL,
  `IdTurma` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `vData` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------

--
-- Estrutura para tabela `tbNota`
--

CREATE TABLE `tbNota` (
  `IdNota` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `IdColaborador` int(11) NOT NULL,
  `TextoNota` longtext COLLATE utf8_unicode_ci,
  `DataHoraCriacao` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbNotificacao`
--

CREATE TABLE `tbNotificacao` (
  `IdNotificacao` int(11) NOT NULL,
  `IdColaborador` int(11) NOT NULL,
  `Nota_Email` tinyint(1) DEFAULT '0',
  `Nota_WhatsApp` tinyint(1) DEFAULT '0',
  `Tarefa_Email` tinyint(1) DEFAULT '0',
  `Tarefa_WhatsApp` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbProjeto`
--

CREATE TABLE `tbProjeto` (
  `IdProjeto` int(11) NOT NULL,
  `NomeProjeto` text COLLATE utf8_unicode_ci NOT NULL,
  `LogoProjeto` mediumtext COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbReduzfoto`
--

CREATE TABLE `tbReduzfoto` (
  `IdAtividade` int(11) NOT NULL,
  `DataHora` datetime NOT NULL,
  `QtdEncontrada` int(11) NOT NULL,
  `Economia` float DEFAULT NULL,
  `Resultado` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbTarefa`
--

CREATE TABLE `tbTarefa` (
  `IdTarefa` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `IdColaborador` int(11) NOT NULL,
  `DescricaoTarefa` text COLLATE utf8_unicode_ci,
  `DataHoraExecucao` datetime NOT NULL,
  `Status` varchar(20) COLLATE utf8_unicode_ci DEFAULT 'pendente',
  `DataHoraCriacao` datetime DEFAULT CURRENT_TIMESTAMP,
  `Notificado` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbTurma`
--

CREATE TABLE `tbTurma` (
  `IdTurma` int(11) NOT NULL,
  `NomeTurma` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `IdCurso` int(11) NOT NULL,
  `Municipio` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `Local` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `Obs` mediumtext COLLATE utf8_unicode_ci NOT NULL,
  `Habilitado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------

--
-- Estrutura para tabela `tbUser`
--

CREATE TABLE `tbUser` (
  `IdColaborador` int(8) NOT NULL,
  `Foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nome` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sobrenome` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CPF` varchar(14) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Tipo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `WhatsApp` text COLLATE utf8mb4_unicode_ci,
  `Email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Senha` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CidadeEstado` text CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `Trabalho` text CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `Habilitado` int(1) NOT NULL,
  `Email_confere` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vwFaixaetaria`
-- (Veja abaixo para a visão atual)
--
CREATE TABLE `vwFaixaetaria` (
`Infantojuvenil` decimal(23,0)
,`60+` decimal(23,0)
,`Outros` decimal(23,0)
,`Total` bigint(21)
);

-- --------------------------------------------------------

--
-- Estrutura para view `vwFaixaetaria`
--
DROP TABLE IF EXISTS `vwFaixaetaria`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwFaixaetaria`  AS SELECT sum((case when (`sub`.`idade` < 18) then 1 else 0 end)) AS `Infantojuvenil`, sum((case when (`sub`.`idade` >= 60) then 1 else 0 end)) AS `60+`, sum((case when ((`sub`.`idade` >= 18) and (`sub`.`idade` < 60)) then 1 else 0 end)) AS `Outros`, count(0) AS `Total` FROM (select distinct `a`.`IdUsuario` AS `IdUsuario`,timestampdiff(YEAR,str_to_date(`a`.`Nascimento`,'%d/%m/%Y'),curdate()) AS `idade` from (`tbAluno` `a` join `tbMatricula` `m` on((`a`.`IdUsuario` = `m`.`IdUsuario`)))) AS `sub` ;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `InscritosEvento`
--
ALTER TABLE `InscritosEvento`
  ADD PRIMARY KEY (`IdInscrito`);

--
-- Índices de tabela `tbAlerta`
--
ALTER TABLE `tbAlerta`
  ADD PRIMARY KEY (`idAlerta`);

--
-- Índices de tabela `tbAluno`
--
ALTER TABLE `tbAluno`
  ADD PRIMARY KEY (`IdUsuario`),
  ADD KEY `FK_tbAluno_tbUser` (`IdColaboradorEnt`);

--
-- Índices de tabela `tbap_opcoesresposta`
--
ALTER TABLE `tbap_opcoesresposta`
  ADD PRIMARY KEY (`IdOpcao`);

--
-- Índices de tabela `tbap_perguntas`
--
ALTER TABLE `tbap_perguntas`
  ADD PRIMARY KEY (`IdPergunta`),
  ADD KEY `IdTema` (`IdTema`);

--
-- Índices de tabela `tbap_respostas`
--
ALTER TABLE `tbap_respostas`
  ADD PRIMARY KEY (`IdResposta`),
  ADD KEY `IdPergunta` (`IdPergunta`),
  ADD KEY `IdOpcao` (`IdOpcao`);

--
-- Índices de tabela `tbap_temas`
--
ALTER TABLE `tbap_temas`
  ADD PRIMARY KEY (`IdTema`);

--
-- Índices de tabela `tbChamada`
--
ALTER TABLE `tbChamada`
  ADD PRIMARY KEY (`IdChamada`),
  ADD UNIQUE KEY `IdMatricula` (`IdMatricula`,`Dia`,`Mes`,`Ano`),
  ADD KEY `fk_tbChamada_IdCurso` (`IdCurso`),
  ADD KEY `fk_tbChamada_IdTurma` (`IdTurma`),
  ADD KEY `fk_tbChamada_IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbCurso`
--
ALTER TABLE `tbCurso`
  ADD PRIMARY KEY (`IdCurso`);

--
-- Índices de tabela `tbInteresse`
--
ALTER TABLE `tbInteresse`
  ADD PRIMARY KEY (`IdInteresse`),
  ADD UNIQUE KEY `IdUsuario` (`IdUsuario`,`IdProjeto`);

--
-- Índices de tabela `tbLogEmailTarefa`
--
ALTER TABLE `tbLogEmailTarefa`
  ADD PRIMARY KEY (`IdLog`),
  ADD KEY `IdTarefa` (`IdTarefa`);

--
-- Índices de tabela `tbMatricula`
--
ALTER TABLE `tbMatricula`
  ADD PRIMARY KEY (`IdMatricula`),
  ADD UNIQUE KEY `IdCurso` (`IdCurso`,`IdTurma`,`IdUsuario`),
  ADD KEY `fk_tbMatricula_tbCurso` (`IdCurso`),
  ADD KEY `fk_tbMatricula_tbTurma` (`IdTurma`),
  ADD KEY `fk_tbMatricula_tbAluno` (`IdUsuario`);

--
-- Índices de tabela `tbNota`
--
ALTER TABLE `tbNota`
  ADD PRIMARY KEY (`IdNota`),
  ADD KEY `IdUsuario` (`IdUsuario`),
  ADD KEY `IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbNotificacao`
--
ALTER TABLE `tbNotificacao`
  ADD PRIMARY KEY (`IdNotificacao`),
  ADD UNIQUE KEY `IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbProjeto`
--
ALTER TABLE `tbProjeto`
  ADD PRIMARY KEY (`IdProjeto`);

--
-- Índices de tabela `tbReduzfoto`
--
ALTER TABLE `tbReduzfoto`
  ADD PRIMARY KEY (`IdAtividade`);

--
-- Índices de tabela `tbTarefa`
--
ALTER TABLE `tbTarefa`
  ADD PRIMARY KEY (`IdTarefa`),
  ADD KEY `IdUsuario` (`IdUsuario`),
  ADD KEY `IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbTurma`
--
ALTER TABLE `tbTurma`
  ADD PRIMARY KEY (`IdTurma`),
  ADD KEY `fk_tbTurma_tbCurso` (`IdCurso`);

--
-- Índices de tabela `tbUser`
--
ALTER TABLE `tbUser`
  ADD PRIMARY KEY (`IdColaborador`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `InscritosEvento`
--
ALTER TABLE `InscritosEvento`
  MODIFY `IdInscrito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de tabela `tbAlerta`
--
ALTER TABLE `tbAlerta`
  MODIFY `idAlerta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `tbAluno`
--
ALTER TABLE `tbAluno`
  MODIFY `IdUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=754;

--
-- AUTO_INCREMENT de tabela `tbap_opcoesresposta`
--
ALTER TABLE `tbap_opcoesresposta`
  MODIFY `IdOpcao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `tbap_perguntas`
--
ALTER TABLE `tbap_perguntas`
  MODIFY `IdPergunta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `tbap_respostas`
--
ALTER TABLE `tbap_respostas`
  MODIFY `IdResposta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=207;

--
-- AUTO_INCREMENT de tabela `tbap_temas`
--
ALTER TABLE `tbap_temas`
  MODIFY `IdTema` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `tbChamada`
--
ALTER TABLE `tbChamada`
  MODIFY `IdChamada` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6400;

--
-- AUTO_INCREMENT de tabela `tbCurso`
--
ALTER TABLE `tbCurso`
  MODIFY `IdCurso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `tbInteresse`
--
ALTER TABLE `tbInteresse`
  MODIFY `IdInteresse` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9670;

--
-- AUTO_INCREMENT de tabela `tbLogEmailTarefa`
--
ALTER TABLE `tbLogEmailTarefa`
  MODIFY `IdLog` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbMatricula`
--
ALTER TABLE `tbMatricula`
  MODIFY `IdMatricula` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=546;

--
-- AUTO_INCREMENT de tabela `tbNota`
--
ALTER TABLE `tbNota`
  MODIFY `IdNota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de tabela `tbNotificacao`
--
ALTER TABLE `tbNotificacao`
  MODIFY `IdNotificacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `tbProjeto`
--
ALTER TABLE `tbProjeto`
  MODIFY `IdProjeto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `tbReduzfoto`
--
ALTER TABLE `tbReduzfoto`
  MODIFY `IdAtividade` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=666;

--
-- AUTO_INCREMENT de tabela `tbTarefa`
--
ALTER TABLE `tbTarefa`
  MODIFY `IdTarefa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tbTurma`
--
ALTER TABLE `tbTurma`
  MODIFY `IdTurma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `tbUser`
--
ALTER TABLE `tbUser`
  MODIFY `IdColaborador` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tbAluno`
--
ALTER TABLE `tbAluno`
  ADD CONSTRAINT `FK_tbAluno_tbUser` FOREIGN KEY (`IdColaboradorEnt`) REFERENCES `tbUser` (`IdColaborador`);

--
-- Restrições para tabelas `tbap_perguntas`
--
ALTER TABLE `tbap_perguntas`
  ADD CONSTRAINT `tbap_perguntas_ibfk_1` FOREIGN KEY (`IdTema`) REFERENCES `tbap_temas` (`IdTema`) ON DELETE CASCADE;

--
-- Restrições para tabelas `tbap_respostas`
--
ALTER TABLE `tbap_respostas`
  ADD CONSTRAINT `tbap_respostas_ibfk_1` FOREIGN KEY (`IdPergunta`) REFERENCES `tbap_perguntas` (`IdPergunta`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbap_respostas_ibfk_2` FOREIGN KEY (`IdOpcao`) REFERENCES `tbap_opcoesresposta` (`IdOpcao`) ON DELETE CASCADE;

--
-- Restrições para tabelas `tbChamada`
--
ALTER TABLE `tbChamada`
  ADD CONSTRAINT `fk_tbChamada_IdColaborador` FOREIGN KEY (`IdColaborador`) REFERENCES `tbUser` (`IdColaborador`),
  ADD CONSTRAINT `fk_tbChamada_IdCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbCurso` (`IdCurso`),
  ADD CONSTRAINT `fk_tbChamada_IdTurma` FOREIGN KEY (`IdTurma`) REFERENCES `tbTurma` (`IdTurma`);

--
-- Restrições para tabelas `tbLogEmailTarefa`
--
ALTER TABLE `tbLogEmailTarefa`
  ADD CONSTRAINT `tbLogEmailTarefa_ibfk_1` FOREIGN KEY (`IdTarefa`) REFERENCES `tbTarefa` (`IdTarefa`);

--
-- Restrições para tabelas `tbMatricula`
--
ALTER TABLE `tbMatricula`
  ADD CONSTRAINT `fk_tbMatricula_tbAluno` FOREIGN KEY (`IdUsuario`) REFERENCES `tbAluno` (`IdUsuario`),
  ADD CONSTRAINT `fk_tbMatricula_tbCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbCurso` (`IdCurso`),
  ADD CONSTRAINT `fk_tbMatricula_tbTurma` FOREIGN KEY (`IdTurma`) REFERENCES `tbTurma` (`IdTurma`);

--
-- Restrições para tabelas `tbNota`
--
ALTER TABLE `tbNota`
  ADD CONSTRAINT `tbNota_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `tbAluno` (`IdUsuario`),
  ADD CONSTRAINT `tbNota_ibfk_2` FOREIGN KEY (`IdColaborador`) REFERENCES `tbUser` (`IdColaborador`);

--
-- Restrições para tabelas `tbNotificacao`
--
ALTER TABLE `tbNotificacao`
  ADD CONSTRAINT `tbNotificacao_ibfk_1` FOREIGN KEY (`IdColaborador`) REFERENCES `tbUser` (`IdColaborador`);

--
-- Restrições para tabelas `tbTarefa`
--
ALTER TABLE `tbTarefa`
  ADD CONSTRAINT `tbTarefa_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `tbAluno` (`IdUsuario`),
  ADD CONSTRAINT `tbTarefa_ibfk_2` FOREIGN KEY (`IdColaborador`) REFERENCES `tbUser` (`IdColaborador`);

--
-- Restrições para tabelas `tbTurma`
--
ALTER TABLE `tbTurma`
  ADD CONSTRAINT `fk_tbTurma_IdCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbCurso` (`IdCurso`),
  ADD CONSTRAINT `fk_tbTurma_tbCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbCurso` (`IdCurso`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

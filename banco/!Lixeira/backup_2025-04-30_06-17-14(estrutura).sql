-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 30/04/2025 às 11:18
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
-- Estrutura para tabela `inscritosevento`
--

CREATE TABLE `inscritosevento` (
  `IdInscrito` int(11) NOT NULL,
  `NomeCompleto` varchar(150) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Telefone` varchar(16) NOT NULL,
  `Telefone2` varchar(16) DEFAULT NULL,
  `DataNascimento` date NOT NULL,
  `OrganizacaoSocial` varchar(100) DEFAULT NULL,
  `CargoOuFuncao` varchar(50) DEFAULT NULL,
  `EnderecoOrganizacao` varchar(150) DEFAULT NULL,
  `MotivacaoEvento` text DEFAULT NULL,
  `NecessidadesEspeciais` text DEFAULT NULL,
  `ConfirmacaoParticipacao` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbalerta`
--

CREATE TABLE `tbalerta` (
  `idAlerta` int(11) NOT NULL,
  `alertaFaltoso` int(11) NOT NULL COMMENT 'Número de faltas para alerta de aluno faltoso',
  `corFaltoso` varchar(7) NOT NULL COMMENT 'Cor hexadecimal para aluno faltoso',
  `alertaExcluido` int(11) NOT NULL COMMENT 'Número de faltas para alerta de exclusão',
  `corExcluido` varchar(7) NOT NULL COMMENT 'Cor hexadecimal para aluno excluído'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
  `TimeAlterado` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbap_opcoesresposta`
--

CREATE TABLE `tbap_opcoesresposta` (
  `IdOpcao` int(11) NOT NULL,
  `ValorOpcao` int(11) NOT NULL,
  `TextoOpcao` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbap_perguntas`
--

CREATE TABLE `tbap_perguntas` (
  `IdPergunta` int(11) NOT NULL,
  `IdTema` int(11) NOT NULL,
  `TextoPergunta` text NOT NULL,
  `Identificador` char(1) NOT NULL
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

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbap_temas`
--

CREATE TABLE `tbap_temas` (
  `IdTema` int(11) NOT NULL,
  `NomeTema` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbchamada`
--

CREATE TABLE `tbchamada` (
  `IdChamada` int(11) NOT NULL,
  `IdMatricula` int(11) NOT NULL,
  `IdAluno` int(11) DEFAULT NULL,
  `IdCurso` int(11) NOT NULL,
  `IdTurma` int(11) NOT NULL,
  `Dia` int(11) NOT NULL,
  `Mes` int(11) NOT NULL,
  `Ano` int(11) NOT NULL,
  `Data` text DEFAULT NULL,
  `presenca` tinyint(1) NOT NULL DEFAULT 0,
  `falta` tinyint(1) NOT NULL DEFAULT 0,
  `faltajust` tinyint(1) NOT NULL DEFAULT 0,
  `IdColaborador` int(11) DEFAULT NULL,
  `Obs` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbconfig`
--

CREATE TABLE `tbconfig` (
  `IdConfig` int(11) NOT NULL,
  `NomeSistema` varchar(100) DEFAULT 'ConectaOSC',
  `TituloPagina` varchar(150) DEFAULT NULL,
  `MetaDescription` text DEFAULT NULL,
  `MetaAuthor` varchar(100) DEFAULT NULL,
  `MetaKeywords` text DEFAULT NULL,
  `CorPrimaria` varchar(7) DEFAULT NULL,
  `CorSecundaria` varchar(7) DEFAULT NULL,
  `LogoSistema` varchar(255) DEFAULT NULL,
  `ShortcutIcon` varchar(255) DEFAULT NULL,
  `APIzap` text DEFAULT NULL,
  `HeaderEmail` text DEFAULT NULL,
  `TermosUso` longtext DEFAULT NULL,
  `DataCriacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `UltimaAtualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbcurso`
--

CREATE TABLE `tbcurso` (
  `IdCurso` int(11) NOT NULL,
  `NomeCurso` varchar(250) NOT NULL,
  `Duracao` float NOT NULL,
  `Tipo` text NOT NULL,
  `CargaHoraria` float NOT NULL,
  `Termo` varchar(250) DEFAULT NULL,
  `IdProjeto` int(11) DEFAULT NULL,
  `Programa` varchar(250) DEFAULT NULL,
  `Informacoes` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbinteresse`
--

CREATE TABLE `tbinteresse` (
  `IdInteresse` int(11) NOT NULL,
  `IdProjeto` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `Valor` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tblognotificatarefa`
--

CREATE TABLE `tblognotificatarefa` (
  `IdLog` int(11) NOT NULL,
  `IdTarefa` int(11) DEFAULT NULL,
  `TipoEnvio` tinyint(1) NOT NULL,
  `DataEnvio` datetime DEFAULT current_timestamp(),
  `Erro` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbmatricula`
--

CREATE TABLE `tbmatricula` (
  `IdMatricula` int(11) NOT NULL,
  `IdCurso` int(11) NOT NULL,
  `IdTurma` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `vData` text NOT NULL,
  `Habilitado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbnota`
--

CREATE TABLE `tbnota` (
  `IdNota` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `IdColaborador` int(11) NOT NULL,
  `TextoNota` longtext DEFAULT NULL,
  `DataHoraCriacao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbnotificacao`
--

CREATE TABLE `tbnotificacao` (
  `IdNotificacao` int(11) NOT NULL,
  `IdColaborador` int(11) NOT NULL,
  `Nota_Email` tinyint(1) DEFAULT 0,
  `Nota_WhatsApp` tinyint(1) DEFAULT 0,
  `Tarefa_Email` tinyint(1) DEFAULT 0,
  `Tarefa_WhatsApp` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbpaginas`
--

CREATE TABLE `tbpaginas` (
  `IdPagina` int(11) NOT NULL,
  `NomePagina` varchar(100) NOT NULL,
  `DescricaoPagina` varchar(255) DEFAULT NULL,
  `TipoApp` varchar(100) DEFAULT NULL,
  `ArquivoPHP` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbpermissao`
--

CREATE TABLE `tbpermissao` (
  `IdPermissao` int(11) NOT NULL,
  `NomePermissao` varchar(50) NOT NULL,
  `Descricao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbpermissaopagina`
--

CREATE TABLE `tbpermissaopagina` (
  `IdPermissaoPagina` int(11) NOT NULL,
  `IdPermissao` int(11) NOT NULL,
  `Pagina` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbprojeto`
--

CREATE TABLE `tbprojeto` (
  `IdProjeto` int(11) NOT NULL,
  `NomeProjeto` text NOT NULL,
  `LogoProjeto` mediumtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbreduzfoto`
--

CREATE TABLE `tbreduzfoto` (
  `IdAtividade` int(11) NOT NULL,
  `DataHora` datetime NOT NULL,
  `QtdEncontrada` int(11) NOT NULL,
  `Economia` float DEFAULT NULL,
  `Resultado` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbtarefa`
--

CREATE TABLE `tbtarefa` (
  `IdTarefa` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `IdColaborador` int(11) NOT NULL,
  `DescricaoTarefa` text DEFAULT NULL,
  `DataHoraExecucao` datetime NOT NULL,
  `Status` varchar(20) DEFAULT 'pendente',
  `DataHoraCriacao` datetime DEFAULT current_timestamp(),
  `Notificado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbturma`
--

CREATE TABLE `tbturma` (
  `IdTurma` int(11) NOT NULL,
  `NomeTurma` varchar(200) NOT NULL,
  `IdCurso` int(11) NOT NULL,
  `Municipio` varchar(150) NOT NULL,
  `Local` varchar(150) NOT NULL,
  `Obs` mediumtext NOT NULL,
  `Habilitado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tbuser`
--

CREATE TABLE `tbuser` (
  `IdColaborador` int(8) NOT NULL,
  `Foto` varchar(255) NOT NULL,
  `Nome` varchar(255) NOT NULL,
  `Sobrenome` varchar(255) NOT NULL,
  `CPF` varchar(14) NOT NULL,
  `Tipo` varchar(20) NOT NULL,
  `IdPermissao` int(11) DEFAULT NULL,
  `WhatsApp` text DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `Senha` varchar(255) NOT NULL,
  `CidadeEstado` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `Trabalho` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `Habilitado` int(1) NOT NULL,
  `Email_confere` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vwfaixaetaria`
-- (Veja abaixo para a visão atual)
--
CREATE TABLE `vwfaixaetaria` (
`Infantojuvenil` decimal(22,0)
,`60+` decimal(22,0)
,`Outros` decimal(22,0)
,`Total` bigint(21)
);

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vwpermissaousuario`
-- (Veja abaixo para a visão atual)
--
CREATE TABLE `vwpermissaousuario` (
`IdColaborador` int(8)
,`IdPermissao` int(11)
,`NomePermissao` varchar(50)
,`PaginasPermitidas` mediumtext
);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `inscritosevento`
--
ALTER TABLE `inscritosevento`
  ADD PRIMARY KEY (`IdInscrito`);

--
-- Índices de tabela `tbalerta`
--
ALTER TABLE `tbalerta`
  ADD PRIMARY KEY (`idAlerta`);

--
-- Índices de tabela `tbaluno`
--
ALTER TABLE `tbaluno`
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
-- Índices de tabela `tbchamada`
--
ALTER TABLE `tbchamada`
  ADD PRIMARY KEY (`IdChamada`),
  ADD UNIQUE KEY `IdMatricula` (`IdMatricula`,`Dia`,`Mes`,`Ano`),
  ADD KEY `fk_tbChamada_IdCurso` (`IdCurso`),
  ADD KEY `fk_tbChamada_IdTurma` (`IdTurma`),
  ADD KEY `fk_tbChamada_IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbconfig`
--
ALTER TABLE `tbconfig`
  ADD PRIMARY KEY (`IdConfig`);

--
-- Índices de tabela `tbcurso`
--
ALTER TABLE `tbcurso`
  ADD PRIMARY KEY (`IdCurso`);

--
-- Índices de tabela `tbinteresse`
--
ALTER TABLE `tbinteresse`
  ADD PRIMARY KEY (`IdInteresse`),
  ADD UNIQUE KEY `IdUsuario` (`IdUsuario`,`IdProjeto`);

--
-- Índices de tabela `tblognotificatarefa`
--
ALTER TABLE `tblognotificatarefa`
  ADD PRIMARY KEY (`IdLog`),
  ADD KEY `IdTarefa` (`IdTarefa`);

--
-- Índices de tabela `tbmatricula`
--
ALTER TABLE `tbmatricula`
  ADD PRIMARY KEY (`IdMatricula`),
  ADD UNIQUE KEY `IdCurso` (`IdCurso`,`IdTurma`,`IdUsuario`),
  ADD UNIQUE KEY `unique_usuario_curso` (`IdUsuario`,`IdCurso`),
  ADD KEY `fk_tbMatricula_tbCurso` (`IdCurso`),
  ADD KEY `fk_tbMatricula_tbTurma` (`IdTurma`);

--
-- Índices de tabela `tbnota`
--
ALTER TABLE `tbnota`
  ADD PRIMARY KEY (`IdNota`),
  ADD KEY `IdUsuario` (`IdUsuario`),
  ADD KEY `IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbnotificacao`
--
ALTER TABLE `tbnotificacao`
  ADD PRIMARY KEY (`IdNotificacao`),
  ADD UNIQUE KEY `IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbpaginas`
--
ALTER TABLE `tbpaginas`
  ADD PRIMARY KEY (`IdPagina`);

--
-- Índices de tabela `tbpermissao`
--
ALTER TABLE `tbpermissao`
  ADD PRIMARY KEY (`IdPermissao`);

--
-- Índices de tabela `tbpermissaopagina`
--
ALTER TABLE `tbpermissaopagina`
  ADD PRIMARY KEY (`IdPermissaoPagina`),
  ADD KEY `IdPermissao` (`IdPermissao`);

--
-- Índices de tabela `tbprojeto`
--
ALTER TABLE `tbprojeto`
  ADD PRIMARY KEY (`IdProjeto`);

--
-- Índices de tabela `tbreduzfoto`
--
ALTER TABLE `tbreduzfoto`
  ADD PRIMARY KEY (`IdAtividade`);

--
-- Índices de tabela `tbtarefa`
--
ALTER TABLE `tbtarefa`
  ADD PRIMARY KEY (`IdTarefa`),
  ADD KEY `IdUsuario` (`IdUsuario`),
  ADD KEY `IdColaborador` (`IdColaborador`);

--
-- Índices de tabela `tbturma`
--
ALTER TABLE `tbturma`
  ADD PRIMARY KEY (`IdTurma`),
  ADD KEY `fk_tbTurma_tbCurso` (`IdCurso`);

--
-- Índices de tabela `tbuser`
--
ALTER TABLE `tbuser`
  ADD PRIMARY KEY (`IdColaborador`),
  ADD KEY `fk_IdPermissao` (`IdPermissao`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `inscritosevento`
--
ALTER TABLE `inscritosevento`
  MODIFY `IdInscrito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbalerta`
--
ALTER TABLE `tbalerta`
  MODIFY `idAlerta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbaluno`
--
ALTER TABLE `tbaluno`
  MODIFY `IdUsuario` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbap_opcoesresposta`
--
ALTER TABLE `tbap_opcoesresposta`
  MODIFY `IdOpcao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbap_perguntas`
--
ALTER TABLE `tbap_perguntas`
  MODIFY `IdPergunta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbap_respostas`
--
ALTER TABLE `tbap_respostas`
  MODIFY `IdResposta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbap_temas`
--
ALTER TABLE `tbap_temas`
  MODIFY `IdTema` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbchamada`
--
ALTER TABLE `tbchamada`
  MODIFY `IdChamada` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbconfig`
--
ALTER TABLE `tbconfig`
  MODIFY `IdConfig` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbcurso`
--
ALTER TABLE `tbcurso`
  MODIFY `IdCurso` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbinteresse`
--
ALTER TABLE `tbinteresse`
  MODIFY `IdInteresse` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tblognotificatarefa`
--
ALTER TABLE `tblognotificatarefa`
  MODIFY `IdLog` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbmatricula`
--
ALTER TABLE `tbmatricula`
  MODIFY `IdMatricula` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbnota`
--
ALTER TABLE `tbnota`
  MODIFY `IdNota` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbnotificacao`
--
ALTER TABLE `tbnotificacao`
  MODIFY `IdNotificacao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbpaginas`
--
ALTER TABLE `tbpaginas`
  MODIFY `IdPagina` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbpermissao`
--
ALTER TABLE `tbpermissao`
  MODIFY `IdPermissao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbpermissaopagina`
--
ALTER TABLE `tbpermissaopagina`
  MODIFY `IdPermissaoPagina` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbprojeto`
--
ALTER TABLE `tbprojeto`
  MODIFY `IdProjeto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbreduzfoto`
--
ALTER TABLE `tbreduzfoto`
  MODIFY `IdAtividade` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbtarefa`
--
ALTER TABLE `tbtarefa`
  MODIFY `IdTarefa` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbturma`
--
ALTER TABLE `tbturma`
  MODIFY `IdTurma` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tbuser`
--
ALTER TABLE `tbuser`
  MODIFY `IdColaborador` int(8) NOT NULL AUTO_INCREMENT;

-- --------------------------------------------------------

--
-- Estrutura para view `vwfaixaetaria`
--
DROP TABLE IF EXISTS `vwfaixaetaria`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwfaixaetaria`  AS SELECT sum(case when `sub`.`idade` < 18 then 1 else 0 end) AS `Infantojuvenil`, sum(case when `sub`.`idade` >= 60 then 1 else 0 end) AS `60+`, sum(case when `sub`.`idade` >= 18 and `sub`.`idade` < 60 then 1 else 0 end) AS `Outros`, count(0) AS `Total` FROM (select distinct `a`.`IdUsuario` AS `IdUsuario`,timestampdiff(YEAR,str_to_date(`a`.`Nascimento`,'%d/%m/%Y'),curdate()) AS `idade` from (`tbaluno` `a` join `tbmatricula` `m` on(`a`.`IdUsuario` = `m`.`IdUsuario`))) AS `sub` ;

-- --------------------------------------------------------

--
-- Estrutura para view `vwpermissaousuario`
--
DROP TABLE IF EXISTS `vwpermissaousuario`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwpermissaousuario`  AS SELECT `u`.`IdColaborador` AS `IdColaborador`, `u`.`IdPermissao` AS `IdPermissao`, `p`.`NomePermissao` AS `NomePermissao`, group_concat(`pp`.`Pagina` order by `pp`.`Pagina` ASC separator ',') AS `PaginasPermitidas` FROM ((`tbuser` `u` join `tbpermissao` `p` on(`u`.`IdPermissao` = `p`.`IdPermissao`)) left join `tbpermissaopagina` `pp` on(`pp`.`IdPermissao` = `p`.`IdPermissao`)) GROUP BY `u`.`IdColaborador`, `u`.`IdPermissao`, `p`.`NomePermissao` ;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tbaluno`
--
ALTER TABLE `tbaluno`
  ADD CONSTRAINT `FK_tbAluno_tbUser` FOREIGN KEY (`IdColaboradorEnt`) REFERENCES `tbuser` (`IdColaborador`);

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
-- Restrições para tabelas `tbchamada`
--
ALTER TABLE `tbchamada`
  ADD CONSTRAINT `fk_tbChamada_IdColaborador` FOREIGN KEY (`IdColaborador`) REFERENCES `tbuser` (`IdColaborador`),
  ADD CONSTRAINT `fk_tbChamada_IdCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbcurso` (`IdCurso`),
  ADD CONSTRAINT `fk_tbChamada_IdTurma` FOREIGN KEY (`IdTurma`) REFERENCES `tbturma` (`IdTurma`);

--
-- Restrições para tabelas `tblognotificatarefa`
--
ALTER TABLE `tblognotificatarefa`
  ADD CONSTRAINT `tbLogNotificaTarefa_ibfk_1` FOREIGN KEY (`IdTarefa`) REFERENCES `tbtarefa` (`IdTarefa`);

--
-- Restrições para tabelas `tbmatricula`
--
ALTER TABLE `tbmatricula`
  ADD CONSTRAINT `fk_tbMatricula_tbAluno` FOREIGN KEY (`IdUsuario`) REFERENCES `tbaluno` (`IdUsuario`),
  ADD CONSTRAINT `fk_tbMatricula_tbCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbcurso` (`IdCurso`),
  ADD CONSTRAINT `fk_tbMatricula_tbTurma` FOREIGN KEY (`IdTurma`) REFERENCES `tbturma` (`IdTurma`);

--
-- Restrições para tabelas `tbnota`
--
ALTER TABLE `tbnota`
  ADD CONSTRAINT `tbNota_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `tbaluno` (`IdUsuario`),
  ADD CONSTRAINT `tbNota_ibfk_2` FOREIGN KEY (`IdColaborador`) REFERENCES `tbuser` (`IdColaborador`);

--
-- Restrições para tabelas `tbnotificacao`
--
ALTER TABLE `tbnotificacao`
  ADD CONSTRAINT `tbNotificacao_ibfk_1` FOREIGN KEY (`IdColaborador`) REFERENCES `tbuser` (`IdColaborador`);

--
-- Restrições para tabelas `tbpermissaopagina`
--
ALTER TABLE `tbpermissaopagina`
  ADD CONSTRAINT `tbPermissaoPagina_ibfk_1` FOREIGN KEY (`IdPermissao`) REFERENCES `tbpermissao` (`IdPermissao`);

--
-- Restrições para tabelas `tbtarefa`
--
ALTER TABLE `tbtarefa`
  ADD CONSTRAINT `tbTarefa_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `tbaluno` (`IdUsuario`),
  ADD CONSTRAINT `tbTarefa_ibfk_2` FOREIGN KEY (`IdColaborador`) REFERENCES `tbuser` (`IdColaborador`);

--
-- Restrições para tabelas `tbturma`
--
ALTER TABLE `tbturma`
  ADD CONSTRAINT `fk_tbTurma_IdCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbcurso` (`IdCurso`),
  ADD CONSTRAINT `fk_tbTurma_tbCurso` FOREIGN KEY (`IdCurso`) REFERENCES `tbcurso` (`IdCurso`);

--
-- Restrições para tabelas `tbuser`
--
ALTER TABLE `tbuser`
  ADD CONSTRAINT `fk_IdPermissao` FOREIGN KEY (`IdPermissao`) REFERENCES `tbpermissao` (`IdPermissao`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

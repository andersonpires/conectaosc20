-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 08/04/2025 às 17:18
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

--
-- Despejando dados para a tabela `tbpaginas`
--

INSERT INTO `tbpaginas` (`IdPagina`, `NomePagina`, `DescricaoPagina`, `ArquivoPHP`) VALUES
(1, 'Chamada', NULL, 'listTipoChamada.php'),
(2, 'CRM', NULL, 'crm.php'),
(3, 'Alerta', NULL, 'alerta.php'),
(4, 'Listar permissão', NULL, 'listPermissao.php'),
(5, 'Cadastro alunos', NULL, 'formBeneficiario.php'),
(6, 'Listagem simples de alunos', NULL, 'listagemSBenef.php'),
(7, 'Dados dos alunos', NULL, 'listagemBeneficiarios.php'),
(8, 'Aniversariantes', NULL, 'aniversariantes.php'),
(9, 'Gerenciar Cursos', '', 'formCurso.php'),
(10, 'Gerenciar Turmas', '', 'formTurma.php'),
(11, 'Matricular', NULL, 'listagemSBenef.php?msg=%27Selecione%20as%20pessoas%20e%20clique%20em%20Matricular%20Aluno%27'),
(12, 'Listar matrículas', NULL, 'listagemMatriculas.php'),
(13, 'Cadastro colaboradores', NULL, 'formColaborador.php'),
(14, 'Cadastrar permissão', NULL, 'formPermissao.php'),
(16, 'Cadastro de páginas', '', 'formPaginas.php'),
(17, 'Inscrição eventos', '', 'formInscricao.php'),
(18, 'Listar inscritos eventos', '', 'listagemInscritos.php'),
(19, 'Perfil pessoal', '', 'perfil.php'),
(20, 'Relatório frequência', '', 'relFrequencia.php'),
(21, 'Relatório Matriculados', '', 'relMatriculados.php'),
(22, 'Logar novamente', '', 'login.php'),
(23, 'Configurações de sistema', '', 'formConfig.php');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

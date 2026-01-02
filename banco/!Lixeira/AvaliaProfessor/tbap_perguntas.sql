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
-- Estrutura para tabela `tbap_perguntas`
--

CREATE TABLE `tbap_perguntas` (
  `IdPergunta` int(11) NOT NULL,
  `IdTema` int(11) NOT NULL,
  `TextoPergunta` text NOT NULL,
  `Identificador` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `tbap_perguntas`
--

INSERT INTO `tbap_perguntas` (`IdPergunta`, `IdTema`, `TextoPergunta`, `Identificador`) VALUES
(1, 1, 'Dividir o tempo entre preparar aulas, corrigir atividades, planejar avaliações e desenvolver materiais.', 'a'),
(2, 1, 'Lidar com demandas de última hora ou com prazos apertados.', 'b'),
(3, 2, 'Lidar com alunos com diferentes dificuldades (como autismo, TDAH, discalculia) e aplicar metodologias personalizadas.', 'a'),
(4, 2, 'Não ter acesso à treinamentos especializados ou capacitações específicas, de acordo com a necessidade.', 'b'),
(5, 3, 'Criar slides, atividades, mapas mentais, charadas, exemplos contextualizados e outros materiais pedagógicos.', 'a'),
(6, 3, 'Falta de recursos ou materiais prontos, ou mesmo adaptá-los à necessidade.', 'b'),
(7, 4, 'Adaptar aulas e materiais para alunos com deficiência (visual, auditiva, motora, intelectual).', 'a'),
(8, 5, 'Desenvolver aulas criativas e cativantes, especialmente em disciplinas consideradas difíceis ou menos atraentes.', 'a'),
(9, 6, 'Corrigir provas e atividades, planejar recuperação e dar feedback personalizado.', 'a'),
(10, 7, 'Sugestões de soluções criativas para superar limitações de recursos tecnológicos ou físicos.', 'a'),
(11, 8, 'Organizar tarefas para aliviar a carga de trabalho e equilibrar demandas administrativas e pedagógicas.', 'a'),
(12, 9, 'Cumprir e ficar contente com o resultado das demandas da vida pessoal e profissional, sem comprometer a saúde física ou emocional, conseguindo separar uma de outra.', 'a');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tbap_perguntas`
--
ALTER TABLE `tbap_perguntas`
  ADD PRIMARY KEY (`IdPergunta`),
  ADD KEY `IdTema` (`IdTema`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tbap_perguntas`
--
ALTER TABLE `tbap_perguntas`
  MODIFY `IdPergunta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tbap_perguntas`
--
ALTER TABLE `tbap_perguntas`
  ADD CONSTRAINT `tbap_perguntas_ibfk_1` FOREIGN KEY (`IdTema`) REFERENCES `tbap_temas` (`IdTema`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

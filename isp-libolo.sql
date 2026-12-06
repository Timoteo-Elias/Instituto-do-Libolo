-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 06-Dez-2026 às 23:14
-- Versão do servidor: 8.0.30
-- versão do PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dados: `isp-libolo`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `curso`
--

CREATE TABLE `curso` (
  `id_curso` int NOT NULL,
  `nome` text NOT NULL,
  `codigo` text NOT NULL,
  `coordenador` int NOT NULL,
  `duracao` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `curso`
--

INSERT INTO `curso` (`id_curso`, `nome`, `codigo`, `coordenador`, `duracao`) VALUES
(1, 'Direito', 'CU-0001', 1, 5),
(2, 'Gestão Empresarial', 'CU-0002', 1, 4),
(3, 'Comunicação Social', 'CU-0003', 1, 4);

-- --------------------------------------------------------

--
-- Estrutura da tabela `estudante`
--

CREATE TABLE `estudante` (
  `id_estudante` int NOT NULL,
  `processo` varchar(20) COLLATE utf8mb3_unicode_ci NOT NULL,
  `nome` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `bi` varchar(14) COLLATE utf8mb3_unicode_ci NOT NULL,
  `genero` enum('Masculino','Femenino') COLLATE utf8mb3_unicode_ci NOT NULL,
  `data_nascimento` date NOT NULL,
  `nome_pai` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `nome_mae` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `telefone` varchar(15) COLLATE utf8mb3_unicode_ci NOT NULL,
  `id_user` int DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Extraindo dados da tabela `estudante`
--

INSERT INTO `estudante` (`id_estudante`, `processo`, `nome`, `bi`, `genero`, `data_nascimento`, `nome_pai`, `nome_mae`, `email`, `telefone`, `id_user`, `data_cadastro`) VALUES
(1, '', 'Timóteo Elias Armando', '005904505bo033', 'Masculino', '2026-07-17', 'telmo', 'guida', 'atimoteoelias@gmail.com', '941297933', NULL, '2026-11-17 08:22:00'),
(2, '00001', 'Timóteo Elias Armando', '003456798la056', 'Masculino', '1998-02-25', 'Timóteo Elias Armando', 'Timóteo Elias Armando', 'atimoteoelias@gmail.com', '941297933', NULL, '2026-11-17 08:25:29');

-- --------------------------------------------------------

--
-- Estrutura da tabela `faculdade`
--

CREATE TABLE `faculdade` (
  `id_faculdade` int NOT NULL,
  `faculdade` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `data_abertura` timestamp NULL DEFAULT NULL,
  `decano` int NOT NULL,
  `vice_decano_academica` int NOT NULL,
  `vice_decano_cientifica` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `faculdade`
--

INSERT INTO `faculdade` (`id_faculdade`, `faculdade`, `codigo`, `data_abertura`, `decano`, `vice_decano_academica`, `vice_decano_cientifica`) VALUES
(1, 'Direito', 'FD-0001', '2000-12-31 23:00:00', 1, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `funcionario`
--

CREATE TABLE `funcionario` (
  `id_funcionario` int NOT NULL,
  `codigo` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `nome` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `nif` varchar(14) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `genero` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `data_nascimento` date NOT NULL,
  `formacao` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci DEFAULT NULL,
  `nivel` varchar(100) CHARACTER SET utf32 COLLATE utf32_unicode_ci DEFAULT NULL,
  `funcao` varchar(100) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `imagem` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf32 COLLATE utf32_unicode_ci DEFAULT NULL,
  `telefone` varchar(100) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_atualizado` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `usuario` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_unicode_ci;

--
-- Extraindo dados da tabela `funcionario`
--

INSERT INTO `funcionario` (`id_funcionario`, `codigo`, `nome`, `nif`, `genero`, `data_nascimento`, `formacao`, `nivel`, `funcao`, `imagem`, `email`, `telefone`, `data_cadastro`, `data_atualizado`, `usuario`) VALUES
(1, 'FU-0001', 'Paulo Victor Armando', '940523444', 'Masculino', '2026-11-04', 'Professor', 'Licenciatura', 'Professor', '', 'paulovictorarmando@hotmail.com', '940523444', '2026-11-06 13:51:21', '2026-11-06 13:51:21', 3);

-- --------------------------------------------------------

--
-- Estrutura da tabela `lectivo`
--

CREATE TABLE `lectivo` (
  `id_lectivo` int NOT NULL,
  `ano` varchar(20) COLLATE utf8mb3_unicode_ci NOT NULL,
  `estado` enum('Ativo','Bloqueado') COLLATE utf8mb3_unicode_ci NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Extraindo dados da tabela `lectivo`
--

INSERT INTO `lectivo` (`id_lectivo`, `ano`, `estado`, `data_cadastro`) VALUES
(1, '2026-2027', 'Ativo', '2026-11-17 21:21:29');

-- --------------------------------------------------------

--
-- Estrutura da tabela `matricula`
--

CREATE TABLE `matricula` (
  `id_matricula` int NOT NULL,
  `id_estudante` int NOT NULL,
  `id_curso` int NOT NULL,
  `id_turma` int NOT NULL,
  `tipo` enum('Nova','Confirmacao') COLLATE utf8mb3_unicode_ci NOT NULL,
  `nivel` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `id_lectivo` int NOT NULL,
  `estado` enum('Pendente','Ativo','Cancelado') COLLATE utf8mb3_unicode_ci NOT NULL,
  `data_matricula` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Extraindo dados da tabela `matricula`
--

INSERT INTO `matricula` (`id_matricula`, `id_estudante`, `id_curso`, `id_turma`, `tipo`, `nivel`, `id_lectivo`, `estado`, `data_matricula`) VALUES
(1, 1, 1, 4, 'Nova', '1 ano', 1, 'Pendente', '2026-12-05 20:24:31');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pagamento`
--

CREATE TABLE `pagamento` (
  `id_pagamento` int NOT NULL,
  `id_estudante` int NOT NULL,
  `id_matricula` int DEFAULT NULL,
  `recibo` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `tipo` enum('Propina','Matricula','Outro') COLLATE utf8mb3_unicode_ci NOT NULL,
  `referencia` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `metodo` enum('TPA','Depósito','Transferência') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `valor` decimal(10,0) NOT NULL,
  `desc` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `id_user` int NOT NULL,
  `data_pagamento` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('Confirmado','Anulado') COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `turma`
--

CREATE TABLE `turma` (
  `id_turma` int NOT NULL,
  `nome` text NOT NULL,
  `codigo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `periodo` text NOT NULL,
  `nivel` int NOT NULL,
  `curso` int NOT NULL,
  `limite` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `turma`
--

INSERT INTO `turma` (`id_turma`, `nome`, `codigo`, `periodo`, `nivel`, `curso`, `limite`) VALUES
(1, 'TM-B', 'TM-001', 'Manhã', 1, 1, 20),
(2, 'TM-B', 'TM-002', 'Manhã', 1, 2, 20),
(3, 'TM-A', 'TM-003', 'Manhã', 2, 2, 60),
(4, 'TM-A', 'TM-004', 'Tarde', 2, 1, 40),
(5, 'TM-E', 'TM-005', 'Noite', 5, 1, 70);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuario`
--

CREATE TABLE `usuario` (
  `id_user` int NOT NULL,
  `nome` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `perfil` enum('admin','secretaria','contabilidade','coordenador','professor','aluno') CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `senha` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci NOT NULL,
  `foto` varchar(255) CHARACTER SET utf32 COLLATE utf32_unicode_ci DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_unicode_ci;

--
-- Extraindo dados da tabela `usuario`
--

INSERT INTO `usuario` (`id_user`, `nome`, `email`, `perfil`, `senha`, `foto`, `data_cadastro`) VALUES
(3, 'paulo', 'paulo@gmail.com', 'contabilidade', '$2y$10$33e7epuI4smtIQIp6xJX9eNETFw5JTySOyhTBhUP/vH17kDGfZVoO', '503f777fb76008af289207a80ec56567.jpeg', '2026-10-17 22:07:29'),
(4, 'paulina', 'paulina@gmail.com', 'coordenador', '$2y$10$nu1XqUMtGu73k52nLoMhTuD877h7IERIT9syGpRGjDQJUPyFBuFeC', '58d8bc05750bfb192f69e4ded0f1eafa.jpeg', '2026-10-17 22:09:28'),
(6, 'timoteo', 'atimoteoelias@gmail.com', 'admin', '$2y$10$qWlP87zs.LGIh1VBUwlSMexQvhvfq6R1vI38PEytYw3E5TMHebCMq', 'bd2923d3ae30614810221432a8a2fc5c.jpeg', '2026-10-17 22:38:01'),
(7, 'Helena', 'helena@gmail.com', 'contabilidade', '$2y$10$kwp1Xi9kbDUxMCVyN2GPduCqoA97C37H0FKlwrjznn8mR15DLb/1e', 'f97a57fa1c5d6fb91d2daa44072f326b.jpeg', '2026-10-17 22:42:13'),
(10, 'jose', 'jose@gmail.com', 'admin', '$2y$10$KxVwdALvwsY8bk1mINxg6ujIrQhwWVKDU0yrO/usvnxosoYD5SYW6', '3cd18d0ef34dcf6986c3fa8a4ff9f589.jpeg', '2026-10-18 00:33:48'),
(11, 'Cristina', 'cristina@gmail.com', 'secretaria', '$2y$10$7mf/xtwo3Zax7LyNb2UsmeHpuz6DkwiW07zxYoMEWG20s8XNMaUhC', '5bb86c6fa95435a0d1ba86c71a4336b8.jpeg', '2026-10-18 00:37:35'),
(13, 'coordenador', 'cordenador@gmail.com', 'coordenador', '$2y$12$lMHGjDDuoCRfRPt4uVJ4OuquZzB.3Kya.AatkCjKBVB3XsmZj1Aoi', '', '2026-11-12 22:05:32');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `curso`
--
ALTER TABLE `curso`
  ADD PRIMARY KEY (`id_curso`),
  ADD KEY `cordenador` (`coordenador`);

--
-- Índices para tabela `estudante`
--
ALTER TABLE `estudante`
  ADD PRIMARY KEY (`id_estudante`),
  ADD KEY `id_user` (`id_user`);

--
-- Índices para tabela `faculdade`
--
ALTER TABLE `faculdade`
  ADD PRIMARY KEY (`id_faculdade`),
  ADD KEY `decano` (`decano`),
  ADD KEY `vice_decano_academica` (`vice_decano_academica`),
  ADD KEY `vice_decano_cientifica` (`vice_decano_cientifica`);

--
-- Índices para tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD PRIMARY KEY (`id_funcionario`),
  ADD KEY `usuario` (`usuario`);

--
-- Índices para tabela `lectivo`
--
ALTER TABLE `lectivo`
  ADD PRIMARY KEY (`id_lectivo`);

--
-- Índices para tabela `matricula`
--
ALTER TABLE `matricula`
  ADD PRIMARY KEY (`id_matricula`),
  ADD KEY `id_curso` (`id_curso`),
  ADD KEY `id_estudante` (`id_estudante`),
  ADD KEY `id_lectivo` (`id_lectivo`),
  ADD KEY `id_turma` (`id_turma`);

--
-- Índices para tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`id_pagamento`),
  ADD KEY `id_estudante` (`id_estudante`),
  ADD KEY `id_matricula` (`id_matricula`),
  ADD KEY `id_user` (`id_user`);

--
-- Índices para tabela `turma`
--
ALTER TABLE `turma`
  ADD PRIMARY KEY (`id_turma`);

--
-- Índices para tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `curso`
--
ALTER TABLE `curso`
  MODIFY `id_curso` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `estudante`
--
ALTER TABLE `estudante`
  MODIFY `id_estudante` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `faculdade`
--
ALTER TABLE `faculdade`
  MODIFY `id_faculdade` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `funcionario`
--
ALTER TABLE `funcionario`
  MODIFY `id_funcionario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `lectivo`
--
ALTER TABLE `lectivo`
  MODIFY `id_lectivo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `matricula`
--
ALTER TABLE `matricula`
  MODIFY `id_matricula` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `id_pagamento` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `turma`
--
ALTER TABLE `turma`
  MODIFY `id_turma` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `curso`
--
ALTER TABLE `curso`
  ADD CONSTRAINT `curso_ibfk_1` FOREIGN KEY (`coordenador`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `estudante`
--
ALTER TABLE `estudante`
  ADD CONSTRAINT `estudante_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `usuario` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `faculdade`
--
ALTER TABLE `faculdade`
  ADD CONSTRAINT `faculdade_ibfk_1` FOREIGN KEY (`decano`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `faculdade_ibfk_2` FOREIGN KEY (`vice_decano_academica`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `faculdade_ibfk_3` FOREIGN KEY (`vice_decano_cientifica`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD CONSTRAINT `funcionario_ibfk_1` FOREIGN KEY (`usuario`) REFERENCES `usuario` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `matricula`
--
ALTER TABLE `matricula`
  ADD CONSTRAINT `matricula_ibfk_1` FOREIGN KEY (`id_curso`) REFERENCES `curso` (`id_curso`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `matricula_ibfk_2` FOREIGN KEY (`id_estudante`) REFERENCES `estudante` (`id_estudante`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `matricula_ibfk_3` FOREIGN KEY (`id_lectivo`) REFERENCES `lectivo` (`id_lectivo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `matricula_ibfk_4` FOREIGN KEY (`id_turma`) REFERENCES `turma` (`id_turma`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD CONSTRAINT `pagamento_ibfk_1` FOREIGN KEY (`id_estudante`) REFERENCES `estudante` (`id_estudante`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pagamento_ibfk_2` FOREIGN KEY (`id_matricula`) REFERENCES `matricula` (`id_matricula`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pagamento_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `usuario` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

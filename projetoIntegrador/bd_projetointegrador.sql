-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09/12/2026 às 14:38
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
-- Banco de dados: `bd_projetointegrador`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_reclamacoes_anonimas`
--

CREATE TABLE `tb_reclamacoes_anonimas` (
  `id_reclamacao` int(11) NOT NULL,
  `protocolo` varchar(11) NOT NULL,
  `senha` varchar(8) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `assunto` varchar(255) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `sugestao` text DEFAULT NULL,
  `bairro` varchar(200) DEFAULT NULL,
  `rua` varchar(200) DEFAULT NULL,
  `complemento` text DEFAULT NULL,
  `foto` text DEFAULT NULL,
  `dataInicial` timestamp NOT NULL DEFAULT current_timestamp(),
  `dataFinal` timestamp NULL DEFAULT NULL,
  `status` enum('Enviada','Recebida','Encaminhada','Finalizada','Cancelada') NOT NULL DEFAULT 'Enviada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_reclamacoes_anonimas`
--

INSERT INTO `tb_reclamacoes_anonimas` (`id_reclamacao`, `protocolo`, `senha`, `categoria`, `assunto`, `descricao`, `sugestao`, `bairro`, `rua`, `complemento`, `foto`, `dataInicial`, `dataFinal`, `status`) VALUES
(1, '1', '123', 'Água', 'Água ruim', 'Água ruim', 'Melhorar a água', NULL, NULL, NULL, NULL, '2026-11-27 13:51:33', NULL, 'Cancelada'),
(2, '2', '321', 'Luz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 14:13:14', NULL, 'Cancelada'),
(3, '2147483647', 'gChPD36E', 'Limpeza Pública', 'Lixo', '', '', '', '', '', NULL, '2026-11-30 14:00:28', NULL, ''),
(6, '68303469083', 'Ori3G8E3', 'Educação', 'Escola Pública', 'Tá ruim', '', '', '', '', NULL, '2026-11-30 14:18:45', NULL, ''),
(7, '66366963376', 'V3lmZfbm', 'Iluminação Pública', 'Tá escuro', 'Luz queimada', '', '', '', '', NULL, '2026-11-30 14:21:17', NULL, ''),
(8, '76778655384', '80BcA0KX', 'Água', '', '', '', '', '', '', NULL, '2026-11-30 14:22:52', NULL, 'Cancelada'),
(9, '94596055203', 'tda5pMxi', 'Limpeza Pública', 'teste foto', '', '', '', '', '', 'uploads/47ba218c8cff9baabbbcd8b3d099a700.jpg', '2026-12-01 11:20:00', NULL, ''),
(10, '99600732317', '7og4v1xW', 'Água', 'teste sem foto', '', '', '', '', '', NULL, '2026-12-01 12:08:53', NULL, 'Cancelada'),
(11, '81304495108', 'pNlvALNX', 'Educação', '', '', '', '', '', '', NULL, '2026-12-01 13:30:07', NULL, 'Enviada'),
(12, '77557252680', '777xvENV', 'Saúde', '', '', '', '', '', '', NULL, '2026-12-02 13:39:08', NULL, 'Enviada'),
(13, '11373951334', 'jSX8JbDq', 'Educação', '', '', '', '', '', '', NULL, '2026-12-02 13:45:57', NULL, 'Enviada'),
(14, '23483970050', '4BMMtNvp', 'Água', '', '', '', '', '', '', NULL, '2026-12-02 13:52:22', NULL, 'Enviada'),
(15, '47328841079', 'tvTvpqWw', 'Iluminação Pública', '', '', '', '', '', '', NULL, '2026-12-02 13:54:19', NULL, 'Enviada'),
(16, '57700253104', '9D2w09TJ', 'Limpeza Pública', 'teste foto', '', '', '', '', '', 'uploads/7e3c5b6dd8e31bc888760c643afd34fc.png', '2026-12-02 14:12:48', NULL, 'Enviada');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_servidores`
--

CREATE TABLE `tb_servidores` (
  `id_servidor` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(60) NOT NULL,
  `categoria` varchar(150) NOT NULL,
  `status` enum('Ativo','Inativo') NOT NULL DEFAULT 'Ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_servidores`
--

INSERT INTO `tb_servidores` (`id_servidor`, `nome`, `email`, `senha`, `categoria`, `status`) VALUES
(1, 'João', 'joao@email.com', '$2y$10$IwdVxtQp10oFaN5cioE/XuqblwsDp9dBiRhiCZS9xrErId7P9Mv7i', 'Moderador', 'Ativo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_usuarios`
--

CREATE TABLE `tb_usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `cpf` varchar(11) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `notificacao` tinyint(1) NOT NULL,
  `status` enum('Ativo','Inativo') NOT NULL DEFAULT 'Ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_usuarios`
--

INSERT INTO `tb_usuarios` (`id_usuario`, `nome`, `cpf`, `email`, `senha`, `notificacao`, `status`) VALUES
(1, 'Eu', '94225241050', 'eu@email.com', '$2y$10$DizbMglU6Oq4Nsif/fPLfONmNyEZWJNYqEwfLu8GgyATrWQjRAATG', 0, 'Ativo'),
(2, 'Outro', '23866133057', 'outro@email.com', '$2y$10$1nLZLgwooLQK5XKMrYWTKOWUQ6Zl5UzyH/edjU81HCNqQha5RPQHu', 0, 'Ativo'),
(3, 'Mais um', '20221526030', 'maisum@email.com', '$2y$10$UQsPT5PQYSAuKfmHdUI5Su9jWF5ycsc5efeC4vVJVlZeBHpY0dcYO', 0, 'Ativo'),
(4, 'e lá vamos nós', '77186902022', 'elavamosnos@email.com', '$2y$10$gHEXirTGEkaKkPZWw1VZCOJjzBtwlVgYfuLZMqc0W21n2KWiEGbdm', 0, 'Ativo'),
(5, 'agora vai', '74111737030', 'agoravai@email.com', '$2y$10$B.qJfbf3TMIQLIpo3OnT3.JBJOR/4T3KU9kUSy7pechuNK5fFqno2', 1, 'Ativo'),
(6, 'só pra garantir', '98184823010', 'certeza@email.com', '$2y$10$8SZvIE.SgUUCRouL5KVfj.lDs3hlvt2jdY8Q6pCb2wtiJl0aedBvK', 0, 'Ativo'),
(7, 'teste', '02047297001', 'teste@email.com', '$2y$10$1gqnzOWC21Tpu3Lc0qciQOTsJW4VxtjyLaiCm4QCIEDS/SpeiNJz6', 1, 'Ativo'),
(8, 'eu mesmo', '82005542016', 'eumesmo@email.com', '$2y$10$q/ceRhTgGdugvK2F0Lrs4u/Ni2cLPF0GFhFUvySbVdNrR37fJHcpO', 1, 'Ativo'),
(9, 'Theo', '82026767033', 'theo@email.com', '$2y$10$eg6N3TY51K1wQDeXkoi/Qek96siSPQfOsv37ginnobtQ6/kJTkFmC', 1, 'Ativo');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tb_reclamacoes_anonimas`
--
ALTER TABLE `tb_reclamacoes_anonimas`
  ADD PRIMARY KEY (`id_reclamacao`),
  ADD UNIQUE KEY `id_reclamacao` (`id_reclamacao`,`protocolo`),
  ADD UNIQUE KEY `UQ_protocolo` (`protocolo`);

--
-- Índices de tabela `tb_servidores`
--
ALTER TABLE `tb_servidores`
  ADD PRIMARY KEY (`id_servidor`),
  ADD UNIQUE KEY `UQ_email_servidor` (`email`);

--
-- Índices de tabela `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `UQ_cpf` (`cpf`),
  ADD UNIQUE KEY `UQ_email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_reclamacoes_anonimas`
--
ALTER TABLE `tb_reclamacoes_anonimas`
  MODIFY `id_reclamacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `tb_servidores`
--
ALTER TABLE `tb_servidores`
  MODIFY `id_servidor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

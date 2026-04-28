-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 25-Ago-2025 às 00:55
-- Versão do servidor: 10.4.17-MariaDB
-- versão do PHP: 7.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `lavandaria`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `historico`
--

CREATE TABLE `historico` (
  `id_h` int(11) NOT NULL,
  `descricao_h` varchar(200) NOT NULL,
  `idf` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_agendamento`
--

CREATE TABLE `tb_agendamento` (
  `id_a` int(11) NOT NULL,
  `codigo_a` varchar(50) NOT NULL,
  `data_a` date NOT NULL,
  `status_a` varchar(20) DEFAULT NULL,
  `idc` int(11) NOT NULL,
  `idf` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `tb_agendamento`
--

INSERT INTO `tb_agendamento` (`id_a`, `codigo_a`, `data_a`, `status_a`, `idc`, `idf`) VALUES
(11, 'AG17-06', '2025-08-06', '', 17, 1),
(12, 'AG18-13', '2025-08-13', '', 18, 1),
(14, 'AG20-24', '2025-08-24', 'Pendente', 20, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_artigo`
--

CREATE TABLE `tb_artigo` (
  `id_ar` int(11) NOT NULL,
  `cod_agend` varchar(20) DEFAULT NULL,
  `tipo_artigo` varchar(10) NOT NULL,
  `qtd_artigo` varchar(15) NOT NULL,
  `descricao_artigo` varchar(100) NOT NULL,
  `situacao_artigo` varchar(10) NOT NULL,
  `status_artigo` varchar(15) DEFAULT NULL,
  `idc` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `tb_artigo`
--

INSERT INTO `tb_artigo` (`id_ar`, `cod_agend`, `tipo_artigo`, `qtd_artigo`, `descricao_artigo`, `situacao_artigo`, `status_artigo`, `idc`) VALUES
(6, 'AG17-06', 'Roupa', '3', 'Casaco Preto, Camisa Branca e colete preto.\r\n', 'Pendente', 'Em tratamento', 17),
(7, 'AG18-13', 'Roupa', '2', 'Uma calça preta e uma camisa Branca.', 'Pendente', 'Em tratamento', 18),
(9, 'AG20-24', 'Roupa', '2', 'Camisa social branca e calça social preta.', 'Pendente', 'Pendente', 20);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_cliente`
--

CREATE TABLE `tb_cliente` (
  `id_c` int(11) NOT NULL,
  `nome_c` varchar(50) NOT NULL,
  `morada_c` varchar(50) NOT NULL,
  `telefone_c` varchar(20) NOT NULL,
  `email_c` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `tb_cliente`
--

INSERT INTO `tb_cliente` (`id_c`, `nome_c`, `morada_c`, `telefone_c`, `email_c`) VALUES
(17, 'Helena', 'Soyo', '900000000', 'h@gmail.com'),
(18, 'Daniel Antonio', 'kungue yenguele', '925760414', 'da@gmail.com'),
(20, 'Raquel Lau', 'Kukala Kiako', '932456789', 'r@gmail.com');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_entrega`
--

CREATE TABLE `tb_entrega` (
  `id_e` int(11) NOT NULL,
  `data_e` date NOT NULL,
  `tipo_e` varchar(15) NOT NULL,
  `status_e` varchar(15) DEFAULT NULL,
  `idar` int(11) NOT NULL,
  `id_fun` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `tb_entrega`
--

INSERT INTO `tb_entrega` (`id_e`, `data_e`, `tipo_e`, `status_e`, `idar`, `id_fun`) VALUES
(1, '2025-08-13', 'Presencial', 'Não Concluído', 6, 1),
(4, '2025-08-13', 'Presencial', 'Não Concluído', 7, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_funcionario`
--

CREATE TABLE `tb_funcionario` (
  `id_f` int(11) NOT NULL,
  `nome_f` varchar(40) NOT NULL,
  `email_f` varchar(40) NOT NULL,
  `morada_f` varchar(40) NOT NULL,
  `telefone_f` varchar(20) NOT NULL,
  `nivel_acesso` varchar(20) NOT NULL,
  `senha` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `tb_funcionario`
--

INSERT INTO `tb_funcionario` (`id_f`, `nome_f`, `email_f`, `morada_f`, `telefone_f`, `nivel_acesso`, `senha`) VALUES
(1, 'Gomes Londa', 'admin@admin', 'Soyo-Kintambi', '900000000', 'Admin', '202cb962ac59075b964b07152d234b70');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_pagamento`
--

CREATE TABLE `tb_pagamento` (
  `id_p` int(11) NOT NULL,
  `qtd_pagar` varchar(20) NOT NULL,
  `forma_p` varchar(15) NOT NULL,
  `status_p` varchar(15) NOT NULL,
  `data_p` date NOT NULL,
  `ida` int(11) NOT NULL,
  `idf` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `tb_pagamento`
--

INSERT INTO `tb_pagamento` (`id_p`, `qtd_pagar`, `forma_p`, `status_p`, `data_p`, `ida`, `idf`) VALUES
(6, '6000', 'Presencial', 'Bloqueado', '2025-08-22', 11, 1),
(7, '4000', 'Cartão', 'Confirmado', '2025-08-14', 12, 1),
(9, '3000', 'Cartão', 'Pendente', '2025-08-24', 14, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `historico`
--
ALTER TABLE `historico`
  ADD PRIMARY KEY (`id_h`),
  ADD KEY `idf` (`idf`);

--
-- Índices para tabela `tb_agendamento`
--
ALTER TABLE `tb_agendamento`
  ADD PRIMARY KEY (`id_a`),
  ADD KEY `tb_agendamento_ibfk_1` (`idc`),
  ADD KEY `idf` (`idf`);

--
-- Índices para tabela `tb_artigo`
--
ALTER TABLE `tb_artigo`
  ADD PRIMARY KEY (`id_ar`),
  ADD KEY `idc` (`idc`);

--
-- Índices para tabela `tb_cliente`
--
ALTER TABLE `tb_cliente`
  ADD PRIMARY KEY (`id_c`);

--
-- Índices para tabela `tb_entrega`
--
ALTER TABLE `tb_entrega`
  ADD PRIMARY KEY (`id_e`),
  ADD KEY `tb_entrega_ibfk_1` (`idar`),
  ADD KEY `id_fun` (`id_fun`);

--
-- Índices para tabela `tb_funcionario`
--
ALTER TABLE `tb_funcionario`
  ADD PRIMARY KEY (`id_f`);

--
-- Índices para tabela `tb_pagamento`
--
ALTER TABLE `tb_pagamento`
  ADD PRIMARY KEY (`id_p`),
  ADD KEY `ida` (`ida`),
  ADD KEY `idf` (`idf`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `historico`
--
ALTER TABLE `historico`
  MODIFY `id_h` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_agendamento`
--
ALTER TABLE `tb_agendamento`
  MODIFY `id_a` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `tb_artigo`
--
ALTER TABLE `tb_artigo`
  MODIFY `id_ar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `tb_cliente`
--
ALTER TABLE `tb_cliente`
  MODIFY `id_c` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `tb_entrega`
--
ALTER TABLE `tb_entrega`
  MODIFY `id_e` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tb_funcionario`
--
ALTER TABLE `tb_funcionario`
  MODIFY `id_f` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `tb_pagamento`
--
ALTER TABLE `tb_pagamento`
  MODIFY `id_p` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `historico`
--
ALTER TABLE `historico`
  ADD CONSTRAINT `historico_ibfk_1` FOREIGN KEY (`idf`) REFERENCES `tb_funcionario` (`id_f`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_agendamento`
--
ALTER TABLE `tb_agendamento`
  ADD CONSTRAINT `tb_agendamento_ibfk_1` FOREIGN KEY (`idc`) REFERENCES `tb_cliente` (`id_c`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_agendamento_ibfk_2` FOREIGN KEY (`idf`) REFERENCES `tb_funcionario` (`id_f`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_artigo`
--
ALTER TABLE `tb_artigo`
  ADD CONSTRAINT `tb_artigo_ibfk_1` FOREIGN KEY (`idc`) REFERENCES `tb_cliente` (`id_c`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_entrega`
--
ALTER TABLE `tb_entrega`
  ADD CONSTRAINT `tb_entrega_ibfk_1` FOREIGN KEY (`idar`) REFERENCES `tb_artigo` (`id_ar`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_entrega_ibfk_2` FOREIGN KEY (`id_fun`) REFERENCES `tb_funcionario` (`id_f`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_pagamento`
--
ALTER TABLE `tb_pagamento`
  ADD CONSTRAINT `tb_pagamento_ibfk_1` FOREIGN KEY (`ida`) REFERENCES `tb_agendamento` (`id_a`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_pagamento_ibfk_2` FOREIGN KEY (`idf`) REFERENCES `tb_funcionario` (`id_f`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

create database projetoPalmeiras;
use projetoPalmeiras;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06/12/2026 às 22:34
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
-- Banco de dados: `projetopalmeiras`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente`
--

CREATE TABLE `cliente` (
  `CPF` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `endereco` varchar(200) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(16) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cliente`
--

INSERT INTO `cliente` (`CPF`, `nome`, `telefone`, `endereco`, `email`, `senha`) VALUES
(10, '10', '10', '10', '10', '10'),
(111, 'teste', 't111', 'teste', 'teste', '111');

-- --------------------------------------------------------

--
-- Estrutura para tabela `compra`
--

CREATE TABLE `compra` (
  `codigoCompra` int(11) NOT NULL,
  `dataCompra` datetime NOT NULL,
  `precoTotal` decimal(10,2) NOT NULL,
  `clienteCPF` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `itemscompra`
--

CREATE TABLE `itemscompra` (
  `compraCodigoCompra` int(11) NOT NULL,
  `produtoCodigoProduto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto`
--

CREATE TABLE `produto` (
  `codigoProduto` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `preco` decimal(8,2) NOT NULL,
  `srcImg` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produto`
--

INSERT INTO `produto` (`codigoProduto`, `nome`, `preco`, `srcImg`) VALUES
(1, 'Bobojaco Anorack', 480.00, 'bobjackAnorack.png'),
(3, 'Mancha Verde 1983', 90.00, 'ManchaVerde.png'),
(4, 'Oversize Trio de Ferro', 90.00, 'TrioDeFerro.png'),
(5, 'Camiseta Manga Longa MV', 90.00, 'mangaLonga.png'),
(6, 'Regata Academia - Mancha', 90.00, 'regataMasculina.png'),
(7, 'Bermuda Ragby MV', 150.00, 'bermudaM.png'),
(8, 'Camisa Oversize Mancha', 120.00, 'oversizedMancha.png'),
(9, 'Calça de Moletom MV', 180.00, 'calçaMoletomM.png'),
(10, 'Jaqueta Mancha Verde', 250.00, 'jaquetaMasculina.png'),
(11, 'Shorts Premium Manchinha', 100.00, 'shortPremium.png'),
(12, 'Cropped Mancha', 80.00, 'croppedMancha.png'),
(13, 'Top Tradicional', 90.00, 'topMancha.png'),
(14, 'Shorts Feminino Tradicional', 100.00, 'shortTradicional.png'),
(15, 'Calça Legging Elástico', 130.00, 'calçaLegging.png'),
(16, 'Bolsa Feminina - Verde', 90.00, 'bolsaFeminina.png'),
(17, 'Jaqueta Corta Vento Feminina', 320.00, 'jaquetaFeminina.png'),
(18, 'Bolsa Feminina - Branca', 120.00, 'bolsaBranca.png'),
(19, 'Regata Branca Mancha Verde', 80.00, 'regataFeminina.png');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`CPF`);

--
-- Índices de tabela `compra`
--
ALTER TABLE `compra`
  ADD PRIMARY KEY (`codigoCompra`);

--
-- Índices de tabela `produto`
--
ALTER TABLE `produto`
  ADD PRIMARY KEY (`codigoProduto`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `compra`
--
ALTER TABLE `compra`
  MODIFY `codigoCompra` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produto`
--
ALTER TABLE `produto`
  MODIFY `codigoProduto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

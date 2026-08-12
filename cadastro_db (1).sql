-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Tempo de geração: 12/08/2026 às 14:11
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
-- Banco de dados: `cadastro_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `data_cadastro`, `foto_perfil`) VALUES
(1, 'marcos', 'nickolasproplay45@gmail.com', '$2y$10$r94gaJlnXFf3kqZrCr.yP.bsp916vkcxDwBBWOam2Tzr7zO5YsRjm', '2026-08-11 12:55:33', NULL),
(2, 'joao carlos', 'joaocarlos07@gmail.com', '$2y$10$VR3pqHt/PEzqfbZYzJG8Xey0879SamBJM7NBT5J43S.UF/5ZhWnXS', '2026-08-11 12:59:49', NULL),
(3, 'luisa', 'gatomiudo06@gmail.com', '$2y$10$mjg6fz6VWkv8VV3YJF9Ugupzbb1qHReIsaBiixxrnB64snqll9TVO', '2026-08-11 13:03:11', NULL),
(4, 'heitor', 'heitorsimps@gmail.com', '$2y$10$bCEk35iZKlpiTkub1s141upVndj4JDa4yty0miTV5qNWM1BS5UgLO', '2026-08-12 11:34:07', NULL),
(5, 'xurumfumquila', 'biribinha@gmail.com', '$2y$10$XYy6VHLdIci6moJEJnYni.BS3U2t7WgiSC7mmBdehflvO5gYPJ41q', '2026-08-12 11:35:44', NULL),
(6, 'Admin', 'Admin@gmail.com', '$2y$10$5GWt3Bqjn9aWz0cB6a39kexmvP.3qABYAYRkQmyxTu6slSt8k9Ftu', '2026-08-12 11:37:15', 'uploads/perfil_6_1786536036.jpg');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

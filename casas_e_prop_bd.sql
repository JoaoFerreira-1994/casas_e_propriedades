-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 21-Set-2025 às 23:33
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `casas_e_prop_bd`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `carousel`
--

CREATE TABLE `carousel` (
  `id` int(11) NOT NULL,
  `imagem` varchar(500) NOT NULL,
  `titulo` varchar(500) NOT NULL,
  `texto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `carousel`
--

INSERT INTO `carousel` (`id`, `imagem`, `titulo`, `texto`) VALUES
(1, 'http://localhost/casas_e_propriedades/public/imagens/banner/cabecalho1.jpg', 'Casas & Propriedades', 'Experiência - Profissionalismo'),
(2, 'http://localhost/casas_e_propriedades/public/imagens/banner/cabecalho2.jpg', 'Casas & Propriedades', 'Sustentabilidade - Qualidade de vida'),
(3, 'http://localhost/casas_e_propriedades/public/imagens/banner/cabecalho5.jpg', 'Casas & Propriedades', 'Experiência - Qualidade de Construção'),
(4, 'http://localhost/casas_e_propriedades/public/imagens/banner/cabecalho3.jpg', 'Casas & Propriedades', 'Engenharia - Arquitectura'),
(5, 'http://localhost/casas_e_propriedades/public/imagens/banner/cabecalho4.jpg', 'Casa & Propriedades', 'Experiência - Qualidade de Construção');

-- --------------------------------------------------------

--
-- Estrutura da tabela `contactos`
--

CREATE TABLE `contactos` (
  `id` int(11) NOT NULL,
  `morada` varchar(500) NOT NULL,
  `telefone` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `facebook` varchar(500) NOT NULL,
  `email_formulario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `contactos`
--

INSERT INTO `contactos` (`id`, `morada`, `telefone`, `email`, `facebook`, `email_formulario`) VALUES
(1, 'Rua Lorem Ipsum, nº123, 1DTO, Almada, Portugal', '(+351) 300 555 666', 'geral@casaepropriedades.pt', 'https://www.facebook.com', 'lasafo5902@cnguopin.com');

-- --------------------------------------------------------

--
-- Estrutura da tabela `empresa`
--

CREATE TABLE `empresa` (
  `id` int(11) NOT NULL,
  `nome` varchar(1000) NOT NULL,
  `texto` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `empresa`
--

INSERT INTO `empresa` (`id`, `nome`, `texto`) VALUES
(1, 'Historial', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad'),
(2, 'Filosofia e Valores ', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad');

-- --------------------------------------------------------

--
-- Estrutura da tabela `informacoes`
--

CREATE TABLE `informacoes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `copy` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `informacoes`
--

INSERT INTO `informacoes` (`id`, `nome`, `copy`) VALUES
(1, 'Politica de Cookies', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique, sed sapiente nam quam ea sint praesentium adipisci pariatur exercitationem ad deleniti aut facilis eaque! Ducimus aperiam debitis nemo nostrum dolor voluptatibus sunt quaerat laboriosam voluptate itaque, quis ut obcaecati aliquid omnis cum enim minus perferendis veniam nihil pariatur? Cum temporibus doloribus, tempora ad ea delectus saepe velit dolores non. Corrupti harum dolore neque quas veritatis, earum officiis sit voluptate quibusdam voluptatum vero accusantium odit, nihil nobis quasi ad ducimus provident ab eveniet sunt cum amet adipisci saepe a. Explicabo repudiandae nesciunt vitae quas est repellendus quos? Numquam corrupti sapiente distinctio explicabo nam, quos quibusdam ab excepturi reiciendis maiores quod qui officia nisi tempore inventore ea quis dicta vero nulla quo reprehenderit? Nostrum, accusamus! Rerum, itaque?'),
(2, 'RALC', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique, sed sapiente nam quam ea sint praesentium adipisci pariatur exercitationem ad deleniti aut facilis eaque! Ducimus aperiam debitis nemo nostrum dolor voluptatibus sunt quaerat laboriosam voluptate itaque, quis ut obcaecati aliquid omnis cum enim minus perferendis veniam nihil pariatur? Cum temporibus doloribus, tempora ad ea delectus saepe velit dolores non. Corrupti harum dolore neque quas veritatis, earum officiis sit voluptate quibusdam voluptatum vero accusantium odit, nihil nobis quasi ad ducimus provident ab eveniet sunt cum amet adipisci saepe a. Explicabo repudiandae nesciunt vitae quas est repellendus quos? Numquam corrupti sapiente distinctio explicabo nam, quos quibusdam ab excepturi reiciendis maiores quod qui officia nisi tempore inventore ea quis dicta vero nulla quo reprehenderit? Nostrum, accusamus! Rerum, itaque?');

-- --------------------------------------------------------

--
-- Estrutura da tabela `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `imagens` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `portfolio`
--

INSERT INTO `portfolio` (`id`, `nome`, `imagens`) VALUES
(1, 'Varandas Lorem - Almada', 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f2f7075626c69632f75706c6f6164732f706f7274666f6c696f2f70726f6a6563746f5f67656e657269636f5f30342f74322f30332e6a7067225d),
(2, 'Vila Ipsum - Sessimbra', 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d),
(3, 'Campo Dolor - Braga', 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d),
(4, 'Estrada Sit - Lisboa ', 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d),
(5, 'Rua Amet - Porto', 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d);

-- --------------------------------------------------------

--
-- Estrutura da tabela `predios`
--

CREATE TABLE `predios` (
  `id` int(11) NOT NULL,
  `nome` varchar(500) NOT NULL,
  `tipo` varchar(200) NOT NULL,
  `id_projeto` int(11) NOT NULL,
  `mostrar_na_home` tinyint(1) NOT NULL DEFAULT 0,
  `imagens` blob NOT NULL,
  `preco` double NOT NULL,
  `area` double NOT NULL,
  `estado` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `predios`
--

INSERT INTO `predios` (`id`, `nome`, `tipo`, `id_projeto`, `mostrar_na_home`, `imagens`, `preco`, `area`, `estado`) VALUES
(1, 'Terraços-Almada', 'T1', 1, 1, 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d, 150000.99, 82.99, 'Em Construção'),
(2, 'Terraços-Almada', 'T3', 1, 1, 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d, 250000, 101, 'Finalizado'),
(3, 'Terraços-Almada', 'T2', 1, 0, 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d, 0, 0, ''),
(4, 'Terraços-Almada', 'T3', 1, 0, 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d, 0, 0, ''),
(5, 'Jardim-Braga', 'T1', 2, 0, 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d, 0, 0, ''),
(6, 'Jardim-Braga', 'T2', 2, 0, 0x5b22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30322e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30332e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30342e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30352e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30362e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30372e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30382e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f30392e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31302e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31312e6a7067222c22687474703a2f2f6c6f63616c686f73742f63617361735f655f70726f7072696564616465732f7075626c69632f696d6167656e732f74322f31322e6a7067225d, 0, 0, '');

-- --------------------------------------------------------

--
-- Estrutura da tabela `projetos`
--

CREATE TABLE `projetos` (
  `id` int(11) NOT NULL,
  `nome` varchar(500) NOT NULL,
  `acabamentos` text NOT NULL,
  `plantas` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `projetos`
--

INSERT INTO `projetos` (`id`, `nome`, `acabamentos`, `plantas`) VALUES
(1, 'Terraços - Almada', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.\nLorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.\nLorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.\nLorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad'),
(2, 'Jardim - Braga', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad beatae assumenda dolore odio magnam. Harum iure autem ea numquam minima magni! Neque nulla soluta perspiciatis eaque illo ea cumque ex quae reprehenderit ipsam? Deserunt nisi optio eveniet fuga qui laudantium maiores aliquam ducimus molestiae! Dolorum repudiandae eaque quisquam optio maiores veniam, sequi asperiores enim quae ex consequatur nam neque. Alias repellendus voluptatibus at excepturi exercitationem amet a repudiandae dolor.', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium labore voluptates, eveniet laudantium optio fugit provident delectus similique laborum sapiente illo tempora ducimus ex minus. Totam obcaecati, ex laudantium eveniet quo labore dolorem impedit tempore laboriosam maiores ratione velit tempora deleniti at saepe adipisci culpa neque maxime minus mollitia doloremque quis. Quae illum saepe atque commodi sapiente tempore dolore culpa! Facilis veritatis quas autem suscipit, nisi esse perferendis itaque eligendi totam adipisci, sint quis impedit harum sit tenetur ut sapiente placeat numquam. Recusandae vel maiores harum reiciendis deleniti excepturi et, quis velit ab illum sit tenetur cupiditate amet quidem quam culpa soluta praesentium odio quasi voluptatem ratione assumenda. Pariatur ut, voluptas, exercitationem accusantium provident, nostrum porro aspernatur nesciunt ullam minus placeat voluptates! Repellendus voluptatum ea laboriosam minus soluta recusandae, aspernatur ad');

-- --------------------------------------------------------

--
-- Estrutura da tabela `_backoffice`
--

CREATE TABLE `_backoffice` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `login` varchar(100) NOT NULL,
  `senha` varchar(1000) NOT NULL,
  `email` varchar(200) NOT NULL,
  `codigo_recuperacao` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `_backoffice`
--

INSERT INTO `_backoffice` (`id`, `nome`, `login`, `senha`, `email`, `codigo_recuperacao`) VALUES
(1, 'Prof. Fabricio', 'admin', '$2y$10$/QnGvNguopQO7hy6sdAxBOi3AA/Hd1M5YLFuMyk6V7QT2rCBUkHpS', 'lasafo5902@cnguopin.com', 939875);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `carousel`
--
ALTER TABLE `carousel`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `contactos`
--
ALTER TABLE `contactos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `informacoes`
--
ALTER TABLE `informacoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `predios`
--
ALTER TABLE `predios`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `projetos`
--
ALTER TABLE `projetos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `_backoffice`
--
ALTER TABLE `_backoffice`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `carousel`
--
ALTER TABLE `carousel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `contactos`
--
ALTER TABLE `contactos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `informacoes`
--
ALTER TABLE `informacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `predios`
--
ALTER TABLE `predios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `projetos`
--
ALTER TABLE `projetos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `_backoffice`
--
ALTER TABLE `_backoffice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-08-2025 a las 00:38:26
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bdcolegio2`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `ci` varchar(10) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `sexo` varchar(10) NOT NULL,
  `curso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`ci`, `nom`, `sexo`, `curso`) VALUES
('111', 'Omar albertano max', 'MASCULINO', 1),
('213412323', 'OMAR MARTINEZ MAX', 'MASCULINO', 1),
('222', 'FLORES ARANCIBIA MARCELA', 'FEMENINO', 1),
('324233', 'OMAR MARTINEZ MAX', 'MASCULINO', 1),
('32432423', 'OMAR MARTINEZ MAX', 'MASCULINO', 1),
('333', 'CARDENAS RODRIGUEZ HUMBERTO', 'MASCULINO', 1),
('444', 'BENAVIDES ZAPATA CARLOS', 'MASCULINO', 1),
('555', 'ALVAREZ GARNICA ZULEMA', 'FEMENINO', 1),
('7380409', 'MILENA MARTINEZ', 'FEMENINO', 1),
('76563', 'omar masmfdsa', 'MASCULINO', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulos`
--

CREATE TABLE `modulos` (
  `idmod` int(11) NOT NULL,
  `modulo` varchar(5) NOT NULL,
  `curso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `modulos`
--

INSERT INTO `modulos` (`idmod`, `modulo`, `curso`) VALUES
(1, 'PRG', 1),
(2, 'BDD', 1),
(3, 'DPW', 1),
(4, 'ADS', 2),
(5, 'RDC', 2),
(6, 'PDM', 2),
(7, 'MGR', 3),
(8, 'EMP', 3),
(9, 'DSO', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas`
--

CREATE TABLE `notas` (
  `id` int(11) NOT NULL,
  `ci` varchar(50) NOT NULL,
  `curso` int(11) NOT NULL,
  `idmod` int(11) NOT NULL,
  `t1` int(11) NOT NULL,
  `t2` int(11) NOT NULL,
  `t3` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notas`
--

INSERT INTO `notas` (`id`, `ci`, `curso`, `idmod`, `t1`, `t2`, `t3`) VALUES
(1, '111', 1, 1, 45, 75, 82),
(2, '222', 1, 1, 83, 99, 45),
(3, '333', 1, 1, 92, 67, 71),
(4, '444', 1, 1, 65, 64, 62),
(5, '555', 1, 1, 70, 80, 99),
(6, '111', 1, 2, 98, 69, 45),
(7, '222', 1, 2, 99, 55, 78),
(8, '333', 1, 2, 99, 65, 63),
(9, '444', 1, 2, 46, 68, 45),
(10, '555', 1, 2, 50, 79, 50),
(11, '111', 1, 3, 93, 60, 89),
(12, '222', 1, 3, 71, 63, 56),
(13, '333', 1, 3, 49, 80, 50),
(14, '444', 1, 3, 76, 93, 92),
(15, '555', 1, 3, 66, 45, 57),
(21, '7380409', 1, 2, 0, 0, 0),
(22, '7380409', 1, 2, 0, 0, 0),
(23, '7380409', 1, 3, 0, 0, 0),
(24, '76563', 1, 1, 0, 0, 0),
(25, '76563', 1, 2, 0, 0, 0),
(26, '76563', 1, 3, 0, 0, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`ci`);

--
-- Indices de la tabla `modulos`
--
ALTER TABLE `modulos`
  ADD PRIMARY KEY (`idmod`);

--
-- Indices de la tabla `notas`
--
ALTER TABLE `notas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `modulos`
--
ALTER TABLE `modulos`
  MODIFY `idmod` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `notas`
--
ALTER TABLE `notas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-08-2025 a las 00:38:21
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
-- Base de datos: `bdvehiculos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `importacion`
--

CREATE TABLE `importacion` (
  `idimp` int(11) NOT NULL,
  `vehiculo_id` int(11) NOT NULL,
  `proveedor_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `costo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(80) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `pais` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id`, `nombre`, `telefono`, `correo`, `direccion`, `pais`) VALUES
(1, 'retre', '435345', 'omar@max.com', 'ewfew', 'Mexico'),
(3, 'ewre', '43543', 'sfdgds', 'dsfds', 'China'),
(4, 'fdsds', '325432', 'dsgds', 'dsfds', 'Japon'),
(6, 'omar', '5654', 'oghfd', '423432', 'Mexico'),
(7, 'AAB', '73532924', 'omar@max672.com', 'Villarroel y Circunvalacion', 'Estados Unidos'),
(8, 'DSAUYDS', '4364363', 'OMAR@MAX', 'WETEWTR', 'China'),
(9, 'ASD', '54654', 'EWQEWQ', '423', 'Estados Unidos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id` int(11) NOT NULL,
  `rol` varchar(30) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id`, `rol`, `descripcion`) VALUES
(1, 'Administrador', 'El usuario tiene acceso total al sistema'),
(2, 'Vendedor', 'El usuario tiene acceso solo a las ventas'),
(3, 'Cajero', 'El usuario tiene acceso a las ventas y al control de caja');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tvehiculo`
--

CREATE TABLE `tvehiculo` (
  `id` int(11) NOT NULL,
  `vim_chasis` varchar(17) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `aniofabricacion` int(11) NOT NULL,
  `color` varchar(30) NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `transmision` varchar(20) NOT NULL,
  `combustible` varchar(20) NOT NULL,
  `kilometraje` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;

--
-- Volcado de datos para la tabla `tvehiculo`
--

INSERT INTO `tvehiculo` (`id`, `vim_chasis`, `marca`, `modelo`, `aniofabricacion`, `color`, `tipo`, `transmision`, `combustible`, `kilometraje`, `precio`, `estado`) VALUES
(2, '1HGCM82633A123456', 'Toyota', 'Corolla', 2018, 'Blanco', 'Sedan', 'Manual', 'Gasolina', 35000, 18000.00, 'Disponible'),
(3, '2FTRX18FFFFFFF', 'Ford', 'F-150', 2019, 'Negro', 'Sedan', 'Automático', 'Diesel', 25000, 32000.00, 'Vendido'),
(4, '3VWFE21C04M000123', 'Volkswagen', 'Golf', 2020, 'Azul', 'Hatchback', 'Automático', 'Gasolina', 15000, 22000.00, 'Disponible'),
(6, 'JHMCM56557C123456', 'Nissan', 'Sentra', 2017, 'Rojo', 'Sedan', 'Manual', 'Gasolina', 40000, 15000.00, 'Disponible'),
(7, 'WBA3A5C50DF123456', 'BMW', 'Serie 3', 2022, 'Plata', 'Sedan', 'Automático', 'Gasolina', 1000, 45000.00, 'Disponible'),
(9, '11111', '42342', 'mfmfg', 2000, 'Blanco', 'Camioneta', 'Automático', 'Diesel', 5, 5.00, 'Disponible'),
(10, 'hola', 'dffsdfs', '32423fsef', 2000, 'Azul', 'Minibus', 'Manual', 'Gasolina', 7, 34543.00, 'Disponible'),
(12, 'RRRRR', 'RRRR', 'RRRR66', 2000, 'Azul', 'Camioneta', 'Manual', 'Gasolina', 4534, 54.00, 'Disponible'),
(14, 'erwe', 'ewrwe', 'ewrwe', 3, 'Negro', 'Taxi', 'Automático', 'Gasolina', 0, 0.00, 'Disponible'),
(15, 'tyty', 'tyty', 'tytry', -1, 'Azul', 'Taxi', 'Manual', 'Gasolina', 0, 0.00, 'Disponible'),
(16, 'gvbcv', 'vbcb', 'vcbvc', 0, 'Amarillo', 'Minibus', 'Automático', 'Gasolina', 0, 0.00, 'Disponible'),
(17, 'bnfghn', 'hgfh', 'fghfg', 0, 'Azul', 'Camioneta', 'Automático', 'Gasolina', 400, 40.00, 'Disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tvlogin`
--

CREATE TABLE `tvlogin` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(50) NOT NULL,
  `NombreCompleto` varchar(50) NOT NULL,
  `idrol` int(11) NOT NULL,
  `estado` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tvlogin`
--

INSERT INTO `tvlogin` (`id`, `usuario`, `clave`, `NombreCompleto`, `idrol`, `estado`) VALUES
(18, 'omar', '1234', 'Ismael Omar Martinez Cuba', 1, 'ACTIVO');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `importacion`
--
ALTER TABLE `importacion`
  ADD PRIMARY KEY (`idimp`),
  ADD KEY `vehiculo_id` (`vehiculo_id`),
  ADD KEY `proveedor_id` (`proveedor_id`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tvehiculo`
--
ALTER TABLE `tvehiculo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tvlogin`
--
ALTER TABLE `tvlogin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idrol` (`idrol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `importacion`
--
ALTER TABLE `importacion`
  MODIFY `idimp` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tvehiculo`
--
ALTER TABLE `tvehiculo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `tvlogin`
--
ALTER TABLE `tvlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `importacion`
--
ALTER TABLE `importacion`
  ADD CONSTRAINT `importacion_ibfk_1` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedor` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `importacion_ibfk_2` FOREIGN KEY (`vehiculo_id`) REFERENCES `tvehiculo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tvlogin`
--
ALTER TABLE `tvlogin`
  ADD CONSTRAINT `tvlogin_ibfk_1` FOREIGN KEY (`idrol`) REFERENCES `rol` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

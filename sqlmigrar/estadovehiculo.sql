-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-09-2025 a las 00:48:13
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sauanapo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estadovehiculo`
--

CREATE TABLE `estadovehiculo` (
  `IdEstadoVehiculo` int(11) NOT NULL,
  `Estado` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estadovehiculo`
--

INSERT INTO `estadovehiculo` (`IdEstadoVehiculo`, `Estado`) VALUES
(1, 'Disponible'),
(2, 'No Disponible'),
(3, 'Mantenimiento'),
(4, 'Poco Uso'),
(5, 'Chatarra'),
(6, 'Falla en misión');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `estadovehiculo`
--
ALTER TABLE `estadovehiculo`
  ADD PRIMARY KEY (`IdEstadoVehiculo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

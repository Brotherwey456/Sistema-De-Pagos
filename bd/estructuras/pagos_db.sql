-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-06-2026 a las 22:49:15
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `prueba-2`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia`
--

CREATE TABLE `asistencia` (
  `id` int(11) NOT NULL,
  `usuario_asistencia_id` int(11) DEFAULT NULL,
  `fecha` date NOT NULL,
  `hora_entrada` time DEFAULT NULL,
  `hora_salida` time DEFAULT NULL,
  `hora_entrada_almuerzo` time DEFAULT NULL,
  `hora_salida_almuerzo` time DEFAULT NULL,
  `estado` enum('presente','ausente','permiso','tarde','vacaciones') DEFAULT 'presente',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencia`
--

INSERT INTO `asistencia` (`id`, `usuario_asistencia_id`, `fecha`, `hora_entrada`, `hora_salida`, `hora_entrada_almuerzo`, `hora_salida_almuerzo`, `estado`, `observaciones`) VALUES
(1, 1, '2026-05-01', '08:04:00', '17:05:00', NULL, NULL, 'presente', NULL),
(2, 1, '2026-05-04', '08:12:00', '17:27:00', NULL, NULL, 'presente', NULL),
(3, 1, '2026-05-05', '08:22:00', '17:10:00', NULL, NULL, 'presente', NULL),
(4, 1, '2026-05-06', '08:09:00', '17:06:00', NULL, NULL, 'presente', NULL),
(5, 1, '2026-05-07', '08:16:00', '17:07:00', NULL, NULL, 'presente', NULL),
(6, 1, '2026-05-08', '08:02:00', '17:09:00', NULL, NULL, 'presente', NULL),
(7, 1, '2026-05-11', '08:16:00', '17:10:00', NULL, NULL, 'presente', NULL),
(8, 1, '2026-05-12', NULL, NULL, NULL, NULL, 'permiso', 'Permiso solicitado'),
(9, 1, '2026-05-13', '08:28:00', '17:20:00', NULL, NULL, 'presente', NULL),
(10, 1, '2026-05-14', '08:59:00', '17:00:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(11, 1, '2026-05-15', '08:15:00', '17:19:00', NULL, NULL, 'presente', NULL),
(12, 1, '2026-05-18', '08:08:00', '17:15:00', NULL, NULL, 'presente', NULL),
(13, 1, '2026-05-19', '08:15:00', '17:29:00', NULL, NULL, 'presente', NULL),
(14, 1, '2026-05-20', '08:19:00', '17:19:00', NULL, NULL, 'presente', NULL),
(15, 1, '2026-05-21', '08:21:00', '17:23:00', NULL, NULL, 'presente', NULL),
(16, 1, '2026-05-22', '08:01:00', '17:05:00', NULL, NULL, 'presente', NULL),
(17, 1, '2026-05-25', '08:18:00', '17:05:00', NULL, NULL, 'presente', NULL),
(18, 1, '2026-05-26', NULL, NULL, NULL, NULL, 'permiso', 'Permiso solicitado'),
(19, 1, '2026-05-27', '08:51:00', '17:25:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(20, 1, '2026-05-28', '08:12:00', '17:30:00', NULL, NULL, 'presente', NULL),
(21, 1, '2026-05-29', '08:07:00', '17:05:00', NULL, NULL, 'presente', NULL),
(22, 2, '2026-05-01', '08:47:00', '17:02:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(23, 2, '2026-05-04', '08:02:00', '17:23:00', NULL, NULL, 'presente', NULL),
(24, 2, '2026-05-05', '08:08:00', '17:19:00', NULL, NULL, 'presente', NULL),
(25, 2, '2026-05-06', '08:09:00', '17:06:00', NULL, NULL, 'presente', NULL),
(26, 2, '2026-05-07', '08:00:00', '17:03:00', NULL, NULL, 'presente', NULL),
(27, 2, '2026-05-08', '08:11:00', '17:00:00', NULL, NULL, 'presente', NULL),
(28, 2, '2026-05-11', '08:10:00', '17:03:00', NULL, NULL, 'presente', NULL),
(29, 2, '2026-05-12', '08:24:00', '17:01:00', NULL, NULL, 'presente', NULL),
(30, 2, '2026-05-13', NULL, NULL, NULL, NULL, 'ausente', 'Ausente sin justificaci?n'),
(31, 2, '2026-05-14', '08:14:00', '17:00:00', NULL, NULL, 'presente', NULL),
(32, 2, '2026-05-15', '08:00:00', '17:13:00', NULL, NULL, 'presente', NULL),
(33, 2, '2026-05-18', '08:45:00', '17:27:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(34, 2, '2026-05-19', '08:16:00', '17:03:00', NULL, NULL, 'presente', NULL),
(35, 2, '2026-05-20', NULL, NULL, NULL, NULL, 'ausente', 'Ausente sin justificaci?n'),
(36, 2, '2026-05-21', '08:27:00', '17:18:00', NULL, NULL, 'presente', NULL),
(37, 2, '2026-05-22', '08:03:00', '17:08:00', NULL, NULL, 'presente', NULL),
(38, 2, '2026-05-25', NULL, NULL, NULL, NULL, 'ausente', 'Ausente sin justificaci?n'),
(39, 2, '2026-05-26', '08:04:00', '17:03:00', NULL, NULL, 'presente', NULL),
(40, 2, '2026-05-27', '08:56:00', '17:28:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(41, 2, '2026-05-28', '08:16:00', '17:20:00', NULL, NULL, 'presente', NULL),
(42, 2, '2026-05-29', '08:15:00', '17:07:00', NULL, NULL, 'presente', NULL),
(43, 3, '2026-05-01', '08:18:00', '17:23:00', NULL, NULL, 'presente', NULL),
(44, 3, '2026-05-04', '08:12:00', '17:27:00', NULL, NULL, 'presente', NULL),
(45, 3, '2026-05-05', '08:28:00', '17:01:00', NULL, NULL, 'presente', NULL),
(46, 3, '2026-05-06', '08:01:00', '17:17:00', NULL, NULL, 'presente', NULL),
(47, 3, '2026-05-07', '08:20:00', '17:01:00', NULL, NULL, 'presente', NULL),
(48, 3, '2026-05-08', '08:22:00', '17:11:00', NULL, NULL, 'presente', NULL),
(49, 3, '2026-05-11', '08:27:00', '17:18:00', NULL, NULL, 'presente', NULL),
(50, 3, '2026-05-12', '08:06:00', '17:13:00', NULL, NULL, 'presente', NULL),
(51, 3, '2026-05-13', '08:15:00', '17:21:00', NULL, NULL, 'presente', NULL),
(52, 3, '2026-05-14', '08:08:00', '17:14:00', NULL, NULL, 'presente', NULL),
(53, 3, '2026-05-15', NULL, NULL, NULL, NULL, 'permiso', 'Permiso solicitado'),
(54, 3, '2026-05-18', '08:21:00', '17:01:00', NULL, NULL, 'presente', NULL),
(55, 3, '2026-05-19', '08:47:00', '17:05:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(56, 3, '2026-05-20', '08:30:00', '17:03:00', NULL, NULL, 'presente', NULL),
(57, 3, '2026-05-21', '08:08:00', '17:29:00', NULL, NULL, 'presente', NULL),
(58, 3, '2026-05-22', NULL, NULL, NULL, NULL, 'permiso', 'Permiso solicitado'),
(59, 3, '2026-05-25', '08:30:00', '17:28:00', NULL, NULL, 'presente', NULL),
(60, 3, '2026-05-26', NULL, NULL, NULL, NULL, 'permiso', 'Permiso solicitado'),
(61, 3, '2026-05-27', '08:06:00', '17:07:00', NULL, NULL, 'presente', NULL),
(62, 3, '2026-05-28', '08:49:00', '17:08:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(63, 3, '2026-05-29', '08:54:00', '17:00:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(64, 4, '2026-05-01', '08:02:00', '17:30:00', NULL, NULL, 'presente', NULL),
(65, 4, '2026-05-04', NULL, NULL, NULL, NULL, 'vacaciones', 'Vacaciones'),
(66, 4, '2026-05-05', '08:10:00', '17:17:00', NULL, NULL, 'presente', NULL),
(67, 4, '2026-05-06', '08:23:00', '17:10:00', NULL, NULL, 'presente', NULL),
(68, 4, '2026-05-07', '08:12:00', '17:09:00', NULL, NULL, 'presente', NULL),
(69, 4, '2026-05-08', '08:25:00', '17:01:00', NULL, NULL, 'presente', NULL),
(70, 4, '2026-05-11', '08:46:00', '17:00:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(71, 4, '2026-05-12', '08:24:00', '17:27:00', NULL, NULL, 'presente', NULL),
(72, 4, '2026-05-13', '08:27:00', '17:10:00', NULL, NULL, 'presente', NULL),
(73, 4, '2026-05-14', '08:29:00', '17:30:00', NULL, NULL, 'presente', NULL),
(74, 4, '2026-05-15', '08:26:00', '17:19:00', NULL, NULL, 'presente', NULL),
(75, 4, '2026-05-18', '08:09:00', '17:03:00', NULL, NULL, 'presente', NULL),
(76, 4, '2026-05-19', '08:09:00', '17:21:00', NULL, NULL, 'presente', NULL),
(77, 4, '2026-05-20', '08:07:00', '17:30:00', NULL, NULL, 'presente', NULL),
(78, 4, '2026-05-21', '08:22:00', '17:19:00', NULL, NULL, 'presente', NULL),
(79, 4, '2026-05-22', '08:13:00', '17:22:00', NULL, NULL, 'presente', NULL),
(80, 4, '2026-05-25', '08:24:00', '17:08:00', NULL, NULL, 'presente', NULL),
(81, 4, '2026-05-26', '08:12:00', '17:13:00', NULL, NULL, 'presente', NULL),
(82, 4, '2026-05-27', NULL, NULL, NULL, NULL, 'vacaciones', 'Vacaciones'),
(83, 4, '2026-05-28', '08:06:00', '17:03:00', NULL, NULL, 'presente', NULL),
(84, 4, '2026-05-29', '08:00:00', '17:21:00', NULL, NULL, 'presente', NULL),
(85, 5, '2026-05-01', '08:05:00', '17:25:00', NULL, NULL, 'presente', NULL),
(86, 5, '2026-05-04', '08:21:00', '17:16:00', NULL, NULL, 'presente', NULL),
(87, 5, '2026-05-05', '08:04:00', '17:20:00', NULL, NULL, 'presente', NULL),
(88, 5, '2026-05-06', '08:15:00', '17:12:00', NULL, NULL, 'presente', NULL),
(89, 5, '2026-05-07', '08:11:00', '17:10:00', NULL, NULL, 'presente', NULL),
(90, 5, '2026-05-08', '08:27:00', '17:12:00', NULL, NULL, 'presente', NULL),
(91, 5, '2026-05-11', '08:24:00', '17:00:00', NULL, NULL, 'presente', NULL),
(92, 5, '2026-05-12', '08:25:00', '17:16:00', NULL, NULL, 'presente', NULL),
(93, 5, '2026-05-13', '08:13:00', '17:01:00', NULL, NULL, 'presente', NULL),
(94, 5, '2026-05-14', '08:06:00', '17:08:00', NULL, NULL, 'presente', NULL),
(95, 5, '2026-05-15', '08:01:00', '17:12:00', NULL, NULL, 'presente', NULL),
(96, 5, '2026-05-18', '08:06:00', '17:08:00', NULL, NULL, 'presente', NULL),
(97, 5, '2026-05-19', NULL, NULL, NULL, NULL, 'ausente', 'Ausente sin justificaci?n'),
(98, 5, '2026-05-20', '08:03:00', '17:08:00', NULL, NULL, 'presente', NULL),
(99, 5, '2026-05-21', '08:18:00', '17:17:00', NULL, NULL, 'presente', NULL),
(100, 5, '2026-05-22', '08:10:00', '17:30:00', NULL, NULL, 'presente', NULL),
(101, 5, '2026-05-25', '08:27:00', '17:13:00', NULL, NULL, 'presente', NULL),
(102, 5, '2026-05-26', NULL, NULL, NULL, NULL, 'ausente', 'Ausente sin justificaci?n'),
(103, 5, '2026-05-27', NULL, NULL, NULL, NULL, 'ausente', 'Ausente sin justificaci?n'),
(104, 5, '2026-05-28', '08:10:00', '17:13:00', NULL, NULL, 'presente', NULL),
(105, 5, '2026-05-29', '08:14:00', '17:17:00', NULL, NULL, 'presente', NULL),
(106, 6, '2026-05-01', '08:26:00', '17:18:00', NULL, NULL, 'presente', NULL),
(107, 6, '2026-05-04', '08:11:00', '17:25:00', NULL, NULL, 'presente', NULL),
(108, 6, '2026-05-05', '08:17:00', '17:04:00', NULL, NULL, 'presente', NULL),
(109, 6, '2026-05-06', '08:30:00', '17:06:00', NULL, NULL, 'presente', NULL),
(110, 6, '2026-05-07', '08:22:00', '17:11:00', NULL, NULL, 'presente', NULL),
(111, 6, '2026-05-08', NULL, NULL, NULL, NULL, 'ausente', 'Ausente sin justificaci?n'),
(112, 6, '2026-05-11', '08:00:00', '17:28:00', NULL, NULL, 'presente', NULL),
(113, 6, '2026-05-12', '08:03:00', '17:03:00', NULL, NULL, 'presente', NULL),
(114, 6, '2026-05-13', '08:29:00', '17:14:00', NULL, NULL, 'presente', NULL),
(115, 6, '2026-05-14', '08:51:00', '17:19:00', NULL, NULL, 'tarde', 'Lleg? tarde'),
(116, 6, '2026-05-15', '08:01:00', '17:17:00', NULL, NULL, 'presente', NULL),
(117, 6, '2026-05-18', '08:11:00', '17:22:00', NULL, NULL, 'presente', NULL),
(118, 6, '2026-05-19', '08:05:00', '17:13:00', NULL, NULL, 'presente', NULL),
(119, 6, '2026-05-20', NULL, NULL, NULL, NULL, 'permiso', 'Permiso solicitado'),
(120, 6, '2026-05-21', '08:23:00', '17:23:00', NULL, NULL, 'presente', NULL),
(121, 6, '2026-05-22', '08:03:00', '17:08:00', NULL, NULL, 'presente', NULL),
(122, 6, '2026-05-25', NULL, NULL, NULL, NULL, 'permiso', 'Permiso solicitado'),
(123, 6, '2026-05-26', '08:07:00', '17:06:00', NULL, NULL, 'presente', NULL),
(124, 6, '2026-05-27', '08:30:00', '17:12:00', NULL, NULL, 'presente', NULL),
(125, 6, '2026-05-28', '08:16:00', '17:17:00', NULL, NULL, 'presente', NULL),
(126, 6, '2026-05-29', '08:05:00', '17:07:00', NULL, NULL, 'presente', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargos`
--

CREATE TABLE `cargos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `salario_base` decimal(10,2) DEFAULT NULL,
  `departamento_id` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cargos`
--

INSERT INTO `cargos` (`id`, `nombre`, `descripcion`, `salario_base`, `departamento_id`, `activo`) VALUES
(1, 'Desarrollador Senior', NULL, 85000.00, 1, 1),
(2, 'Coordinadora RH', NULL, 75000.00, 2, 1),
(3, 'Ejecutivo Ventas', NULL, 65000.00, 3, 1),
(4, 'Contadora', NULL, 70000.00, 4, 1),
(5, 'Soporte Técnico', NULL, 55000.00, 1, 1),
(6, 'Asistente RH', NULL, 60000.00, 2, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conceptos_pagos`
--

CREATE TABLE `conceptos_pagos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` enum('asignacion','deduccion') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `formula` varchar(50) DEFAULT 'fijo',
  `porcentaje` decimal(5,2) DEFAULT NULL,
  `monto_fijo` decimal(10,2) DEFAULT NULL,
  `aplica_a_todos` tinyint(1) DEFAULT 1,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `conceptos_pagos`
--

INSERT INTO `conceptos_pagos` (`id`, `nombre`, `tipo`, `descripcion`, `formula`, `porcentaje`, `monto_fijo`, `aplica_a_todos`, `activo`) VALUES
(1, 'Sueldo Base', 'asignacion', 'Salario mensual base', 'porcentaje', 100.00, NULL, 1, 1),
(2, 'Horas Extras', 'asignacion', 'Pago de horas extras trabajadas', 'fijo', NULL, 5000.00, 1, 1),
(3, 'Bono de Desempe?o', 'asignacion', 'Bono por rendimiento', 'fijo', NULL, 3000.00, 1, 1),
(4, 'Comisi?n Ventas', 'asignacion', 'Comisi?n sobre ventas realizadas', 'fijo', NULL, 4000.00, 0, 1),
(5, 'AFP', 'deduccion', 'Administradora de Fondos de Pensiones', 'porcentaje', 2.87, NULL, 1, 1),
(6, 'SFS', 'deduccion', 'Seguro Familiar de Salud', 'porcentaje', 3.04, NULL, 1, 1),
(7, 'ISR', 'deduccion', 'Impuesto Sobre la Renta', 'porcentaje', 15.00, NULL, 1, 1),
(8, 'Pr?stamo', 'deduccion', 'Descuento por pr?stamo de empleado', 'fijo', NULL, 2000.00, 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_bancarias`
--

CREATE TABLE `cuentas_bancarias` (
  `id` int(11) NOT NULL,
  `empleado_id` int(11) NOT NULL,
  `nombre_titular` varchar(150) DEFAULT NULL,
  `codigo_banco` varchar(10) DEFAULT NULL,
  `telefono_pago` varchar(20) DEFAULT NULL,
  `cedula_titular` varchar(20) DEFAULT NULL,
  `banco` varchar(50) DEFAULT NULL,
  `tipo_cuenta` enum('ahorros','corriente') DEFAULT 'ahorros',
  `numero_cuenta` varchar(30) DEFAULT NULL,
  `principal` tinyint(1) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `cuentas_bancarias`
--

INSERT INTO `cuentas_bancarias` (`id`, `empleado_id`, `nombre_titular`, `codigo_banco`, `telefono_pago`, `cedula_titular`, `banco`, `tipo_cuenta`, `numero_cuenta`, `principal`, `activo`, `creado_en`) VALUES
(1, 1, 'Juan Perez', '0102', '0412-1000001', 'V-30.916.797', 'Banco de Venezuela', 'corriente', '0102-0123-45-678901', 1, 1, '2026-06-15 18:50:57'),
(2, 2, 'Maria Garcia', '0105', '0414-1000002', 'V-30.916.798', 'Mercantil', 'ahorros', '0105-0456-78-901234', 1, 1, '2026-06-15 18:50:57'),
(3, 3, 'Carlos Rodriguez', '0172', '0426-1000003', 'V-30.916.799', 'Bancamiga', 'corriente', '0172-0789-01-234567', 1, 1, '2026-06-15 18:50:57'),
(4, 4, 'Ana Martinez', '0102', '0412-1000004', 'V-30.916.800', 'Banco de Venezuela', 'ahorros', '0102-0321-65-498701', 1, 1, '2026-06-15 18:50:57'),
(5, 5, 'Luis Hernandez', '0108', '0416-1000005', 'V-30.916.801', 'Provincial', 'ahorros', '0108-0654-32-178901', 1, 1, '2026-06-15 18:50:57'),
(6, 6, 'Laura Diaz', '0114', '0424-1000006', 'V-30.916.802', 'Bancaribe', 'corriente', '0114-0987-65-432109', 1, 1, '2026-06-15 18:50:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos`
--

CREATE TABLE `departamentos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `departamentos`
--

INSERT INTO `departamentos` (`id`, `nombre`, `descripcion`, `activo`) VALUES
(1, 'TI', 'Tecnolog?as de la Informaci?n', 1),
(2, 'RH', 'Recursos Humanos', 1),
(3, 'Ventas', 'Departamento de Ventas', 1),
(4, 'Contabilidad', 'Departamento de Contabilidad', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_pagos`
--

CREATE TABLE `detalles_pagos` (
  `id` int(11) NOT NULL,
  `pago_id` int(11) NOT NULL,
  `empleado_id` int(11) NOT NULL,
  `concepto_id` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `monto_final` decimal(10,2) DEFAULT NULL,
  `formula_aplicada` varchar(50) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalles_pagos`
--

INSERT INTO `detalles_pagos` (`id`, `pago_id`, `empleado_id`, `concepto_id`, `monto`, `monto_final`, `formula_aplicada`, `observaciones`) VALUES
(1, 1, 1, 1, 85000.00, 85000.00, '= salario_base', NULL),
(2, 1, 1, 2, 5000.00, 5000.00, 'monto_fijo', NULL),
(3, 1, 1, 3, 3000.00, 3000.00, 'monto_fijo', NULL),
(4, 1, 1, 5, 2439.50, 2439.50, '= salario_base * 0.0287', NULL),
(5, 1, 1, 6, 2584.00, 2584.00, '= salario_base * 0.0304', NULL),
(6, 1, 1, 7, 11996.48, 11996.48, '= (salario_base - AFP - SFS) * 0.15', NULL),
(7, 1, 2, 1, 75000.00, 75000.00, '= salario_base', NULL),
(8, 1, 2, 2, 5000.00, 5000.00, 'monto_fijo', NULL),
(9, 1, 2, 3, 3000.00, 3000.00, 'monto_fijo', NULL),
(10, 1, 2, 5, 2152.50, 2152.50, '= salario_base * 0.0287', NULL),
(11, 1, 2, 6, 2280.00, 2280.00, '= salario_base * 0.0304', NULL),
(12, 1, 2, 7, 10585.13, 10585.13, '= (salario_base - AFP - SFS) * 0.15', NULL),
(13, 1, 3, 1, 65000.00, 65000.00, '= salario_base', NULL),
(14, 1, 3, 2, 5000.00, 5000.00, 'monto_fijo', NULL),
(15, 1, 3, 3, 3000.00, 3000.00, 'monto_fijo', NULL),
(16, 1, 3, 5, 1865.50, 1865.50, '= salario_base * 0.0287', NULL),
(17, 1, 3, 6, 1976.00, 1976.00, '= salario_base * 0.0304', NULL),
(18, 1, 3, 7, 9173.78, 9173.78, '= (salario_base - AFP - SFS) * 0.15', NULL),
(19, 1, 4, 1, 70000.00, 70000.00, '= salario_base', NULL),
(20, 1, 4, 2, 5000.00, 5000.00, 'monto_fijo', NULL),
(21, 1, 4, 3, 3000.00, 3000.00, 'monto_fijo', NULL),
(22, 1, 4, 5, 2009.00, 2009.00, '= salario_base * 0.0287', NULL),
(23, 1, 4, 6, 2128.00, 2128.00, '= salario_base * 0.0304', NULL),
(24, 1, 4, 7, 9879.45, 9879.45, '= (salario_base - AFP - SFS) * 0.15', NULL),
(25, 1, 5, 1, 55000.00, 55000.00, '= salario_base', NULL),
(26, 1, 5, 2, 5000.00, 5000.00, 'monto_fijo', NULL),
(27, 1, 5, 3, 3000.00, 3000.00, 'monto_fijo', NULL),
(28, 1, 5, 5, 1578.50, 1578.50, '= salario_base * 0.0287', NULL),
(29, 1, 5, 6, 1672.00, 1672.00, '= salario_base * 0.0304', NULL),
(30, 1, 5, 7, 7762.43, 7762.43, '= (salario_base - AFP - SFS) * 0.15', NULL),
(31, 1, 6, 1, 60000.00, 60000.00, '= salario_base', NULL),
(32, 1, 6, 2, 5000.00, 5000.00, 'monto_fijo', NULL),
(33, 1, 6, 3, 3000.00, 3000.00, 'monto_fijo', NULL),
(34, 1, 6, 5, 1722.00, 1722.00, '= salario_base * 0.0287', NULL),
(35, 1, 6, 6, 1824.00, 1824.00, '= salario_base * 0.0304', NULL),
(36, 1, 6, 7, 8468.10, 8468.10, '= (salario_base - AFP - SFS) * 0.15', NULL),
(37, 1, 3, 4, 4000.00, 4000.00, 'monto_fijo', 'Comisi?n ventas mayo 2026'),
(38, 1, 4, 8, 2000.00, 2000.00, 'monto_fijo', 'Descuento pr?stamo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones`
--

CREATE TABLE `direcciones` (
  `id` int(11) NOT NULL,
  `empleado_id` int(11) NOT NULL,
  `estado` varchar(100) DEFAULT NULL,
  `municipio` varchar(100) DEFAULT NULL,
  `parroquia` varchar(100) DEFAULT NULL,
  `sector` varchar(100) DEFAULT NULL,
  `calle` varchar(100) DEFAULT NULL,
  `avenida` varchar(100) DEFAULT NULL,
  `vivienda` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `fecha_contratacion` date NOT NULL,
  `cargo_id` int(11) DEFAULT NULL,
  `fecha_nac` date DEFAULT NULL,
  `departamento_id` int(11) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `eliminado_en` timestamp NULL DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `nombre`, `apellido`, `cedula`, `email`, `telefono`, `fecha_contratacion`, `cargo_id`, `fecha_nac`, `departamento_id`, `estado`, `eliminado_en`, `creado_en`) VALUES
(1, 'Juan', 'P?rez', '001-0000001-1', 'juan.perez@email.com', '809-555-0101', '2023-01-15', 1, NULL, 1, 'activo', NULL, '2026-06-15 17:25:34'),
(2, 'Mar?a', 'Garc?a', '001-0000002-2', 'maria.garcia@email.com', '809-555-0102', '2023-02-01', 2, NULL, 2, 'activo', NULL, '2026-06-15 17:25:34'),
(3, 'Carlos', 'Rodr?guez', '001-0000003-3', 'carlos.rodriguez@email.com', '809-555-0103', '2023-03-10', 3, NULL, 3, 'activo', NULL, '2026-06-15 17:25:34'),
(4, 'Ana', 'Mart?nez', '001-0000004-4', 'ana.martinez@email.com', '809-555-0104', '2023-04-05', 4, NULL, 4, 'activo', NULL, '2026-06-15 17:25:34'),
(5, 'Luis', 'Hern?ndez', '001-0000005-5', 'luis.hernandez@email.com', '809-555-0105', '2023-05-20', 5, NULL, 1, 'activo', NULL, '2026-06-15 17:25:34'),
(6, 'Laura', 'D?az', '001-0000006-6', 'laura.diaz@email.com', '809-555-0106', '2023-06-15', 6, NULL, 2, 'activo', NULL, '2026-06-15 17:25:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `periodo_inicio` date NOT NULL,
  `periodo_fin` date NOT NULL,
  `fecha_pago` date DEFAULT NULL,
  `fecha_generacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_asignaciones` decimal(12,2) DEFAULT 0.00,
  `total_deducciones` decimal(12,2) DEFAULT 0.00,
  `monto_final` decimal(12,2) DEFAULT 0.00,
  `monto_total` decimal(12,2) DEFAULT 0.00,
  `estado` enum('borrador','calculada','pagada','cancelada') DEFAULT 'borrador',
  `observaciones` text DEFAULT NULL,
  `procesado_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `periodo_inicio`, `periodo_fin`, `fecha_pago`, `fecha_generacion`, `total_asignaciones`, `total_deducciones`, `monto_final`, `monto_total`, `estado`, `observaciones`, `procesado_por`) VALUES
(1, '2026-05-01', '2026-05-31', NULL, '2026-06-15 17:21:47', 462000.00, 84096.37, 377903.63, 377903.63, 'calculada', 'N?mina mayo 2026', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `empleado_id` int(11) DEFAULT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave_hash` varchar(255) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rol` enum('admin','gerente','empleado') DEFAULT 'empleado',
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `ultimo_acceso` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `empleado_id`, `usuario`, `clave_hash`, `nombre_completo`, `email`, `rol`, `estado`, `creado_en`, `ultimo_acceso`) VALUES
(1, NULL, 'admin', 'Thony19*', 'Admin Principal', 'admin@nomina.com', 'admin', 'activo', '2026-06-15 17:21:47', '2026-06-15 18:08:38'),
(2, NULL, 'manager', 'Manager123!', 'Gerente General', 'manager@nomina.com', 'gerente', 'activo', '2026-06-15 17:21:47', '2026-06-15 17:22:18'),
(3, NULL, 'analyst1', 'Analyst123!', 'Analista 1', 'analyst1@nomina.com', 'empleado', 'activo', '2026-06-15 17:21:47', '2026-06-15 17:22:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_asistencia`
--

CREATE TABLE `usuarios_asistencia` (
  `id` int(11) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `empleado_id` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios_asistencia`
--

INSERT INTO `usuarios_asistencia` (`id`, `usuario`, `contrasena`, `empleado_id`, `activo`, `creado_en`) VALUES
(1, '001-0000001-1', '$2y$10$r6b3S1hT.iI0GBL1ku/O6uwdGTJbU8.SimMTOvX451.ERcRNDZ4em', 1, 1, '2026-06-18 04:45:13'),
(2, '001-0000002-2', '$2y$10$r6b3S1hT.iI0GBL1ku/O6uwdGTJbU8.SimMTOvX451.ERcRNDZ4em', 2, 1, '2026-06-18 04:45:13'),
(3, '001-0000003-3', '$2y$10$r6b3S1hT.iI0GBL1ku/O6uwdGTJbU8.SimMTOvX451.ERcRNDZ4em', 3, 1, '2026-06-18 04:45:13'),
(4, '001-0000004-4', '$2y$10$r6b3S1hT.iI0GBL1ku/O6uwdGTJbU8.SimMTOvX451.ERcRNDZ4em', 4, 1, '2026-06-18 04:45:13'),
(5, '001-0000005-5', '$2y$10$r6b3S1hT.iI0GBL1ku/O6uwdGTJbU8.SimMTOvX451.ERcRNDZ4em', 5, 1, '2026-06-18 04:45:13'),
(6, '001-0000006-6', '$2y$10$r6b3S1hT.iI0GBL1ku/O6uwdGTJbU8.SimMTOvX451.ERcRNDZ4em', 6, 1, '2026-06-18 04:45:13');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asistencia`
--
ALTER TABLE `asistencia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_asistencia_id` (`usuario_asistencia_id`);

--
-- Indices de la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departamento_id` (`departamento_id`);

--
-- Indices de la tabla `conceptos_pagos`
--
ALTER TABLE `conceptos_pagos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cuentas_bancarias`
--
ALTER TABLE `cuentas_bancarias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_empleado` (`empleado_id`);

--
-- Indices de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalles_pagos`
--
ALTER TABLE `detalles_pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nomina_id` (`pago_id`),
  ADD KEY `empleado_id` (`empleado_id`),
  ADD KEY `concepto_id` (`concepto_id`);

--
-- Indices de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `empleado_id` (`empleado_id`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD KEY `idx_departamento_id` (`departamento_id`),
  ADD KEY `cargo_id` (`cargo_id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_procesado_por` (`procesado_por`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `empleado_id` (`empleado_id`);

--
-- Indices de la tabla `usuarios_asistencia`
--
ALTER TABLE `usuarios_asistencia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `empleado_id` (`empleado_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencia`
--
ALTER TABLE `asistencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT de la tabla `cargos`
--
ALTER TABLE `cargos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `conceptos_pagos`
--
ALTER TABLE `conceptos_pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `cuentas_bancarias`
--
ALTER TABLE `cuentas_bancarias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `detalles_pagos`
--
ALTER TABLE `detalles_pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios_asistencia`
--
ALTER TABLE `usuarios_asistencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencia`
--
ALTER TABLE `asistencia`
  ADD CONSTRAINT `fk_asistencia_usuario_asistencia` FOREIGN KEY (`usuario_asistencia_id`) REFERENCES `usuarios_asistencia` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD CONSTRAINT `fk_cargo_departamento` FOREIGN KEY (`departamento_id`) REFERENCES `departamentos` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `cuentas_bancarias`
--
ALTER TABLE `cuentas_bancarias`
  ADD CONSTRAINT `fk_cuenta_empleado` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalles_pagos`
--
ALTER TABLE `detalles_pagos`
  ADD CONSTRAINT `detalles_pagos_ibfk_1` FOREIGN KEY (`pago_id`) REFERENCES `pagos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalles_pagos_ibfk_2` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalles_pagos_ibfk_3` FOREIGN KEY (`concepto_id`) REFERENCES `conceptos_pagos` (`id`);

--
-- Filtros para la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD CONSTRAINT `fk_direccion_empleado` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `fk_empleado_cargo` FOREIGN KEY (`cargo_id`) REFERENCES `cargos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_empleados_departamento` FOREIGN KEY (`departamento_id`) REFERENCES `departamentos` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `fk_nominas_procesado_por` FOREIGN KEY (`procesado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_empleado` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `usuarios_asistencia`
--
ALTER TABLE `usuarios_asistencia`
  ADD CONSTRAINT `fk_uasistencia_empleado` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

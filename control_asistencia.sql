-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 31-03-2025 a las 14:27:57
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
-- Base de datos: `control_asistencia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `id` int(11) NOT NULL,
  `empleado_id` int(11) NOT NULL,
  `hora` time NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `motivante` varchar(255) NOT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`id`, `empleado_id`, `hora`, `fecha`, `tipo`, `motivante`, `estado`) VALUES
(2019, 57, '07:02:29', '2025-03-13', 'Entrada', '', 0),
(2020, 57, '12:02:40', '2025-03-13', 'Salida', '', 1),
(2021, 57, '13:03:43', '2025-03-13', 'Entrada.H.T', '', 0),
(2022, 57, '16:03:56', '2025-03-13', 'Salida.H.T', '', 1),
(2027, 58, '07:38:40', '2025-03-12', 'E.tardia', '', 2),
(2028, 58, '10:38:50', '2025-03-12', 'Salida.Temprana.M', '', 3),
(2029, 58, '13:39:00', '2025-03-12', 'E.tardia.T', '', 2),
(2032, 58, '14:44:15', '2025-03-12', 'Salida.Temprana.T', '', 3),
(2033, 57, '07:52:49', '2025-03-01', 'Entrada', '', 0),
(2034, 57, '07:55:37', '2025-03-01', 'Retiro', 'EL EMPLEADO PEDRO MANUEL SE RETIRO DEBIDO A MALESTAR GENERAL PRESENTADO DURANTE SU JORNADA', 4),
(2035, 58, '07:57:47', '2025-03-02', 'E.tardia', '', 2),
(2036, 58, '07:58:20', '2025-03-02', 'Retiro', 'RETIRO POR MALESTAR GENERAL DURANTE SU JORNADA LABORAL', 4),
(2037, 58, '07:58:35', '2025-03-03', 'E.tardia', '', 2),
(2038, 58, '12:58:55', '2025-03-03', 'Salida', '', 3),
(2039, 60, '00:00:00', '2025-03-01', 'Inasistencia.M', 'No marcó entrada en la mañana - Administrativo', 5),
(2040, 62, '00:00:00', '2025-03-01', 'Inasistencia.M', 'No marcó entrada en la mañana - Administrativo', 5),
(2041, 63, '00:00:00', '2025-03-01', 'Inasistencia.M', 'No marcó entrada en la mañana - Administrativo', 5),
(2042, 64, '00:00:00', '2025-03-01', 'Inasistencia.M', 'No marcó entrada en la mañana - Administrativo', 5),
(2043, 65, '00:00:00', '2025-03-01', 'Inasistencia.M', 'No marcó entrada en la mañana - Administrativo', 5),
(2046, 58, '13:01:45', '2025-03-04', 'Entrada.H.T', '', 0),
(2047, 58, '15:02:05', '2025-03-04', 'Salida.H.T', '', 3),
(2048, 57, '15:13:45', '2025-03-04', 'E.tardia.T', '', 2),
(2049, 57, '15:14:32', '2025-03-04', 'Retiro', 'EL EMPLEADO PEDRO SE TUVO QUE RETIRAR POR MALESTAR GENERAL PRESENTADO DURANTE LA JORNADA', 4),
(2050, 57, '07:02:55', '2025-03-10', 'Entrada', '', 0),
(2051, 57, '07:03:18', '2025-03-10', 'Retiro', 'EL EMPLEADO PEDRO SE RETIRO DEBIDO A MALESTAR GENERAL PRESENTADO DURANTE LA JORNADA', 4),
(2052, 58, '07:03:26', '2025-03-10', 'E.tardia', '', 2),
(2053, 58, '07:03:54', '2025-03-10', 'Retiro', 'LA EMPLEADA  SE RETIRO DEBIDO A MALESTAR GENERAL PRESENTADO DURANTE LA JORNADA ', 4),
(2054, 58, '07:04:06', '2025-03-11', 'E.tardia', '', 2),
(2055, 58, '07:04:31', '2025-03-11', 'Retiro', 'LA EMPLEADA LUISA SE RETIRO DEBIDO A MALESTAR GENERAL PRESENTADO DURANTE LA JORNADA', 4),
(2056, 57, '07:04:37', '2025-03-11', 'Entrada', '', 0),
(2057, 57, '07:04:49', '2025-03-11', 'Retiro', 'EL EMPLEADO PEDRO SE RETIRO DEBIDO A MALESTAR GENERAL PRESENTADO DURANTE LA JORNADA', 4),
(2058, 57, '08:35:35', '2025-03-14', 'E.tardia', '', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calendario_laboral`
--

CREATE TABLE `calendario_laboral` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `descripcion` varchar(255) NOT NULL COMMENT 'Descripción del motivo no laboral',
  `tipo` enum('feriado','asueto','otro') NOT NULL COMMENT 'Tipo de día no laboral'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calendario_laboral`
--

INSERT INTO `calendario_laboral` (`id`, `fecha`, `descripcion`, `tipo`) VALUES
(1, '2024-12-25', 'Navidad', 'feriado'),
(2, '2024-01-01', 'Año Nuevo', 'feriado'),
(3, '2024-12-10', 'Asueto Administrativo', 'asueto'),
(4, '2024-12-02', 'Vacación', 'feriado'),
(23, '2024-12-04', 'Vacación', 'feriado'),
(29, '2024-12-07', 'Asueto', 'feriado'),
(30, '2024-12-11', 'Asueto', 'feriado'),
(32, '2024-12-28', 'Asueto', 'feriado'),
(33, '2024-12-29', 'Asueto', 'feriado'),
(34, '2024-12-30', 'Asueto', 'feriado'),
(35, '2025-02-05', 'Asueto', 'feriado'),
(37, '2024-12-03', 'Asueto', 'feriado'),
(40, '2024-12-05', 'Asueto', 'feriado'),
(41, '2024-12-20', 'Asueto', 'feriado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamento`
--

CREATE TABLE `departamento` (
  `ID_departamento` int(11) NOT NULL,
  `nombre_departamento` varchar(60) NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time NOT NULL,
  `hora_entradaT` time NOT NULL,
  `hora_salidaT` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `departamento`
--

INSERT INTO `departamento` (`ID_departamento`, `nombre_departamento`, `hora_entrada`, `hora_salida`, `hora_entradaT`, `hora_salidaT`) VALUES
(24, 'Administrativo', '08:00:00', '12:00:00', '13:00:00', '16:00:00'),
(25, 'Aseadora', '06:30:00', '11:00:00', '13:00:00', '15:00:00'),
(30, 'Obrero', '07:00:00', '12:00:00', '13:00:00', '16:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `apellidos` varchar(45) NOT NULL,
  `documento_numero` varchar(45) NOT NULL,
  `telefono` varchar(45) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `ID_departamento` int(11) NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `nombre`, `apellidos`, `documento_numero`, `telefono`, `correo`, `direccion`, `ID_departamento`, `codigo`, `estado`) VALUES
(54, 'JAVIER JOSE', 'PEREZ JIMENEZ', '12345678', '04121964343', 'javier@gmail.com', 'SAMAN CALLE 3A CASA 4', 24, '23', 0),
(55, 'JOSE RAFAEL', 'MARTINEZ PEREIRA', '30219387', '04127782323', 'joserafa13@gmail.com', 'CALLE 5 DE JULIO CALLE 3', 24, 'a', 1),
(57, 'PEDRO MANUEL', 'ZARAGOZA JIMENEZ', '12138210', '04123091838', 'demodemo@gmail.com', 'MATURIN', 24, 'id-vt0mrln', 0),
(58, 'LUISA MARIA', 'GUEVARA PEREZ', '12209381', '04241204821', 'luisa@gmail.com', 'CAICARA', 25, '3', 0),
(59, 'JOSEFINA MANUELA', 'GONZALEZ RODRIGUEZ', '31231231', '04129999999', 'josefina1@gmail.com', 'Caracas', 25, '123', 1),
(60, 'MANUEL PEREZ', 'ROSALES RODRIGUEZ', '23001380', '04242888781', 'manuel@gmail.com', 'MORICHAL CALLE 4 CASA 8', 24, '', 1),
(61, 'ALVARO RAFAEL', 'DOMINGUEZ BRACAMONTE', '21879232', '04247727323', 'alvaro2@gmail.com', 'POTRERO', 24, 'id-hml0nhd', 0),
(62, 'RAMIRO JOSE', 'MEDINA MEDINA', '12564651', '04267782323', 'ramiro12@gmail.com', 'PETARE', 24, 'id-1oazthr', 1),
(63, 'JOSE MARQUEZ', 'PEREZ PEREIRA', '19213971', '04121964343', 'jose123@gmail.com', 'PDM', 24, 'id-jug4i59', 1),
(64, 'ANDREINA', 'GARCIA', '20918382', '04121964343', 'andreapamelagarci3a@gmail.com', 'PUNTA DE MATA', 24, 'id-jzltroc', 1),
(65, 'A', 'A', '1', '1', '1@gmail.com', '1', 24, 'id-ncb0jhl', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reposo`
--

CREATE TABLE `reposo` (
  `ID_reposo` int(11) NOT NULL,
  `fecha_emision` date NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `FK_empleado` int(11) NOT NULL,
  `tipo` varchar(111) NOT NULL,
  `Justificante` varchar(1000) NOT NULL,
  `codigo_justificante` int(110) NOT NULL,
  `img_justificante` varchar(64) NOT NULL,
  `estado_reposo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reposo`
--

INSERT INTO `reposo` (`ID_reposo`, `fecha_emision`, `fecha_inicio`, `fecha_fin`, `FK_empleado`, `tipo`, `Justificante`, `codigo_justificante`, `img_justificante`, `estado_reposo`) VALUES
(50, '2025-03-11', '2025-03-11', '2025-03-14', 55, '1', 'DEBIDO A SITUACION FAMILIAR EL EMPLEADO JOSE RAFAEL DEBE AUSENTARSE VARIOS DIAS', 0, '', 1),
(51, '2025-03-11', '2025-03-11', '2025-03-14', 57, '1', 'DEBIDO A SITUACION FAMILIAR EL EMPLEADOPEDRO MANUEL DEBE AUSENTARSE VARIOS DIAS', 0, '', 1),
(52, '2025-03-14', '2025-03-14', '2025-03-19', 58, '1', 'La empleada luisa maria va a tomar un reposo por situacion familiar', 0, '', 0),
(53, '2025-03-14', '2025-03-14', '2025-03-28', 57, '2', 'ENFERMADAD DEL EMPLEADO DURANTE SU JORNADA , EL MISMO SOLICITO UN REPOSO', 123, '1741955921_reposo-medico.jpg', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `FK_empleado` int(11) NOT NULL,
  `login` varchar(45) NOT NULL,
  `password` varchar(64) NOT NULL,
  `rol` int(20) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `ID_pregunta` int(11) NOT NULL,
  `respuesta` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `FK_empleado`, `login`, `password`, `rol`, `estado`, `ID_pregunta`, `respuesta`) VALUES
(56, 57, 'demo@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 0, 1, 0, ''),
(75, 58, 'luisa@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 1, 1, 2, '1233'),
(76, 63, 'jose123@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 2, 1, 1, '123'),
(77, 61, 'alvaro@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 0, 1, 1, 'MISIFU'),
(80, 59, 'josefina@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 0, 1, 1, 'kiro'),
(81, 65, '1@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 0, 1, 2, '123'),
(82, 62, 'ramiro12@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 1, 1, 1, '123'),
(83, 60, 'manuel@gmail.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 1, 1, 2, '123');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_empleado_id` (`empleado_id`);

--
-- Indices de la tabla `calendario_laboral`
--
ALTER TABLE `calendario_laboral`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fecha` (`fecha`);

--
-- Indices de la tabla `departamento`
--
ALTER TABLE `departamento`
  ADD PRIMARY KEY (`ID_departamento`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ID_departamento` (`ID_departamento`);

--
-- Indices de la tabla `reposo`
--
ALTER TABLE `reposo`
  ADD PRIMARY KEY (`ID_reposo`),
  ADD KEY `FK_empleado` (`FK_empleado`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_empleado` (`FK_empleado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2059;

--
-- AUTO_INCREMENT de la tabla `calendario_laboral`
--
ALTER TABLE `calendario_laboral`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de la tabla `departamento`
--
ALTER TABLE `departamento`
  MODIFY `ID_departamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT de la tabla `reposo`
--
ALTER TABLE `reposo`
  MODIFY `ID_reposo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `asistencias_ibfk_1` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`);

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_ibfk_1` FOREIGN KEY (`ID_departamento`) REFERENCES `departamento` (`ID_departamento`);

--
-- Filtros para la tabla `reposo`
--
ALTER TABLE `reposo`
  ADD CONSTRAINT `reposo_ibfk_1` FOREIGN KEY (`FK_empleado`) REFERENCES `empleados` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`FK_empleado`) REFERENCES `empleados` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

DELIMITER $$
--
-- Eventos
--
CREATE DEFINER=`root`@`localhost` EVENT `registrar_inasistencia_tarde` ON SCHEDULE EVERY 1 WEEK STARTS '2025-01-01 00:00:00' ON COMPLETION PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Inasistencia.T' AS tipo,
        'No marcó entrada en la tarde' AS motivante,
        10 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_tarde
        ON e.id = entrada_tarde.empleado_id 
        AND entrada_tarde.fecha = CURDATE()
        AND entrada_tarde.tipo IN ('Entrada.H.T', 'E.tardia.T')
    LEFT JOIN asistencias inasistencia_tarde
        ON e.id = inasistencia_tarde.empleado_id
        AND inasistencia_tarde.fecha = CURDATE()
        AND inasistencia_tarde.tipo = 'Inasistencia.T'
    WHERE e.estado = 1 -- Solo empleados activos
      AND entrada_tarde.id IS NULL -- No marcó entrada en la tarde
      AND inasistencia_tarde.id IS NULL; -- No existe ya una inasistencia registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `actualizar_reposos` ON SCHEDULE EVERY 1 SECOND STARTS '2025-01-24 00:00:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    -- Actualizar estado_reposo en la tabla reposo
    UPDATE reposo r
    INNER JOIN empleados e ON r.FK_empleado = e.id
    SET 
        r.estado_reposo = 1,   -- Cambiar el estado del reposo a 1 (terminado)
        e.estado = 1          -- Cambiar el estado del empleado a 1 (activo)
    WHERE 
        r.estado_reposo = 0   -- Solo reposos activos
        AND r.fecha_fin < CURDATE(); -- Fecha_fin ya pasó (antes de hoy)
END$$

CREATE DEFINER=`root`@`localhost` EVENT `InasistenciaTardeAdministrativo` ON SCHEDULE EVERY 1 WEEK STARTS '2025-02-17 18:01:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Inasistencia.T' AS tipo,
        'No marcó entrada en la tarde - Administrativo' AS motivante,
        10 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_tarde
        ON e.id = entrada_tarde.empleado_id 
        AND entrada_tarde.fecha = CURDATE()
        AND entrada_tarde.tipo IN ('Entrada.H.T', 'E.tardia.T')
    LEFT JOIN asistencias inasistencia_tarde
        ON e.id = inasistencia_tarde.empleado_id
        AND inasistencia_tarde.fecha = CURDATE()
        AND inasistencia_tarde.tipo = 'Inasistencia.T'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 24 -- Departamento Administrativo
      AND entrada_tarde.id IS NULL -- No marcó entrada en la tarde
      AND inasistencia_tarde.id IS NULL; -- No existe ya una inasistencia registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `InasistenciaTardeAseadora` ON SCHEDULE EVERY 1 WEEK STARTS '2025-02-17 18:01:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Inasistencia.T' AS tipo,
        'No marcó entrada en la tarde - Aseadora' AS motivante,
        10 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_tarde
        ON e.id = entrada_tarde.empleado_id 
        AND entrada_tarde.fecha = CURDATE()
        AND entrada_tarde.tipo IN ('Entrada.H.T', 'E.tardia.T')
    LEFT JOIN asistencias inasistencia_tarde
        ON e.id = inasistencia_tarde.empleado_id
        AND inasistencia_tarde.fecha = CURDATE()
        AND inasistencia_tarde.tipo = 'Inasistencia.T'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 25 -- Departamento Aseadora
      AND entrada_tarde.id IS NULL -- No marcó entrada en la tarde
      AND inasistencia_tarde.id IS NULL; -- No existe ya una inasistencia registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `InasistenciaDiaAdministrativo` ON SCHEDULE EVERY 1 WEEK STARTS '2025-02-17 18:01:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Inasistencia.M' AS tipo,
        'No marcó entrada en la mañana - Administrativo' AS motivante,
        10 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_manana
        ON e.id = entrada_manana.empleado_id 
        AND entrada_manana.fecha = CURDATE()
        AND entrada_manana.tipo IN ('Entrada', 'E.tardia')
    LEFT JOIN asistencias inasistencia_manana
        ON e.id = inasistencia_manana.empleado_id
        AND inasistencia_manana.fecha = CURDATE()
        AND inasistencia_manana.tipo = 'Inasistencia.M'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 24 -- Departamento Administrativo
      AND entrada_manana.id IS NULL -- No marcó entrada en la mañana
      AND inasistencia_manana.id IS NULL; -- No existe ya una inasistencia registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `InasistenciaDiaAseadora` ON SCHEDULE EVERY 1 WEEK STARTS '2025-02-17 18:01:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Inasistencia.M' AS tipo,
        'No marcó entrada en la mañana - Aseadora' AS motivante,
        10 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_manana
        ON e.id = entrada_manana.empleado_id 
        AND entrada_manana.fecha = CURDATE()
        AND entrada_manana.tipo IN ('Entrada', 'E.tardia')
    LEFT JOIN asistencias inasistencia_manana
        ON e.id = inasistencia_manana.empleado_id
        AND inasistencia_manana.fecha = CURDATE()
        AND inasistencia_manana.tipo = 'Inasistencia.M'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 25 -- Departamento Aseadora
      AND entrada_manana.id IS NULL -- No marcó entrada en la mañana
      AND inasistencia_manana.id IS NULL; -- No existe ya una inasistencia registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `SalidaNoMarcadaAdministrativo` ON SCHEDULE EVERY 1 SECOND STARTS '2025-02-17 23:59:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Salida N.M' AS tipo,
        'No marcó salida - Administrativo' AS motivante,
        5 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_manana
        ON e.id = entrada_manana.empleado_id
        AND entrada_manana.fecha = CURDATE()
        AND entrada_manana.tipo IN ('Entrada', 'E.tardia')
    LEFT JOIN asistencias salida_manana
        ON e.id = salida_manana.empleado_id
        AND salida_manana.fecha = CURDATE()
        AND salida_manana.tipo IN ('Salida', 'Salida.Temprana')
    LEFT JOIN asistencias salida_no_marcada
        ON e.id = salida_no_marcada.empleado_id
        AND salida_no_marcada.fecha = CURDATE()
        AND salida_no_marcada.tipo = 'Salida N.M'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 24 -- Departamento Administrativo
      AND entrada_manana.id IS NOT NULL -- Marcó entrada
      AND salida_manana.id IS NULL -- No marcó salida
      AND salida_no_marcada.id IS NULL; -- No existe ya una Salida N.M registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `SalidaNoMarcadaAseadora` ON SCHEDULE EVERY 1 SECOND STARTS '2025-02-17 23:59:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Salida N.M' AS tipo,
        'No marcó salida - Aseadora' AS motivante,
        5 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_manana
        ON e.id = entrada_manana.empleado_id
        AND entrada_manana.fecha = CURDATE()
        AND entrada_manana.tipo IN ('Entrada', 'E.tardia')
    LEFT JOIN asistencias salida_manana
        ON e.id = salida_manana.empleado_id
        AND salida_manana.fecha = CURDATE()
        AND salida_manana.tipo IN ('Salida', 'Salida.Temprana')
    LEFT JOIN asistencias salida_no_marcada
        ON e.id = salida_no_marcada.empleado_id
        AND salida_no_marcada.fecha = CURDATE()
        AND salida_no_marcada.tipo = 'Salida N.M'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 25 -- Departamento Aseadora
      AND entrada_manana.id IS NOT NULL -- Marcó entrada
      AND salida_manana.id IS NULL -- No marcó salida
      AND salida_no_marcada.id IS NULL; -- No existe ya una Salida N.M registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `SalidaNoMarcadaTardeAdministrativo` ON SCHEDULE EVERY 1 SECOND STARTS '2025-02-17 23:59:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Salida N.M' AS tipo,
        'No marcó salida - Administrativo (Tarde)' AS motivante,
        5 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_tarde
        ON e.id = entrada_tarde.empleado_id
        AND entrada_tarde.fecha = CURDATE()
        AND entrada_tarde.tipo IN ('Entrada.H.T', 'E.tardia.T')
    LEFT JOIN asistencias salida_tarde
        ON e.id = salida_tarde.empleado_id
        AND salida_tarde.fecha = CURDATE()
        AND salida_tarde.tipo IN ('Salida', 'Salida.Temprana')
    LEFT JOIN asistencias salida_no_marcada
        ON e.id = salida_no_marcada.empleado_id
        AND salida_no_marcada.fecha = CURDATE()
        AND salida_no_marcada.tipo = 'Salida N.M'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 24 -- Departamento Administrativo
      AND entrada_tarde.id IS NOT NULL -- Marcó entrada en la tarde
      AND salida_tarde.id IS NULL -- No marcó salida
      AND salida_no_marcada.id IS NULL; -- No existe ya una Salida N.M registrada para este caso
END$$

CREATE DEFINER=`root`@`localhost` EVENT `SalidaNoMarcadaTardeAseadora` ON SCHEDULE EVERY 1 SECOND STARTS '2025-02-17 23:59:00' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
    SELECT 
        e.id AS empleado_id,
        '' AS hora,
        CURDATE() AS fecha,
        'Salida N.M' AS tipo,
        'No marcó salida - Aseadora (Tarde)' AS motivante,
        5 AS estado
    FROM empleados e
    LEFT JOIN asistencias entrada_tarde
        ON e.id = entrada_tarde.empleado_id
        AND entrada_tarde.fecha = CURDATE()
        AND entrada_tarde.tipo IN ('Entrada.H.T', 'E.tardia.T')
    LEFT JOIN asistencias salida_tarde
        ON e.id = salida_tarde.empleado_id
        AND salida_tarde.fecha = CURDATE()
        AND salida_tarde.tipo IN ('Salida', 'Salida.Temprana')
    LEFT JOIN asistencias salida_no_marcada
        ON e.id = salida_no_marcada.empleado_id
        AND salida_no_marcada.fecha = CURDATE()
        AND salida_no_marcada.tipo = 'Salida N.M'
    WHERE e.estado = 1 -- Solo empleados activos
      AND e.ID_departamento = 25 -- Departamento Aseadora
      AND entrada_tarde.id IS NOT NULL -- Marcó entrada en la tarde
      AND salida_tarde.id IS NULL -- No marcó salida
      AND salida_no_marcada.id IS NULL; -- No existe ya una Salida N.M registrada para este caso
END$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

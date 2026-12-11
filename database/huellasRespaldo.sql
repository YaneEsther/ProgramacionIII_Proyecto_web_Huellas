-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 06:07:52
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `huellas`
--
CREATE DATABASE IF NOT EXISTS `huellas` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `huellas`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `adopciones`
--

DROP TABLE IF EXISTS `adopciones`;
CREATE TABLE `adopciones` (
  `id` int(11) NOT NULL,
  `mascota_id` int(11) NOT NULL,
  `adoptante_id` int(11) DEFAULT NULL,
  `adoptante_nombre` varchar(100) DEFAULT NULL,
  `solicitud_id` int(11) DEFAULT NULL,
  `fecha_adopcion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `adopciones`
--

INSERT INTO `adopciones` (`id`, `mascota_id`, `adoptante_id`, `adoptante_nombre`, `solicitud_id`, `fecha_adopcion`) VALUES
(1, 6, NULL, NULL, NULL, '2026-09-23 19:09:28'),
(2, 1, NULL, 'Carlos Pérez', 1, '2026-12-09 23:18:25'),
(3, 15, 10, 'Yeuri Veras', 3, '2026-12-10 00:21:53'),
(4, 17, 8, 'Yoel Hernandez', 4, '2026-12-10 23:42:12'),
(5, 18, NULL, 'Manuel', NULL, '2026-12-10 23:48:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria`
--

DROP TABLE IF EXISTS `auditoria`;
CREATE TABLE `auditoria` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `usuario_nombre` varchar(80) DEFAULT NULL COMMENT 'copia del nombre en el momento de la acción',
  `usuario_rol` varchar(20) DEFAULT NULL,
  `accion` varchar(30) NOT NULL COMMENT 'crear, editar, eliminar, restaurar, adopcion, login, ...',
  `entidad` varchar(30) NOT NULL COMMENT 'mascota, usuario, producto, servicio, solicitud, pedido, cita, mensaje, sesion',
  `entidad_id` int(11) DEFAULT NULL,
  `descripcion` varchar(255) NOT NULL,
  `datos_antes` mediumtext DEFAULT NULL COMMENT 'JSON: valores anteriores (en eliminar: copia completa del registro)',
  `datos_despues` mediumtext DEFAULT NULL COMMENT 'JSON: valores nuevos',
  `ip` varchar(45) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `auditoria`
--

INSERT INTO `auditoria` (`id`, `usuario_id`, `usuario_nombre`, `usuario_rol`, `accion`, `entidad`, `entidad_id`, `descripcion`, `datos_antes`, `datos_despues`, `ip`, `creado_en`) VALUES
(1, NULL, NULL, NULL, 'sistema', 'sistema', NULL, 'Base de datos creada e importada en MariaDB/MySQL (migración desde SQLite).', NULL, NULL, NULL, '2026-12-02 00:04:51'),
(2, 8, 'Yoel Hernandez', 'usuario', 'crear', 'usuario', 8, 'Creó la cuenta de Yoel Hernandez (yoel@gmail.com) con rol usuario', NULL, '{\"nombre\":\"Yoel Hernandez\",\"email\":\"yoel@gmail.com\",\"rol\":\"usuario\"}', '::1', '2026-12-02 00:13:00'),
(3, 8, 'Yoel Hernandez', 'usuario', 'login', 'sesion', 8, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 00:13:29'),
(4, 8, 'Yoel Hernandez', 'usuario', 'logout', 'sesion', 8, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 00:17:11'),
(5, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo yane@gmail.com', NULL, NULL, '::1', '2026-12-02 00:17:27'),
(6, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo admin@huellas.com', NULL, NULL, '::1', '2026-12-02 00:24:32'),
(7, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo admin@huellas.com', NULL, NULL, '::1', '2026-12-02 00:24:46'),
(8, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo admin@huellas.com', NULL, NULL, '::1', '2026-12-02 00:24:58'),
(9, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 00:25:39'),
(10, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 00:29:43'),
(11, 8, 'Yoel Hernandez', 'usuario', 'login', 'sesion', 8, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 00:30:03'),
(12, 8, 'Yoel Hernandez', 'usuario', 'logout', 'sesion', 8, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 00:33:40'),
(13, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 00:34:13'),
(14, 7, 'Yane', 'admin', 'responder', 'mensaje', 2, 'Respondió el mensaje «Cambios en el area de Mi cuenta» de Yuki', NULL, NULL, '::1', '2026-12-02 01:04:31'),
(15, 7, 'Yane', 'admin', 'crear', 'mascota', 13, 'Publicó la mascota «Toby»', NULL, '{\"nombre\":\"Toby\",\"categoria_id\":1,\"edad\":\"3 años\",\"tamano\":\"mediano\",\"raza\":\"Beagle\",\"estado\":\"disponible\"}', '::1', '2026-12-02 01:10:20'),
(16, 7, 'Yane', 'admin', 'crear', 'mascota', 14, 'Publicó la mascota «Cleo»', NULL, '{\"nombre\":\"Cleo\",\"categoria_id\":2,\"edad\":\"8 meses\",\"tamano\":\"pequeño\",\"raza\":\"Siames\",\"estado\":\"disponible\"}', '::1', '2026-12-02 01:13:28'),
(17, 7, 'Yane', 'admin', 'crear', 'mascota', 15, 'Publicó la mascota «Copito»', NULL, '{\"nombre\":\"Copito\",\"categoria_id\":3,\"edad\":\"1 año\",\"tamano\":\"pequeño\",\"raza\":\"Cabeza de Leon\",\"estado\":\"disponible\"}', '::1', '2026-12-02 01:16:32'),
(18, 7, 'Yane', 'admin', 'crear', 'mascota', 16, 'Publicó la mascota «Rocky»', NULL, '{\"nombre\":\"Rocky\",\"categoria_id\":1,\"edad\":\"4 años\",\"tamano\":\"grande\",\"raza\":\"Golden Retriever\",\"estado\":\"disponible\"}', '::1', '2026-12-02 01:19:24'),
(19, 7, 'Yane', 'admin', 'editar', 'mascota', 7, 'Editó la mascota «Nala»', '{\"descripcion\":\"Sociable con otros gatos.\",\"estado\":\"disponible\"}', '{\"descripcion\":\"Gata independiente pero muy leal con sus dueños. Disfruta de la tranquilidad y se adapta rapido a nuevos espacios. Cuenta con esquemas de vacunacion completo y chip de identificcion\",\"estado\":\"en_proceso\"}', '::1', '2026-12-02 01:21:54'),
(20, 7, 'Yane', 'admin', 'editar', 'producto', 2, 'Editó el producto «Alimento para gato adulto 1.5 kg»', '{\"descripcion\":\"Croquetas con salmón para gatos adultos.\"}', '{\"descripcion\":\"Croquetas con carne para gatos adultos.\"}', '::1', '2026-12-02 01:24:53'),
(21, 7, 'Yane', 'admin', 'crear', 'producto', 11, 'Creó el producto «Antiparasitario interno en tabletas»', NULL, '{\"nombre\":\"Antiparasitario interno en tabletas\",\"descripcion\":\"Tabletas masticables de amplio espectro para el control y prevencion de parasitos internos en perros adultos. Formula recomendada y respaldada por especialista veterinarios\",\"tipo\":\"salud\",\"precio\":15.5,\"stock\":20,\"categoria_id\":1,\"clinica_id\":1}', '::1', '2026-12-02 01:35:10'),
(22, 7, 'Yane', 'admin', 'crear', 'producto', 12, 'Creó el producto «Varita con plumas y cascabel»', NULL, '{\"nombre\":\"Varita con plumas y cascabel\",\"descripcion\":\"Juguete interactivo diseñado para estimular el instinto de caza y mantener activo a tu gato. Cuenta con mango ergonomico resistente, plumas naturales y cascabel sueve\",\"tipo\":\"juguetes\",\"precio\":5,\"stock\":35,\"categoria_id\":2,\"clinica_id\":null}', '::1', '2026-12-02 01:37:55'),
(23, 7, 'Yane', 'admin', 'crear', 'producto', 13, 'Creó el producto «Bebedero antigoteo 500 ml»', NULL, '{\"nombre\":\"Bebedero antigoteo 500 ml\",\"descripcion\":\"Botella dispensadora de agua con boquilla de acero inoxidable y sistema de bola antigoteo. Facil de instalar en cualquier jaula o habitat para conejos, hamsteres y cobayas\",\"tipo\":\"accesorios\",\"precio\":7.25,\"stock\":18,\"categoria_id\":3,\"clinica_id\":null}', '::1', '2026-12-02 01:40:34'),
(24, 7, 'Yane', 'admin', 'crear', 'servicio', 9, 'Creó el servicio «Limpieza dental ultrasonica»', NULL, '{\"categoria_id\":1,\"tipo\":\"chequeo\",\"nombre\":\"Limpieza dental ultrasonica\",\"descripcion\":\"Procedimiento preventivo para la remocion de sarro y placa acteriana mediante ultrasonido. Ayuda a mantener una excelente salud bucal y previene enfermedades periodontales\",\"frecuencia\":\"Cada 12 meses\",\"precio_ref\":35}', '::1', '2026-12-02 01:45:13'),
(25, 7, 'Yane', 'admin', 'crear', 'servicio', 10, 'Creó el servicio «Plan de vacunacion y desparasitacion felina (Triple Felina + Rabia)»', NULL, '{\"categoria_id\":2,\"tipo\":\"vacuna\",\"nombre\":\"Plan de vacunacion y desparasitacion felina (Triple Felina + Rabia)\",\"descripcion\":\"Aplicacion anual de refuerzo para la prevencion de enfermedades virales comunes en felinos (rinotraqueitis, calicivirus,panleucopenia) y rabia, acompañado de su respectiva deparasitacion interna y externa\",\"frecuencia\":\"Anual\",\"precio_ref\":28}', '::1', '2026-12-02 01:48:44'),
(26, 7, 'Yane', 'admin', 'crear', 'servicio', 11, 'Creó el servicio «Cirugia de tejidos blancos (Ej. Esterilizacion - Ovariohisterectomia)»', NULL, '{\"categoria_id\":null,\"tipo\":\"chequeo\",\"nombre\":\"Cirugia de tejidos blancos (Ej. Esterilizacion - Ovariohisterectomia)\",\"descripcion\":\"Procedimiento quirurgico bajo anestesia inhalada y monitoreo constante de signos vitales (ECG, saturacion y presion arterial). Incluye valoracion prequirurgica basica, protocolo de analgesia y cuidados postoperatorios inmediatos\",\"frecuencia\":\"Unica vez\",\"precio_ref\":65}', '::1', '2026-12-02 01:53:32'),
(27, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 10:46:19'),
(28, 9, 'Susana Orias', 'usuario', 'crear', 'usuario', 9, 'Creó la cuenta de Susana Orias (susanaorias@verd.ura) con rol usuario', NULL, '{\"nombre\":\"Susana Orias\",\"email\":\"susanaorias@verd.ura\",\"rol\":\"usuario\"}', '::1', '2026-12-02 10:52:37'),
(29, 9, 'Susana Orias', 'usuario', 'login', 'sesion', 9, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 10:53:04'),
(30, 9, 'Susana Orias', 'usuario', 'crear', 'cita', 3, 'Pidió cita de «Chequeo senior (7+ años)» para Hondlly el 2026-12-31', NULL, NULL, '::1', '2026-12-02 11:38:06'),
(31, 9, 'Susana Orias', 'usuario', 'crear', 'pedido', 3, 'Confirmó el pedido #3 por $71.00 (6 producto(s))', NULL, NULL, '::1', '2026-12-02 12:26:06'),
(32, 9, 'Susana Orias', 'usuario', 'crear', 'mensaje', 3, 'Envió un mensaje al administrador: «Gestion de Mascotas» (Sugerencia)', NULL, NULL, '::1', '2026-12-02 12:33:00'),
(33, 9, 'Susana Orias', 'usuario', 'logout', 'sesion', 9, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 12:33:23'),
(34, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 12:33:41'),
(35, 7, 'Yane', 'admin', 'permisos', 'usuario', 8, 'Cambió el rol de Yoel Hernandez: usuario → editor', '{\"rol\":\"usuario\"}', '{\"rol\":\"editor\"}', '::1', '2026-12-02 12:36:12'),
(36, 7, 'Yane', 'admin', 'permisos', 'usuario', 8, 'Cambió el rol de Yoel Hernandez: editor → usuario', '{\"rol\":\"editor\"}', '{\"rol\":\"usuario\"}', '::1', '2026-12-02 12:36:58'),
(37, 7, 'Yane', 'admin', 'permisos', 'usuario', 9, 'Cambió el rol de Susana Orias: usuario → editor', '{\"rol\":\"usuario\"}', '{\"rol\":\"editor\"}', '::1', '2026-12-02 12:37:06'),
(38, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 12:37:16'),
(39, 9, 'Susana Orias', 'editor', 'login', 'sesion', 9, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 12:37:49'),
(40, 9, 'Susana Orias', 'editor', 'logout', 'sesion', 9, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 12:47:30'),
(41, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 12:47:44'),
(42, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 12:52:59'),
(43, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo SusanaOrias@verd.ura', NULL, NULL, '::1', '2026-12-02 12:53:26'),
(44, 9, 'Susana Orias', 'editor', 'login', 'sesion', 9, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 12:53:35'),
(45, 9, 'Susana Orias', 'editor', 'logout', 'sesion', 9, 'Cerró sesión', NULL, NULL, '::1', '2026-12-02 13:00:41'),
(46, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-02 13:01:36'),
(47, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo yane@gmai.com', NULL, NULL, '::1', '2026-12-04 19:23:41'),
(48, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo yane@gmai.com', NULL, NULL, '::1', '2026-12-04 19:23:51'),
(49, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo yoel@gmail.com', NULL, NULL, '::1', '2026-12-04 19:27:36'),
(50, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo yane@gmail.com', NULL, NULL, '::1', '2026-12-04 19:28:02'),
(51, 7, 'Yane', 'admin', 'crear', 'pedido', 4, 'Confirmó el pedido #4 por $74.00 (2 producto(s))', NULL, NULL, '::1', '2026-12-04 19:29:16'),
(52, 7, 'Yane', 'admin', 'estado', 'pedido', 4, 'Cambió el pedido #4: confirmado → entregado', '{\"estado\":\"confirmado\"}', '{\"estado\":\"entregado\"}', '::1', '2026-12-04 19:30:26'),
(53, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-09 19:49:26'),
(54, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-09 20:07:23'),
(55, 7, 'Yane', 'admin', 'responder', 'mensaje', 3, 'Respondió el mensaje «Gestion de Mascotas» de Susana Orias', NULL, NULL, '::1', '2026-12-09 20:08:03'),
(56, 7, 'Yane', 'admin', 'password', 'usuario', 3, 'Restableció la contraseña de Juan', NULL, NULL, '::1', '2026-12-09 21:22:06'),
(57, 7, 'Yane', 'admin', 'password', 'usuario', 1, 'Restableció la contraseña de Yaneyri', NULL, NULL, '::1', '2026-12-09 21:23:20'),
(58, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-09 21:36:41'),
(59, 8, 'Yoel Hernandez', 'usuario', 'login', 'sesion', 8, 'Inició sesión', NULL, NULL, '::1', '2026-12-09 21:37:09'),
(60, 8, 'Yoel Hernandez', 'usuario', 'logout', 'sesion', 8, 'Cerró sesión', NULL, NULL, '::1', '2026-12-09 22:51:57'),
(61, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-09 23:18:11'),
(62, 7, 'Yane', 'admin', 'adopcion', 'mascota', 1, 'Registró la adopción de «Rocky» por Carlos Pérez (solicitud #1 aprobada)', '{\"estado\":\"disponible\"}', '{\"estado\":\"adoptada\",\"adoptante\":\"Carlos Pérez\"}', '::1', '2026-12-09 23:18:25'),
(63, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-09 23:18:34'),
(64, 10, 'Yeuri Veras', 'usuario', 'crear', 'usuario', 10, 'Creó la cuenta de Yeuri Veras (yeuri@gmail.com) con rol usuario', NULL, '{\"nombre\":\"Yeuri Veras\",\"email\":\"yeuri@gmail.com\",\"rol\":\"usuario\"}', '::1', '2026-12-09 23:31:27'),
(65, 10, 'Yeuri Veras', 'usuario', 'recuperar', 'sesion', 10, 'Pidió un enlace para recuperar su contraseña', NULL, NULL, '::1', '2026-12-09 23:40:49'),
(66, 10, 'Yeuri Veras', 'usuario', 'password', 'usuario', 10, 'Creó una contraseña nueva con el enlace de recuperación', NULL, NULL, '::1', '2026-12-09 23:50:11'),
(67, 10, 'Yeuri Veras', 'usuario', 'recuperar', 'sesion', 10, 'Pidió un enlace para recuperar su contraseña', NULL, NULL, '::1', '2026-12-09 23:50:45'),
(68, 10, 'Yeuri Veras', 'usuario', 'password', 'usuario', 10, 'Creó una contraseña nueva con el enlace de recuperación', NULL, NULL, '::1', '2026-12-09 23:51:33'),
(69, 10, 'Yeuri Veras', 'usuario', 'login', 'sesion', 10, 'Inició sesión', NULL, NULL, '::1', '2026-12-09 23:56:27'),
(70, 10, 'Yeuri Veras', 'usuario', 'crear', 'mi_mascota', 3, 'Agregó su mascota «Max»', NULL, '{\"nombre\":\"Max\",\"categoria_id\":1,\"raza\":\"Labrador Retriever\",\"edad\":\"3 años\"}', '::1', '2026-12-10 00:07:23'),
(71, 10, 'Yeuri Veras', 'usuario', 'editar', 'mi_mascota', 3, 'Editó su mascota «Max»', '{\"edad\":\"3 años\"}', '{\"edad\":\"2 años\"}', '::1', '2026-12-10 00:12:24'),
(72, 10, 'Yeuri Veras', 'usuario', 'crear', 'solicitud', 3, 'Pidió adoptar a «Copito»', NULL, NULL, '::1', '2026-12-10 00:18:59'),
(73, 10, 'Yeuri Veras', 'usuario', 'editar', 'mi_mascota', 3, 'Editó su mascota «Max»', '{\"edad\":\"2 años\"}', '{\"edad\":\"3 años\"}', '::1', '2026-12-10 00:19:14'),
(74, 10, 'Yeuri Veras', 'usuario', 'logout', 'sesion', 10, 'Cerró sesión', NULL, NULL, '::1', '2026-12-10 00:21:23'),
(75, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-10 00:21:45'),
(76, 7, 'Yane', 'admin', 'adopcion', 'mascota', 15, 'Registró la adopción de «Copito» por Yeuri Veras (solicitud #3 aprobada)', '{\"estado\":\"disponible\"}', '{\"estado\":\"adoptada\",\"adoptante\":\"Yeuri Veras\"}', '::1', '2026-12-10 00:21:53'),
(77, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-10 00:22:12'),
(78, 10, 'Yeuri Veras', 'usuario', 'login', 'sesion', 10, 'Inició sesión', NULL, NULL, '::1', '2026-12-10 00:22:46'),
(79, 10, 'Yeuri Veras', 'usuario', 'crear', 'pedido', 5, 'Confirmó el pedido #5 por $61.75 (6 producto(s))', NULL, NULL, '::1', '2026-12-10 23:00:12'),
(80, 10, 'Yeuri Veras', 'usuario', 'crear', 'cita', 4, 'Pidió cita de «Chequeo general» para Max el 2026-12-15', NULL, NULL, '::1', '2026-12-10 23:07:02'),
(81, 10, 'Yeuri Veras', 'usuario', 'password', 'usuario', 10, 'Cambió su propia contraseña', NULL, NULL, '::1', '2026-12-10 23:17:52'),
(82, 10, 'Yeuri Veras', 'usuario', 'logout', 'sesion', 10, 'Cerró sesión', NULL, NULL, '::1', '2026-12-10 23:21:45'),
(83, 8, 'Yoel Hernandez', 'usuario', 'login', 'sesion', 8, 'Inició sesión', NULL, NULL, '::1', '2026-12-10 23:22:14'),
(84, 8, 'Yoel Hernandez', 'usuario', 'logout', 'sesion', 8, 'Cerró sesión', NULL, NULL, '::1', '2026-12-10 23:22:35'),
(85, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo SusanaOrias@verd.ura', NULL, NULL, '::1', '2026-12-10 23:24:32'),
(86, 9, 'Susana Orias', 'editor', 'login', 'sesion', 9, 'Inició sesión', NULL, NULL, '::1', '2026-12-10 23:24:47'),
(87, 9, 'Susana Orias', 'editor', 'crear', 'mascota', 17, 'Publicó la mascota «Toby»', NULL, '{\"nombre\":\"Toby\",\"categoria_id\":1,\"edad\":\"2 años\",\"tamano\":\"mediano\",\"raza\":\"Mestizo\",\"estado\":\"disponible\"}', '::1', '2026-12-10 23:33:42'),
(88, 9, 'Susana Orias', 'editor', 'logout', 'sesion', 9, 'Cerró sesión', NULL, NULL, '::1', '2026-12-10 23:39:30'),
(89, 8, 'Yoel Hernandez', 'usuario', 'login', 'sesion', 8, 'Inició sesión', NULL, NULL, '::1', '2026-12-10 23:40:04'),
(90, 8, 'Yoel Hernandez', 'usuario', 'crear', 'solicitud', 4, 'Pidió adoptar a «Toby»', NULL, NULL, '::1', '2026-12-10 23:40:59'),
(91, 8, 'Yoel Hernandez', 'usuario', 'logout', 'sesion', 8, 'Cerró sesión', NULL, NULL, '::1', '2026-12-10 23:41:04'),
(92, 9, 'Susana Orias', 'editor', 'login', 'sesion', 9, 'Inició sesión', NULL, NULL, '::1', '2026-12-10 23:41:14'),
(93, 9, 'Susana Orias', 'editor', 'adopcion', 'mascota', 17, 'Registró la adopción de «Toby» por Yoel Hernandez (solicitud #4 aprobada)', '{\"estado\":\"disponible\"}', '{\"estado\":\"adoptada\",\"adoptante\":\"Yoel Hernandez\"}', '::1', '2026-12-10 23:42:13'),
(94, 9, 'Susana Orias', 'editor', 'crear', 'mascota', 18, 'Publicó la mascota «Mia»', NULL, '{\"nombre\":\"Mia\",\"categoria_id\":2,\"edad\":\"9 meses\",\"tamano\":\"pequeño\",\"raza\":\"Carey / Calicó\",\"estado\":\"disponible\"}', '::1', '2026-12-10 23:47:11'),
(95, 9, 'Susana Orias', 'editor', 'adopcion', 'mascota', 18, 'Registró la adopción de «Mia» por Manuel', '{\"estado\":\"disponible\"}', '{\"estado\":\"adoptada\",\"adoptante\":\"Manuel\"}', '::1', '2026-12-10 23:48:38'),
(96, 9, 'Susana Orias', 'editor', 'logout', 'sesion', 9, 'Cerró sesión', NULL, NULL, '::1', '2026-12-10 23:50:36'),
(97, 7, 'Yane', 'admin', 'login', 'sesion', 7, 'Inició sesión', NULL, NULL, '::1', '2026-12-10 23:50:49'),
(98, 7, 'Yane', 'admin', 'crear', 'usuario', 11, 'Creó la cuenta de Jose Ariel Pereyda Francisco (arielpereyda@gmail.com) con rol admin', NULL, '{\"nombre\":\"Jose Ariel Pereyda Francisco\",\"email\":\"arielpereyda@gmail.com\",\"rol\":\"admin\"}', '::1', '2026-12-11 00:02:11'),
(99, 7, 'Yane', 'admin', 'password', 'usuario', 11, 'Restableció la contraseña de Jose Ariel Pereyda Francisco', NULL, NULL, '::1', '2026-12-11 00:06:25'),
(100, 7, 'Yane', 'admin', 'eliminar', 'usuario', 5, 'Eliminó la cuenta de Perez (perez@example.com)', '{\"id\":5,\"nombre\":\"Perez\",\"email\":\"perez@example.com\",\"rol\":\"usuario\",\"activo\":1,\"creado_en\":\"2026-09-23 22:32:54\",\"eliminado_en\":null}', NULL, '::1', '2026-12-11 00:10:41'),
(101, 7, 'Yane', 'admin', 'restaurar', 'usuario', 5, 'Restauró la cuenta de Perez (perez@example.com)', NULL, NULL, '::1', '2026-12-11 00:12:10'),
(102, 7, 'Yane', 'admin', 'crear', 'producto', 14, 'Creó el producto «Heno Timothy prensado 1 kg»', NULL, '{\"nombre\":\"Heno Timothy prensado 1 kg\",\"descripcion\":\"Heno seco de alta fibra ideal para conejos, cobayos y chinchillas. Favorece el desgaste dental natural y una digestión saludable.\",\"tipo\":\"comida\",\"precio\":11.5,\"stock\":26,\"categoria_id\":3,\"clinica_id\":null}', '::1', '2026-12-11 00:23:08'),
(103, 7, 'Yane', 'admin', 'crear', 'servicio', 12, 'Creó el servicio «Revisión de exóticos y pequeños»', NULL, '{\"categoria_id\":3,\"tipo\":\"chequeo\",\"nombre\":\"Revisión de exóticos y pequeños\",\"descripcion\":\"Evaluación general enfocada en conejos, cobayos y otras mascotas pequeñas. Incluye observación de conducta, condición corporal, pelaje, orejas y orientación sobre hábitat y dieta.\",\"frecuencia\":\"Cada 6 meses\",\"precio_ref\":25}', '::1', '2026-12-11 00:29:46'),
(104, 7, 'Yane', 'admin', 'logout', 'sesion', 7, 'Cerró sesión', NULL, NULL, '::1', '2026-12-11 00:29:52'),
(105, NULL, NULL, NULL, 'login_fallido', 'sesion', NULL, 'Intento fallido de inicio de sesión con el correo yoel@gmail.com', NULL, NULL, '::1', '2026-12-11 00:30:36'),
(106, 8, 'Yoel Hernandez', 'usuario', 'login', 'sesion', 8, 'Inició sesión', NULL, NULL, '::1', '2026-12-11 00:32:07'),
(107, 8, 'Yoel Hernandez', 'usuario', 'logout', 'sesion', 8, 'Cerró sesión', NULL, NULL, '::1', '2026-12-11 00:36:05'),
(108, 11, 'Jose Ariel Pereyda Francisco', 'admin', 'recuperar', 'sesion', 11, 'Pidió un enlace para recuperar su contraseña', NULL, NULL, '::1', '2026-12-11 00:36:27'),
(109, 11, 'Jose Ariel Pereyda Francisco', 'admin', 'recuperar', 'sesion', 11, 'Pidió un enlace para recuperar su contraseña', NULL, NULL, '::1', '2026-12-11 00:36:35'),
(110, 11, 'Jose Ariel Pereyda Francisco', 'admin', 'recuperar', 'sesion', 11, 'Pidió un enlace para recuperar su contraseña', NULL, NULL, '::1', '2026-12-11 00:36:48'),
(111, 11, 'Jose Ariel Pereyda Francisco', 'admin', 'password', 'usuario', 11, 'Creó una contraseña nueva con el enlace de recuperación', NULL, NULL, '::1', '2026-12-11 00:37:03');

--
-- Disparadores `auditoria`
--
DROP TRIGGER IF EXISTS `auditoria_no_delete`;
DELIMITER $$
CREATE TRIGGER `auditoria_no_delete` BEFORE DELETE ON `auditoria` FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La auditoria es de solo lectura: no se puede borrar.'
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `auditoria_no_update`;
DELIMITER $$
CREATE TRIGGER `auditoria_no_update` BEFORE UPDATE ON `auditoria` FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La auditoria es de solo lectura: no se puede modificar.'
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(2, 'Gatos'),
(3, 'Otros'),
(1, 'Perros');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

DROP TABLE IF EXISTS `citas`;
CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `mi_mascota_id` int(11) NOT NULL,
  `servicio_id` int(11) NOT NULL,
  `fecha_cita` date NOT NULL,
  `nota` varchar(300) DEFAULT NULL,
  `estado` enum('pendiente','confirmada','completada','cancelada') NOT NULL DEFAULT 'pendiente',
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `usuario_id`, `mi_mascota_id`, `servicio_id`, `fecha_cita`, `nota`, `estado`, `creado_en`) VALUES
(1, 4, 1, 5, '2026-10-30', '', 'pendiente', '2026-10-21 06:27:35'),
(2, 4, 1, 1, '2026-10-30', '', 'pendiente', '2026-10-21 06:27:47'),
(3, 9, 2, 3, '2026-12-31', 'no la gust el desorden', 'pendiente', '2026-12-02 11:38:06'),
(4, 10, 3, 1, '2026-12-15', 'Chequeo anual preventivo. Ha estado comiendo bien, sin sintomas nuevos, solo revision de rutina y control de peso', 'pendiente', '2026-12-10 23:07:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clinicas`
--

DROP TABLE IF EXISTS `clinicas`;
CREATE TABLE `clinicas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `telefono` varchar(40) DEFAULT NULL,
  `horario` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clinicas`
--

INSERT INTO `clinicas` (`id`, `nombre`, `descripcion`, `direccion`, `telefono`, `horario`) VALUES
(1, 'Huellas Vet (clínica ficticia)', 'Clínica veterinaria aliada de Huellas. Esta clínica es imaginaria y se usa solo con fines académicos.', 'Calle Ejemplo #123, Ciudad Ejemplo', '809-000-0000', 'Lun–Sáb 8:00 a.m. – 6:00 p.m.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

DROP TABLE IF EXISTS `mascotas`;
CREATE TABLE `mascotas` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `edad` varchar(50) DEFAULT NULL,
  `tamano` enum('pequeño','mediano','grande') DEFAULT NULL,
  `raza` varchar(100) DEFAULT NULL,
  `estado` enum('disponible','en_proceso','adoptada') NOT NULL DEFAULT 'disponible',
  `imagen` varchar(120) DEFAULT NULL,
  `fecha_publicacion` datetime NOT NULL DEFAULT current_timestamp(),
  `eliminado_en` datetime DEFAULT NULL,
  `eliminado_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id`, `categoria_id`, `usuario_id`, `nombre`, `descripcion`, `edad`, `tamano`, `raza`, `estado`, `imagen`, `fecha_publicacion`, `eliminado_en`, `eliminado_por`) VALUES
(1, 1, 2, 'Rocky', 'Muy juguetón y cariñoso.', '2 años', 'mediano', 'Mestizo', 'adoptada', '4cce14d6ced9430a.jpg', '2026-09-23 19:09:28', NULL, NULL),
(2, 1, 2, 'Luna', 'Tranquila, ideal para apartamento.', '1 año', 'pequeño', 'Chihuahua', 'disponible', 'b4e57c06f92deee6.jpg', '2026-09-23 19:09:28', NULL, NULL),
(3, 1, 1, 'Max', 'Guardián y activo.', '3 años', 'grande', 'Pastor Alemán', 'en_proceso', 'fa4e0c747c4ab264.jpg', '2026-09-23 19:09:28', NULL, NULL),
(5, 2, 2, 'Mimi', 'Independiente y curiosa.', '1 año', 'pequeño', 'Mestizo', 'disponible', 'd4553ec0490291ff.jpg', '2026-09-23 19:09:28', NULL, NULL),
(6, 2, 1, 'Simba', 'Muy dormilón.', '4 años', 'mediano', 'Persa', 'adoptada', 'simba.jpg', '2026-09-23 19:09:28', NULL, NULL),
(7, 2, 2, 'Nala', 'Gata independiente pero muy leal con sus dueños. Disfruta de la tranquilidad y se adapta rapido a nuevos espacios. Cuenta con esquemas de vacunacion completo y chip de identificcion', '2 años', 'mediano', 'Mestizo', 'en_proceso', 'ba910d0ec2b73db9.jpg', '2026-09-23 19:09:28', NULL, NULL),
(8, 2, 2, 'Salem', 'Necesita cuidados especiales.', '6 años', 'mediano', 'Mestizo', 'en_proceso', '60a210e013fa74af.jpg', '2026-09-23 19:09:28', NULL, NULL),
(9, 3, 1, 'Coco', 'Conejo muy dócil.', '1 año', 'pequeño', 'Conejo', 'disponible', '7c6d06ee40fa153e.jpg', '2026-09-23 19:09:28', NULL, NULL),
(10, 3, 2, 'Pepe', 'Loro que ya sabe hablar.', '3 años', 'pequeño', 'Loro', 'disponible', '84cbd75fdc493209.jpg', '2026-09-23 19:09:28', NULL, NULL),
(11, 1, 3, 'Kisaky', 'Es un perrito tierno y juguetón, ya esta vacunado.', '2 Años', 'pequeño', 'Mestizo', 'disponible', 'af547d8be67e141a.jpg', '2026-09-23 22:28:29', NULL, NULL),
(12, 1, 4, 'Yuki', 'Es muy activa y le gusta jugar, pero le cuesta entrar en confianza al principio', '2', 'grande', 'Husky siberiano', 'disponible', '066f4b8072b5fdb1.jpg', '2026-10-21 06:45:14', NULL, NULL),
(13, 1, 7, 'Toby', 'Es un perro muy jugueton, sociable y lleno de energia. Se lleva excelente con niños y otras mascotas. Ya cuenta con todas sus vacunas al dia y esta listo para encontrar un hogar amoroso', '3 años', 'mediano', 'Beagle', 'disponible', '2717752ccd78fc5b.webp', '2026-12-02 01:10:20', NULL, NULL),
(14, 2, 7, 'Cleo', 'Gatita muy cariñosa, tranquila y curiosa. Le encanta dormir en lugares soleados y jugar con pelotas pequeñas. Esta desparasitada, esterilizada y acostumbrada a usar su arenero', '8 meses', 'pequeño', 'Siames', 'disponible', '84aa75ff25762c39.webp', '2026-12-02 01:13:28', NULL, NULL),
(15, 3, 7, 'Copito', 'Conejito muy docil y limpio, acostumbrado a convivir dentro de casa. Le encanta comer heno fresco y vegetales de hoja verde. Es silencioso, facil de cuidar e ideal para apartamentos', '1 año', 'pequeño', 'Cabeza de Leon', 'adoptada', '398bc64a69d699ea.webp', '2026-12-02 01:16:32', NULL, NULL),
(16, 1, 7, 'Rocky', 'Perro noble, obediente y muy protector. Sabe caminar con correa sin tirar y responde a comandos basicos. Busca una familia activa con patio amplio para correr y jugar', '4 años', 'grande', 'Golden Retriever', 'disponible', '1c9f68617607168a.webp', '2026-12-02 01:19:24', NULL, NULL),
(17, 1, 9, 'Toby', 'Perro muy sociable, juguetón y acostumbrado a convivir con personas. Ideal para hogares con patio o paseos diarios. Está desparasitado y listo para adopción.', '2 años', 'mediano', 'Mestizo', 'adoptada', 'ffe550ec628e188c.jpg', '2026-12-10 23:33:42', NULL, NULL),
(18, 2, 9, 'Mia', 'Gata joven, curiosa y muy afectuosa una vez que entra en confianza. Ideal para hogar en interior con rascador y juego diario; desparasitada y lista para adopción.', '9 meses', 'pequeño', 'Carey / Calicó', 'adoptada', '45ad34ddd8bfb807.jpg', '2026-12-10 23:47:11', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

DROP TABLE IF EXISTS `mensajes`;
CREATE TABLE `mensajes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` enum('publicar_mascota','sugerencia','consulta') NOT NULL,
  `asunto` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `estado` enum('nuevo','leido','resuelto') NOT NULL DEFAULT 'nuevo',
  `respuesta` text DEFAULT NULL,
  `respondido_por` int(11) DEFAULT NULL,
  `respondido_en` datetime DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mensajes`
--

INSERT INTO `mensajes` (`id`, `usuario_id`, `tipo`, `asunto`, `mensaje`, `estado`, `respuesta`, `respondido_por`, `respondido_en`, `creado_en`) VALUES
(1, 1, 'publicar_mascota', 'Me gustaría dejar en adopción a mi gatita', 'Es una gatita peque que encontré en las calle, me la lleve a mi departamento, pero no me permiten tener mascotas, no se que edad tiene o su especie en si, pero no quiero que se quede en la calle nuevamente', 'leido', NULL, NULL, NULL, '2026-10-21 12:08:57'),
(2, 4, 'sugerencia', 'Cambios en el area de Mi cuenta', 'En la pantalla de mi cuenta sale doble la información', 'resuelto', 'Muchas Gracias por tu sugerencia, la tomaremos en cuenta', 7, '2026-12-02 01:04:31', '2026-10-21 12:16:48'),
(3, 9, 'sugerencia', 'Gestion de Mascotas', 'Seria bueno tener una forma de gestionar las mascotas, por ejemplo, si se le cambia el nombre porque un tonto se equivoco en el genero, cambiar su imagen etc', 'resuelto', 'Muchas gracias por tu sugerencia, lo tomare en cuenta', 7, '2026-12-09 20:08:03', '2026-12-02 12:33:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mis_mascotas`
--

DROP TABLE IF EXISTS `mis_mascotas`;
CREATE TABLE `mis_mascotas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `raza` varchar(100) DEFAULT NULL,
  `edad` varchar(50) DEFAULT NULL,
  `imagen` varchar(120) DEFAULT NULL COMMENT 'foto propia; si es NULL y es adoptada, se usa la de la ficha',
  `origen` enum('adoptada','propia') NOT NULL DEFAULT 'propia',
  `mascota_id` int(11) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mis_mascotas`
--

INSERT INTO `mis_mascotas` (`id`, `usuario_id`, `categoria_id`, `nombre`, `raza`, `edad`, `imagen`, `origen`, `mascota_id`, `creado_en`) VALUES
(1, 4, 2, 'Luna', 'Mestizo', '2 Años', NULL, 'propia', NULL, '2026-10-21 06:26:46'),
(2, 9, 1, 'Hondlly', 'Salchica', '3 años', NULL, 'propia', NULL, '2026-12-02 10:55:12'),
(3, 10, 1, 'Max', 'Labrador Retriever', '3 años', '1d763bc4cc9b241a.jpg', 'propia', NULL, '2026-12-10 00:07:23'),
(4, 10, 3, 'Copito', 'Cabeza de Leon', '1 año', '398bc64a69d699ea.webp', 'adoptada', 15, '2026-12-10 00:21:53'),
(5, 8, 1, 'Toby', 'Mestizo', '2 años', 'ffe550ec628e188c.jpg', 'adoptada', 17, '2026-12-10 23:42:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expira_en` datetime NOT NULL,
  `usado_en` datetime DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`id`, `usuario_id`, `token_hash`, `expira_en`, `usado_en`, `ip`, `creado_en`) VALUES
(1, 10, '562e6dc4d05cf6b5a93e45ab83ad295c90e7a3d89a5e0342a46bbab529415953', '2026-12-10 00:40:49', '2026-12-09 23:50:11', '::1', '2026-12-09 23:40:49'),
(2, 10, '637f1e34373f73045f55471d32c5f3234e80d50f9bfad7ee813897180514ee3d', '2026-12-10 00:50:45', '2026-12-09 23:51:33', '::1', '2026-12-09 23:50:45'),
(3, 11, 'a4eb47523b67d08188a5bda541f44a864ccb6ea26fb66753260961bce3d54c11', '2026-12-11 01:36:27', '2026-12-11 00:36:34', '::1', '2026-12-11 00:36:27'),
(4, 11, '324590ad066efad2ca905e52af9f9e70fbdb234effbfbd914cf6d6d18e1d82c6', '2026-12-11 01:36:35', '2026-12-11 00:36:48', '::1', '2026-12-11 00:36:35'),
(5, 11, 'a804a0aaf2ca2fcf6e503f3c554fcdd8ca66dd70275be2f36bef0f0260c3308a', '2026-12-11 01:36:48', '2026-12-11 00:37:03', '::1', '2026-12-11 00:36:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('confirmado','entregado','cancelado') NOT NULL DEFAULT 'confirmado',
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `total`, `estado`, `creado_en`) VALUES
(1, 4, 11.00, 'confirmado', '2026-10-21 06:24:52'),
(2, 4, 12.00, 'confirmado', '2026-10-21 06:28:00'),
(3, 9, 71.00, 'confirmado', '2026-12-02 12:26:06'),
(4, 7, 74.00, 'entregado', '2026-12-04 19:29:16'),
(5, 10, 61.75, 'confirmado', '2026-12-10 23:00:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_items`
--

DROP TABLE IF EXISTS `pedido_items`;
CREATE TABLE `pedido_items` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unit` decimal(10,2) NOT NULL
) ;

--
-- Volcado de datos para la tabla `pedido_items`
--

INSERT INTO `pedido_items` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unit`) VALUES
(1, 1, 7, 1, 11.00),
(2, 2, 9, 1, 12.00),
(3, 3, 1, 1, 18.50),
(4, 3, 3, 1, 6.50),
(5, 3, 6, 1, 4.50),
(6, 3, 9, 1, 12.00),
(7, 3, 10, 1, 14.00),
(8, 3, 11, 1, 15.50),
(9, 4, 9, 5, 12.00),
(10, 4, 10, 1, 14.00),
(11, 5, 1, 1, 18.50),
(12, 5, 6, 1, 4.50),
(13, 5, 8, 1, 5.50),
(14, 5, 9, 1, 12.00),
(15, 5, 10, 1, 14.00),
(16, 5, 13, 1, 7.25);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

DROP TABLE IF EXISTS `productos`;
CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `clinica_id` int(11) DEFAULT NULL COMMENT 'si no es NULL: "avalado por la clínica"',
  `categoria_id` int(11) DEFAULT NULL COMMENT 'NULL = para todas las especies',
  `tipo` enum('comida','accesorios','juguetes','higiene','salud') NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen` varchar(120) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0 = retirado de la tienda (no se borra)'
) ;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `clinica_id`, `categoria_id`, `tipo`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `activo`) VALUES
(1, NULL, 1, 'comida', 'Alimento para perro adulto 2 kg', 'Croquetas con pollo y arroz para perros adultos.', 18.50, 23, '5be116a442e565ea.jpg', 1),
(2, NULL, 2, 'comida', 'Alimento para gato adulto 1.5 kg', 'Croquetas con carne para gatos adultos.', 16.00, 30, '391b5fee50bdb547.jpg', 1),
(3, NULL, 1, 'accesorios', 'Collar ajustable', 'Collar de nylon con hebilla de seguridad.', 6.50, 39, '8f60a05fc674ab05.jpg', 1),
(4, NULL, 1, 'accesorios', 'Correa reforzada 1.5 m', 'Correa de nylon con asa acolchada.', 9.00, 35, 'ac46522799b12c4b.jpg', 1),
(5, NULL, 2, 'accesorios', 'Rascador de sisal', 'Poste rascador estable para gatos.', 22.00, 12, '8b94902d82a8e179.jpg', 1),
(6, NULL, NULL, 'juguetes', 'Pelota mordedora de goma', 'Juguete resistente, apto para perros y gatos.', 4.50, 58, 'b95100b69b2be52b.jpg', 1),
(7, NULL, 2, 'higiene', 'Arena sanitaria 5 kg', 'Arena aglomerante con control de olor.', 11.00, 19, '18ddc36b4a16e842.jpg', 1),
(8, NULL, NULL, 'higiene', 'Cepillo suave', 'Cepillo para pelo corto y mediano.', 5.50, 44, '850bf33e7d2188cd.webp', 1),
(9, 1, NULL, 'salud', 'Shampoo hipoalergénico', 'Para pieles sensibles. Recomendado por Huellas Vet.', 12.00, 10, 'd0c78f6f58236f22.jpg', 1),
(10, 1, NULL, 'salud', 'Multivitamínico para mascotas', 'Apoyo nutricional. Consulta a Huellas Vet antes de dar suplementos.', 14.00, 12, '35f6c65a21a839f0.jpg', 1),
(11, 1, 1, 'salud', 'Antiparasitario interno en tabletas', 'Tabletas masticables de amplio espectro para el control y prevencion de parasitos internos en perros adultos. Formula recomendada y respaldada por especialista veterinarios', 15.50, 19, 'c8e1949eb73e765c.jpg', 1),
(12, NULL, 2, 'juguetes', 'Varita con plumas y cascabel', 'Juguete interactivo diseñado para estimular el instinto de caza y mantener activo a tu gato. Cuenta con mango ergonomico resistente, plumas naturales y cascabel sueve', 5.00, 35, 'e475f12443d486c3.jpg', 1),
(13, NULL, 3, 'accesorios', 'Bebedero antigoteo 500 ml', 'Botella dispensadora de agua con boquilla de acero inoxidable y sistema de bola antigoteo. Facil de instalar en cualquier jaula o habitat para conejos, hamsteres y cobayas', 7.25, 17, '39125144e18e9c4a.jpg', 1),
(14, NULL, 3, 'comida', 'Heno Timothy prensado 1 kg', 'Heno seco de alta fibra ideal para conejos, cobayos y chinchillas. Favorece el desgaste dental natural y una digestión saludable.', 11.50, 26, '514583db46a4ce28.jpg', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_clinica`
--

DROP TABLE IF EXISTS `servicios_clinica`;
CREATE TABLE `servicios_clinica` (
  `id` int(11) NOT NULL,
  `clinica_id` int(11) NOT NULL,
  `categoria_id` int(11) DEFAULT NULL COMMENT 'NULL = para todas las especies',
  `tipo` enum('chequeo','vacuna','medicamento') NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `frecuencia` varchar(120) DEFAULT NULL,
  `precio_ref` decimal(10,2) DEFAULT NULL,
  `eliminado_en` datetime DEFAULT NULL,
  `eliminado_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios_clinica`
--

INSERT INTO `servicios_clinica` (`id`, `clinica_id`, `categoria_id`, `tipo`, `nombre`, `descripcion`, `frecuencia`, `precio_ref`, `eliminado_en`, `eliminado_por`) VALUES
(1, 1, NULL, 'chequeo', 'Chequeo general', 'Revisión completa: peso, piel, oídos, dientes, corazón y pulmones.', 'Una vez al año', 25.00, NULL, NULL),
(2, 1, NULL, 'chequeo', 'Control de cachorros y gatitos', 'Seguimiento de crecimiento, desparasitación y plan de vacunas.', 'Cada 3–4 semanas hasta el año', 20.00, NULL, NULL),
(3, 1, NULL, 'chequeo', 'Chequeo senior (7+ años)', 'Revisión ampliada con énfasis en articulaciones, peso y salud dental.', 'Cada 6 meses', 35.00, NULL, NULL),
(4, 1, 1, 'vacuna', 'Esquema de vacunación canina', 'Vacunas básicas y refuerzos para perros según edad.', 'Refuerzo anual', 30.00, NULL, NULL),
(5, 1, 2, 'vacuna', 'Esquema de vacunación felina', 'Vacunas básicas y refuerzos para gatos según edad.', 'Refuerzo anual', 30.00, NULL, NULL),
(6, 1, NULL, 'medicamento', 'Antiparasitario externo', 'Prevención de pulgas y garrapatas. Producto y frecuencia los define el veterinario según peso y edad.', 'Según indicación veterinaria', NULL, NULL, NULL),
(7, 1, NULL, 'medicamento', 'Desparasitante interno', 'Control de parásitos intestinales. Se recomienda tras la consulta.', 'Según indicación veterinaria', NULL, NULL, NULL),
(8, 1, NULL, 'medicamento', 'Suplemento articular', 'Apoyo para mascotas mayores o muy activas. Requiere evaluación previa.', 'Según indicación veterinaria', NULL, NULL, NULL),
(9, 1, 1, 'chequeo', 'Limpieza dental ultrasonica', 'Procedimiento preventivo para la remocion de sarro y placa acteriana mediante ultrasonido. Ayuda a mantener una excelente salud bucal y previene enfermedades periodontales', 'Cada 12 meses', 35.00, NULL, NULL),
(10, 1, 2, 'vacuna', 'Plan de vacunacion y desparasitacion felina (Triple Felina + Rabia)', 'Aplicacion anual de refuerzo para la prevencion de enfermedades virales comunes en felinos (rinotraqueitis, calicivirus,panleucopenia) y rabia, acompañado de su respectiva deparasitacion interna y externa', 'Anual', 28.00, NULL, NULL),
(11, 1, NULL, 'chequeo', 'Cirugia de tejidos blancos (Ej. Esterilizacion - Ovariohisterectomia)', 'Procedimiento quirurgico bajo anestesia inhalada y monitoreo constante de signos vitales (ECG, saturacion y presion arterial). Incluye valoracion prequirurgica basica, protocolo de analgesia y cuidados postoperatorios inmediatos', 'Unica vez', 65.00, NULL, NULL),
(12, 1, 3, 'chequeo', 'Revisión de exóticos y pequeños', 'Evaluación general enfocada en conejos, cobayos y otras mascotas pequeñas. Incluye observación de conducta, condición corporal, pelaje, orejas y orientación sobre hábitat y dieta.', 'Cada 6 meses', 25.00, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

DROP TABLE IF EXISTS `solicitudes`;
CREATE TABLE `solicitudes` (
  `id` int(11) NOT NULL,
  `mascota_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `nombre_solicitante` varchar(100) NOT NULL,
  `email_solicitante` varchar(190) NOT NULL,
  `mensaje` text DEFAULT NULL,
  `estado` enum('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
  `fecha_solicitud` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `solicitudes`
--

INSERT INTO `solicitudes` (`id`, `mascota_id`, `usuario_id`, `nombre_solicitante`, `email_solicitante`, `mensaje`, `estado`, `fecha_solicitud`) VALUES
(1, 1, NULL, 'Carlos Pérez', 'carlos@example.com', 'Quiero adoptar a Rocky, tengo patio grande.', 'aprobada', '2026-09-23 19:10:39'),
(2, 3, NULL, 'Ana Gómez', 'ana@example.com', 'Ya tengo experiencia con perros grandes.', 'aprobada', '2026-09-23 19:10:39'),
(3, 15, 10, 'Yeuri Veras', 'yeuri@gmail.com', 'Hola, actualmente tengo registrado a Max, mi Labrador de 3 años, que es muy tranquilo y educado. Vivo en un apartamento con habitaciones separadas, por lo que Copito tendría su propio espacio cerrado y seguro donde Max no tiene acceso. Tengo experiencia manejando presentaciones graduales y me aseguraré de que Copito esté siempre protegido y libre de estrés', 'aprobada', '2026-12-10 00:18:59'),
(4, 17, 8, 'Yoel Hernandez', 'yoel@gmail.com', 'Hola, vivo en una casa con espacio y tiempo suficiente para darle a Toby sus paseos diarios, juego y atención. Busco un compañero fiel y activo, y cuento con disponibilidad para llevarlo a sus revisiones veterinarias y mantenerlo bien cuidado en familia.', 'aprobada', '2026-12-10 23:40:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','editor','usuario') NOT NULL DEFAULT 'usuario',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `eliminado_en` datetime DEFAULT NULL,
  `eliminado_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_hash`, `rol`, `activo`, `creado_en`, `eliminado_en`, `eliminado_por`) VALUES
(1, 'Yaneyri', 'admin@huellas.com', '$2y$12$NRBUtGWpbvMGVMNc1Nj3kO01prG/9v0.8dcpihXOei71tmG5qHLvC', 'usuario', 1, '2026-09-23 19:00:24', NULL, NULL),
(2, 'María', 'maria@huellas.com', '!invalidada', 'editor', 1, '2026-09-23 19:00:24', NULL, NULL),
(3, 'Juan', 'juan@example.com', '$2y$12$RLtq5vJEKPONmWc5aQgMZOSbMJJWaUggFIS5qfbPb/TjLhppicU36', 'editor', 1, '2026-09-23 21:14:57', NULL, NULL),
(4, 'Yuki', 'hola@gmai.com', '$2y$12$iJ/1N9LFQ6O6BrbPT03tBOUvZX9DRtP1jPDXMjhhjuW/3Jc6WBh9a', 'editor', 1, '2026-09-23 21:44:50', NULL, NULL),
(5, 'Perez', 'perez@example.com', '$2y$10$WA6Zlh9tizZxsxrfvAuKJuNnJ2BFFrqJY6.60bgMS/ONivigMocn2', 'usuario', 1, '2026-09-23 22:32:54', NULL, NULL),
(7, 'Yane', 'yane@gmail.com', '$2y$12$Q.mX5Gis1DfUTYtXY8W0VeXKbVUY9IKbdxVyTg77mtRHQgWfKwS8S', 'admin', 1, '2026-10-21 06:15:54', NULL, NULL),
(8, 'Yoel Hernandez', 'yoel@gmail.com', '$2y$12$kLVu1ogddVSJKvdoSFoyJue1C1tIdDwoJFWxEuK2He4Lnni2UcXxG', 'usuario', 1, '2026-12-02 00:13:00', NULL, NULL),
(9, 'Susana Orias', 'susanaorias@verd.ura', '$2y$12$jrHWXlERt2T/zOzEHvn.Pe4UV0U0hMlX25rD1Ir33mDa3HzfiC5oG', 'editor', 1, '2026-12-02 10:52:37', NULL, NULL),
(10, 'Yeuri Veras', 'yeuri@gmail.com', '$2y$12$x/kWco2xS1jfilE8lc0X9uLCCMRRTnyQOx2VnD/sUskAmiW/khNz.', 'usuario', 1, '2026-12-09 23:31:27', NULL, NULL),
(11, 'Jose Ariel Pereyda Francisco', 'arielpereyda@gmail.com', '$2y$12$RUuYEJH.2LI1tzlfD6uqS.U9obBZwKnSpw7UPJ5EcX0mCar8kHcta', 'admin', 1, '2026-12-11 00:02:11', NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `adopciones`
--
ALTER TABLE `adopciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_adopciones_mascota` (`mascota_id`),
  ADD KEY `fk_adopciones_adoptante` (`adoptante_id`),
  ADD KEY `fk_adopciones_solicitud` (`solicitud_id`);

--
-- Indices de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_auditoria_fecha` (`creado_en`),
  ADD KEY `idx_auditoria_entidad` (`entidad`,`entidad_id`),
  ADD KEY `idx_auditoria_accion` (`accion`),
  ADD KEY `idx_auditoria_ip` (`ip`,`accion`,`creado_en`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categorias_nombre` (`nombre`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_citas_usuario` (`usuario_id`),
  ADD KEY `fk_citas_mascota` (`mi_mascota_id`),
  ADD KEY `fk_citas_servicio` (`servicio_id`);

--
-- Indices de la tabla `clinicas`
--
ALTER TABLE `clinicas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mascotas_estado` (`estado`,`eliminado_en`),
  ADD KEY `idx_mascotas_usuario` (`usuario_id`),
  ADD KEY `fk_mascotas_categoria` (`categoria_id`),
  ADD KEY `fk_mascotas_eliminado_por` (`eliminado_por`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mensajes_estado` (`estado`),
  ADD KEY `fk_mensajes_usuario` (`usuario_id`),
  ADD KEY `fk_mensajes_respondido` (`respondido_por`);

--
-- Indices de la tabla `mis_mascotas`
--
ALTER TABLE `mis_mascotas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mis_mascotas_usuario` (`usuario_id`),
  ADD KEY `fk_mm_categoria` (`categoria_id`),
  ADD KEY `fk_mm_mascota` (`mascota_id`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_password_resets_token` (`token_hash`),
  ADD KEY `idx_password_resets_usuario` (`usuario_id`,`usado_en`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedidos_usuario` (`usuario_id`);

--
-- Indices de la tabla `pedido_items`
--
ALTER TABLE `pedido_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_items_pedido` (`pedido_id`),
  ADD KEY `fk_items_producto` (`producto_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_productos_activo` (`activo`,`tipo`),
  ADD KEY `fk_productos_clinica` (`clinica_id`),
  ADD KEY `fk_productos_categoria` (`categoria_id`);

--
-- Indices de la tabla `servicios_clinica`
--
ALTER TABLE `servicios_clinica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_servicios_eliminado` (`eliminado_en`),
  ADD KEY `fk_servicios_clinica` (`clinica_id`),
  ADD KEY `fk_servicios_categoria` (`categoria_id`),
  ADD KEY `fk_servicios_eliminado_por` (`eliminado_por`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_solicitudes_mascota` (`mascota_id`,`estado`),
  ADD KEY `fk_solicitudes_usuario` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_usuarios_email` (`email`),
  ADD KEY `idx_usuarios_eliminado` (`eliminado_en`),
  ADD KEY `fk_usuarios_eliminado_por` (`eliminado_por`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `adopciones`
--
ALTER TABLE `adopciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `clinicas`
--
ALTER TABLE `clinicas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `mis_mascotas`
--
ALTER TABLE `mis_mascotas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `pedido_items`
--
ALTER TABLE `pedido_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios_clinica`
--
ALTER TABLE `servicios_clinica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `adopciones`
--
ALTER TABLE `adopciones`
  ADD CONSTRAINT `fk_adopciones_adoptante` FOREIGN KEY (`adoptante_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_adopciones_mascota` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`),
  ADD CONSTRAINT `fk_adopciones_solicitud` FOREIGN KEY (`solicitud_id`) REFERENCES `solicitudes` (`id`);

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_citas_mascota` FOREIGN KEY (`mi_mascota_id`) REFERENCES `mis_mascotas` (`id`),
  ADD CONSTRAINT `fk_citas_servicio` FOREIGN KEY (`servicio_id`) REFERENCES `servicios_clinica` (`id`),
  ADD CONSTRAINT `fk_citas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD CONSTRAINT `fk_mascotas_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_mascotas_eliminado_por` FOREIGN KEY (`eliminado_por`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_mascotas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD CONSTRAINT `fk_mensajes_respondido` FOREIGN KEY (`respondido_por`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_mensajes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `mis_mascotas`
--
ALTER TABLE `mis_mascotas`
  ADD CONSTRAINT `fk_mm_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_mm_mascota` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`),
  ADD CONSTRAINT `fk_mm_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `pedido_items`
--
ALTER TABLE `pedido_items`
  ADD CONSTRAINT `fk_items_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `fk_items_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_productos_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id`);

--
-- Filtros para la tabla `servicios_clinica`
--
ALTER TABLE `servicios_clinica`
  ADD CONSTRAINT `fk_servicios_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_servicios_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id`),
  ADD CONSTRAINT `fk_servicios_eliminado_por` FOREIGN KEY (`eliminado_por`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `fk_solicitudes_mascota` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`),
  ADD CONSTRAINT `fk_solicitudes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_eliminado_por` FOREIGN KEY (`eliminado_por`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

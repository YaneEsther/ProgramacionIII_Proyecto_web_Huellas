-- ============================================================================
--  HUELLAS · Base de datos para XAMPP (MariaDB / MySQL)
--  Proyecto Final · Lenguaje de Programación III
--
--  CÓMO IMPORTARLA (XAMPP):
--    1) Abre el Panel de XAMPP y enciende Apache y MySQL.
--    2) Entra a http://localhost/phpmyadmin  ->  pestaña "Importar".
--    3) Elige este archivo (huellas_mysql.sql) y pulsa "Importar".
--       (El propio archivo crea la base de datos `huellas`.)
--
--  ⚠ Este script BORRA y vuelve a crear las tablas de `huellas`.
--    Si ya tienes datos que quieres conservar, haz un respaldo antes.
--
--  REGLA DE NEGOCIO: nada se borra de verdad.
--    · mascotas, usuarios y servicios_clinica usan "borrado lógico"
--      (columnas eliminado_en / eliminado_por).
--    · la tabla `auditoria` guarda quién hizo qué y cuándo; solo el
--      administrador la ve en la web, y la base impide editarla o borrarla.
-- ============================================================================

SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS `huellas` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `huellas`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `password_resets`, `auditoria`, `citas`, `pedido_items`, `pedidos`, `mensajes`, `productos`,
  `servicios_clinica`, `clinicas`, `mis_mascotas`, `adopciones`, `solicitudes`, `mascotas`, `usuarios`, `categorias`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------- categorías
CREATE TABLE `categorias` (
  `id`     INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(60) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categorias_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------ usuarios
CREATE TABLE `usuarios` (
  `id`            INT NOT NULL AUTO_INCREMENT,
  `nombre`        VARCHAR(80)  NOT NULL,
  `email`         VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `rol`           ENUM('admin','editor','usuario') NOT NULL DEFAULT 'usuario',
  `activo`        TINYINT(1) NOT NULL DEFAULT 1,
  `creado_en`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `eliminado_en`  DATETIME NULL DEFAULT NULL,
  `eliminado_por` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_email` (`email`),
  KEY `idx_usuarios_eliminado` (`eliminado_en`),
  CONSTRAINT `fk_usuarios_eliminado_por` FOREIGN KEY (`eliminado_por`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------ mascotas
CREATE TABLE `mascotas` (
  `id`                INT NOT NULL AUTO_INCREMENT,
  `categoria_id`      INT NOT NULL,
  `usuario_id`        INT NOT NULL,
  `nombre`            VARCHAR(100) NOT NULL,
  `descripcion`       TEXT NULL,
  `edad`              VARCHAR(50)  NULL,
  `tamano`            ENUM('pequeño','mediano','grande') NULL,
  `raza`              VARCHAR(100) NULL,
  `estado`            ENUM('disponible','en_proceso','adoptada') NOT NULL DEFAULT 'disponible',
  `imagen`            VARCHAR(120) NULL,
  `fecha_publicacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `eliminado_en`      DATETIME NULL DEFAULT NULL,
  `eliminado_por`     INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_mascotas_estado` (`estado`, `eliminado_en`),
  KEY `idx_mascotas_usuario` (`usuario_id`),
  CONSTRAINT `fk_mascotas_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  CONSTRAINT `fk_mascotas_usuario`   FOREIGN KEY (`usuario_id`)   REFERENCES `usuarios` (`id`),
  CONSTRAINT `fk_mascotas_eliminado_por` FOREIGN KEY (`eliminado_por`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------- solicitudes
CREATE TABLE `solicitudes` (
  `id`                 INT NOT NULL AUTO_INCREMENT,
  `mascota_id`         INT NOT NULL,
  `usuario_id`         INT NULL,
  `nombre_solicitante` VARCHAR(100) NOT NULL,
  `email_solicitante`  VARCHAR(190) NOT NULL,
  `mensaje`            TEXT NULL,
  `estado`             ENUM('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
  `fecha_solicitud`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_solicitudes_mascota` (`mascota_id`, `estado`),
  CONSTRAINT `fk_solicitudes_mascota` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`),
  CONSTRAINT `fk_solicitudes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------- adopciones
-- Historial permanente de adopciones (nunca se borra).
CREATE TABLE `adopciones` (
  `id`               INT NOT NULL AUTO_INCREMENT,
  `mascota_id`       INT NOT NULL,
  `adoptante_id`     INT NULL,
  `adoptante_nombre` VARCHAR(100) NULL,
  `solicitud_id`     INT NULL,
  `fecha_adopcion`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_adopciones_mascota` (`mascota_id`),
  CONSTRAINT `fk_adopciones_mascota`   FOREIGN KEY (`mascota_id`)   REFERENCES `mascotas` (`id`),
  CONSTRAINT `fk_adopciones_adoptante` FOREIGN KEY (`adoptante_id`) REFERENCES `usuarios` (`id`),
  CONSTRAINT `fk_adopciones_solicitud` FOREIGN KEY (`solicitud_id`) REFERENCES `solicitudes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------- mis_mascotas
CREATE TABLE `mis_mascotas` (
  `id`           INT NOT NULL AUTO_INCREMENT,
  `usuario_id`   INT NOT NULL,
  `categoria_id` INT NOT NULL,
  `nombre`       VARCHAR(100) NOT NULL,
  `raza`         VARCHAR(100) NULL,
  `edad`         VARCHAR(50)  NULL,
  `imagen`       VARCHAR(120) NULL COMMENT 'foto propia; si es NULL y es adoptada, se usa la de la ficha',
  `origen`       ENUM('adoptada','propia') NOT NULL DEFAULT 'propia',
  `mascota_id`   INT NULL,
  `creado_en`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_mis_mascotas_usuario` (`usuario_id`),
  CONSTRAINT `fk_mm_usuario`   FOREIGN KEY (`usuario_id`)   REFERENCES `usuarios` (`id`),
  CONSTRAINT `fk_mm_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  CONSTRAINT `fk_mm_mascota`   FOREIGN KEY (`mascota_id`)   REFERENCES `mascotas` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------ clínica
CREATE TABLE `clinicas` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `nombre`      VARCHAR(120) NOT NULL,
  `descripcion` TEXT NULL,
  `direccion`   VARCHAR(200) NULL,
  `telefono`    VARCHAR(40)  NULL,
  `horario`     VARCHAR(120) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `servicios_clinica` (
  `id`            INT NOT NULL AUTO_INCREMENT,
  `clinica_id`    INT NOT NULL,
  `categoria_id`  INT NULL COMMENT 'NULL = para todas las especies',
  `tipo`          ENUM('chequeo','vacuna','medicamento') NOT NULL,
  `nombre`        VARCHAR(120) NOT NULL,
  `descripcion`   TEXT NULL,
  `frecuencia`    VARCHAR(120) NULL,
  `precio_ref`    DECIMAL(10,2) NULL,
  `eliminado_en`  DATETIME NULL DEFAULT NULL,
  `eliminado_por` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_servicios_eliminado` (`eliminado_en`),
  CONSTRAINT `fk_servicios_clinica`   FOREIGN KEY (`clinica_id`)   REFERENCES `clinicas` (`id`),
  CONSTRAINT `fk_servicios_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  CONSTRAINT `fk_servicios_eliminado_por` FOREIGN KEY (`eliminado_por`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------- tienda
CREATE TABLE `productos` (
  `id`           INT NOT NULL AUTO_INCREMENT,
  `clinica_id`   INT NULL COMMENT 'si no es NULL: "avalado por la clínica"',
  `categoria_id` INT NULL COMMENT 'NULL = para todas las especies',
  `tipo`         ENUM('comida','accesorios','juguetes','higiene','salud') NOT NULL,
  `nombre`       VARCHAR(120) NOT NULL,
  `descripcion`  TEXT NULL,
  `precio`       DECIMAL(10,2) NOT NULL,
  `stock`        INT NOT NULL DEFAULT 0,
  `imagen`       VARCHAR(120) NULL,
  `activo`       TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0 = retirado de la tienda (no se borra)',
  PRIMARY KEY (`id`),
  KEY `idx_productos_activo` (`activo`, `tipo`),
  CONSTRAINT `fk_productos_clinica`   FOREIGN KEY (`clinica_id`)   REFERENCES `clinicas` (`id`),
  CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  CONSTRAINT `chk_productos_precio` CHECK (`precio` >= 0),
  CONSTRAINT `chk_productos_stock`  CHECK (`stock` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pedidos` (
  `id`         INT NOT NULL AUTO_INCREMENT,
  `usuario_id` INT NOT NULL,
  `total`      DECIMAL(10,2) NOT NULL,
  `estado`     ENUM('confirmado','entregado','cancelado') NOT NULL DEFAULT 'confirmado',
  `creado_en`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pedidos_usuario` (`usuario_id`),
  CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pedido_items` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `pedido_id`   INT NOT NULL,
  `producto_id` INT NOT NULL,
  `cantidad`    INT NOT NULL,
  `precio_unit` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_items_pedido` (`pedido_id`),
  CONSTRAINT `fk_items_pedido`   FOREIGN KEY (`pedido_id`)   REFERENCES `pedidos` (`id`),
  CONSTRAINT `fk_items_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  CONSTRAINT `chk_items_cantidad` CHECK (`cantidad` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------- citas
CREATE TABLE `citas` (
  `id`            INT NOT NULL AUTO_INCREMENT,
  `usuario_id`    INT NOT NULL,
  `mi_mascota_id` INT NOT NULL,
  `servicio_id`   INT NOT NULL,
  `fecha_cita`    DATE NOT NULL,
  `nota`          VARCHAR(300) NULL,
  `estado`        ENUM('pendiente','confirmada','completada','cancelada') NOT NULL DEFAULT 'pendiente',
  `creado_en`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_citas_usuario` (`usuario_id`),
  CONSTRAINT `fk_citas_usuario`  FOREIGN KEY (`usuario_id`)    REFERENCES `usuarios` (`id`),
  CONSTRAINT `fk_citas_mascota`  FOREIGN KEY (`mi_mascota_id`) REFERENCES `mis_mascotas` (`id`),
  CONSTRAINT `fk_citas_servicio` FOREIGN KEY (`servicio_id`)   REFERENCES `servicios_clinica` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------- mensajes
CREATE TABLE `mensajes` (
  `id`             INT NOT NULL AUTO_INCREMENT,
  `usuario_id`     INT NOT NULL,
  `tipo`           ENUM('publicar_mascota','sugerencia','consulta') NOT NULL,
  `asunto`         VARCHAR(100) NOT NULL,
  `mensaje`        TEXT NOT NULL,
  `estado`         ENUM('nuevo','leido','resuelto') NOT NULL DEFAULT 'nuevo',
  `respuesta`      TEXT NULL,
  `respondido_por` INT NULL,
  `respondido_en`  DATETIME NULL,
  `creado_en`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_mensajes_estado` (`estado`),
  CONSTRAINT `fk_mensajes_usuario`    FOREIGN KEY (`usuario_id`)     REFERENCES `usuarios` (`id`),
  CONSTRAINT `fk_mensajes_respondido` FOREIGN KEY (`respondido_por`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------- recuperación de contraseña
-- Solo se guarda el HASH (sha256) del enlace: quien viera la tabla no podría usarlo.
CREATE TABLE `password_resets` (
  `id`         INT NOT NULL AUTO_INCREMENT,
  `usuario_id` INT NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expira_en`  DATETIME NOT NULL,
  `usado_en`   DATETIME NULL DEFAULT NULL,
  `ip`         VARCHAR(45) NULL,
  `creado_en`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_password_resets_token` (`token_hash`),
  KEY `idx_password_resets_usuario` (`usuario_id`, `usado_en`),
  CONSTRAINT `fk_password_resets_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- auditoría
-- Bitácora de todo lo que se crea, edita, elimina o restaura. Sin claves
-- foráneas a propósito: el registro debe sobrevivir aunque cambie lo demás.
CREATE TABLE `auditoria` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id`     INT NULL,
  `usuario_nombre` VARCHAR(80) NULL COMMENT 'copia del nombre en el momento de la acción',
  `usuario_rol`    VARCHAR(20) NULL,
  `accion`         VARCHAR(30)  NOT NULL COMMENT 'crear, editar, eliminar, restaurar, adopcion, login, ...',
  `entidad`        VARCHAR(30)  NOT NULL COMMENT 'mascota, usuario, producto, servicio, solicitud, pedido, cita, mensaje, sesion',
  `entidad_id`     INT NULL,
  `descripcion`    VARCHAR(255) NOT NULL,
  `datos_antes`    MEDIUMTEXT NULL COMMENT 'JSON: valores anteriores (en eliminar: copia completa del registro)',
  `datos_despues`  MEDIUMTEXT NULL COMMENT 'JSON: valores nuevos',
  `ip`             VARCHAR(45) NULL,
  `creado_en`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_auditoria_fecha` (`creado_en`),
  KEY `idx_auditoria_entidad` (`entidad`, `entidad_id`),
  KEY `idx_auditoria_accion` (`accion`),
  KEY `idx_auditoria_ip` (`ip`, `accion`, `creado_en`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
--  DATOS (migrados desde la base SQLite del proyecto)
-- ============================================================================
SET FOREIGN_KEY_CHECKS = 0;

-- categorias
INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Perros'),
(2, 'Gatos'),
(3, 'Otros');

-- usuarios
INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_hash`, `rol`, `activo`, `creado_en`) VALUES
(1, 'Yaneyri', 'admin@huellas.com', '$2y$12$Y3suZc7FWpeu3TaVD13t0etH4.WSK8ZgCVzY/.HwTFftQCQTX6x/q', 'usuario', 1, '2026-09-23 19:00:24'),
(2, 'María', 'maria@huellas.com', '!invalidada', 'editor', 1, '2026-09-23 19:00:24'),
(3, 'Juan', 'juan@example.com', '$2y$10$sjrQFCeYXm31299QlsuJP.OkFCaDNGd2xXKLOhAZqn.DN6x9pDHDi', 'editor', 1, '2026-09-23 21:14:57'),
(4, 'Yuki', 'hola@gmai.com', '$2y$12$iJ/1N9LFQ6O6BrbPT03tBOUvZX9DRtP1jPDXMjhhjuW/3Jc6WBh9a', 'editor', 1, '2026-09-23 21:44:50'),
(5, 'Perez', 'perez@example.com', '$2y$10$WA6Zlh9tizZxsxrfvAuKJuNnJ2BFFrqJY6.60bgMS/ONivigMocn2', 'usuario', 1, '2026-09-23 22:32:54'),
(7, 'Yane', 'yane@gmail.com', '$2y$12$Q.mX5Gis1DfUTYtXY8W0VeXKbVUY9IKbdxVyTg77mtRHQgWfKwS8S', 'admin', 1, '2026-10-21 06:15:54');

-- mascotas
INSERT INTO `mascotas` (`id`, `categoria_id`, `usuario_id`, `nombre`, `descripcion`, `edad`, `tamano`, `raza`, `estado`, `imagen`, `fecha_publicacion`) VALUES
(1, 1, 2, 'Rocky', 'Muy juguetón y cariñoso.', '2 años', 'mediano', 'Mestizo', 'disponible', '4cce14d6ced9430a.jpg', '2026-09-23 19:09:28'),
(2, 1, 2, 'Luna', 'Tranquila, ideal para apartamento.', '1 año', 'pequeño', 'Chihuahua', 'disponible', 'b4e57c06f92deee6.jpg', '2026-09-23 19:09:28'),
(3, 1, 1, 'Max', 'Guardián y activo.', '3 años', 'grande', 'Pastor Alemán', 'en_proceso', 'fa4e0c747c4ab264.jpg', '2026-09-23 19:09:28'),
(5, 2, 2, 'Mimi', 'Independiente y curiosa.', '1 año', 'pequeño', 'Mestizo', 'disponible', 'd4553ec0490291ff.jpg', '2026-09-23 19:09:28'),
(6, 2, 1, 'Simba', 'Muy dormilón.', '4 años', 'mediano', 'Persa', 'adoptada', 'simba.jpg', '2026-09-23 19:09:28'),
(7, 2, 2, 'Nala', 'Sociable con otros gatos.', '2 años', 'mediano', 'Mestizo', 'disponible', 'ba910d0ec2b73db9.jpg', '2026-09-23 19:09:28'),
(8, 2, 2, 'Salem', 'Necesita cuidados especiales.', '6 años', 'mediano', 'Mestizo', 'en_proceso', '60a210e013fa74af.jpg', '2026-09-23 19:09:28'),
(9, 3, 1, 'Coco', 'Conejo muy dócil.', '1 año', 'pequeño', 'Conejo', 'disponible', '7c6d06ee40fa153e.jpg', '2026-09-23 19:09:28'),
(10, 3, 2, 'Pepe', 'Loro que ya sabe hablar.', '3 años', 'pequeño', 'Loro', 'disponible', '84cbd75fdc493209.jpg', '2026-09-23 19:09:28'),
(11, 1, 3, 'Kisaky', 'Es un perrito tierno y juguetón, ya esta vacunado.', '2 Años', 'pequeño', 'Mestizo', 'disponible', 'af547d8be67e141a.jpg', '2026-09-23 22:28:29'),
(12, 1, 4, 'Yuki', 'Es muy activa y le gusta jugar, pero le cuesta entrar en confianza al principio', '2', 'grande', 'Husky siberiano', 'disponible', '066f4b8072b5fdb1.jpg', '2026-10-21 06:45:14');

-- solicitudes
INSERT INTO `solicitudes` (`id`, `mascota_id`, `nombre_solicitante`, `email_solicitante`, `mensaje`, `estado`, `fecha_solicitud`, `usuario_id`) VALUES
(1, 1, 'Carlos Pérez', 'carlos@example.com', 'Quiero adoptar a Rocky, tengo patio grande.', 'pendiente', '2026-09-23 19:10:39', NULL),
(2, 3, 'Ana Gómez', 'ana@example.com', 'Ya tengo experiencia con perros grandes.', 'aprobada', '2026-09-23 19:10:39', NULL);

-- adopciones
INSERT INTO `adopciones` (`id`, `mascota_id`, `adoptante_id`, `adoptante_nombre`, `solicitud_id`, `fecha_adopcion`) VALUES
(1, 6, NULL, NULL, NULL, '2026-09-23 19:09:28');

-- mis_mascotas
INSERT INTO `mis_mascotas` (`id`, `usuario_id`, `categoria_id`, `nombre`, `raza`, `edad`, `origen`, `mascota_id`, `creado_en`) VALUES
(1, 4, 2, 'Luna', 'Mestizo', '2 Años', 'propia', NULL, '2026-10-21 06:26:46');

-- clinicas
INSERT INTO `clinicas` (`id`, `nombre`, `descripcion`, `direccion`, `telefono`, `horario`) VALUES
(1, 'Huellas Vet (clínica ficticia)', 'Clínica veterinaria aliada de Huellas. Esta clínica es imaginaria y se usa solo con fines académicos.', 'Calle Ejemplo #123, Ciudad Ejemplo', '809-000-0000', 'Lun–Sáb 8:00 a.m. – 6:00 p.m.');

-- servicios_clinica
INSERT INTO `servicios_clinica` (`id`, `clinica_id`, `categoria_id`, `tipo`, `nombre`, `descripcion`, `frecuencia`, `precio_ref`) VALUES
(1, 1, NULL, 'chequeo', 'Chequeo general', 'Revisión completa: peso, piel, oídos, dientes, corazón y pulmones.', 'Una vez al año', 25.0),
(2, 1, NULL, 'chequeo', 'Control de cachorros y gatitos', 'Seguimiento de crecimiento, desparasitación y plan de vacunas.', 'Cada 3–4 semanas hasta el año', 20.0),
(3, 1, NULL, 'chequeo', 'Chequeo senior (7+ años)', 'Revisión ampliada con énfasis en articulaciones, peso y salud dental.', 'Cada 6 meses', 35.0),
(4, 1, 1, 'vacuna', 'Esquema de vacunación canina', 'Vacunas básicas y refuerzos para perros según edad.', 'Refuerzo anual', 30.0),
(5, 1, 2, 'vacuna', 'Esquema de vacunación felina', 'Vacunas básicas y refuerzos para gatos según edad.', 'Refuerzo anual', 30.0),
(6, 1, NULL, 'medicamento', 'Antiparasitario externo', 'Prevención de pulgas y garrapatas. Producto y frecuencia los define el veterinario según peso y edad.', 'Según indicación veterinaria', NULL),
(7, 1, NULL, 'medicamento', 'Desparasitante interno', 'Control de parásitos intestinales. Se recomienda tras la consulta.', 'Según indicación veterinaria', NULL),
(8, 1, NULL, 'medicamento', 'Suplemento articular', 'Apoyo para mascotas mayores o muy activas. Requiere evaluación previa.', 'Según indicación veterinaria', NULL);

-- productos
INSERT INTO `productos` (`id`, `clinica_id`, `categoria_id`, `tipo`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `activo`) VALUES
(1, NULL, 1, 'comida', 'Alimento para perro adulto 2 kg', 'Croquetas con pollo y arroz para perros adultos.', 18.5, 25, NULL, 1),
(2, NULL, 2, 'comida', 'Alimento para gato adulto 1.5 kg', 'Croquetas con salmón para gatos adultos.', 16.0, 30, NULL, 1),
(3, NULL, 1, 'accesorios', 'Collar ajustable', 'Collar de nylon con hebilla de seguridad.', 6.5, 40, NULL, 1),
(4, NULL, 1, 'accesorios', 'Correa reforzada 1.5 m', 'Correa de nylon con asa acolchada.', 9.0, 35, NULL, 1),
(5, NULL, 2, 'accesorios', 'Rascador de sisal', 'Poste rascador estable para gatos.', 22.0, 12, NULL, 1),
(6, NULL, NULL, 'juguetes', 'Pelota mordedora de goma', 'Juguete resistente, apto para perros y gatos.', 4.5, 60, NULL, 1),
(7, NULL, 2, 'higiene', 'Arena sanitaria 5 kg', 'Arena aglomerante con control de olor.', 11.0, 19, NULL, 1),
(8, NULL, NULL, 'higiene', 'Cepillo suave', 'Cepillo para pelo corto y mediano.', 5.5, 45, NULL, 1),
(9, 1, NULL, 'salud', 'Shampoo hipoalergénico', 'Para pieles sensibles. Recomendado por Huellas Vet.', 12.0, 17, NULL, 1),
(10, 1, NULL, 'salud', 'Multivitamínico para mascotas', 'Apoyo nutricional. Consulta a Huellas Vet antes de dar suplementos.', 14.0, 15, NULL, 1);

-- pedidos
INSERT INTO `pedidos` (`id`, `usuario_id`, `total`, `estado`, `creado_en`) VALUES
(1, 4, 11.0, 'confirmado', '2026-10-21 06:24:52'),
(2, 4, 12.0, 'confirmado', '2026-10-21 06:28:00');

-- pedido_items
INSERT INTO `pedido_items` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unit`) VALUES
(1, 1, 7, 1, 11.0),
(2, 2, 9, 1, 12.0);

-- citas
INSERT INTO `citas` (`id`, `usuario_id`, `mi_mascota_id`, `servicio_id`, `fecha_cita`, `nota`, `estado`, `creado_en`) VALUES
(1, 4, 1, 5, '2026-10-30', '', 'pendiente', '2026-10-21 06:27:35'),
(2, 4, 1, 1, '2026-10-30', '', 'pendiente', '2026-10-21 06:27:47');

-- mensajes
INSERT INTO `mensajes` (`id`, `usuario_id`, `tipo`, `asunto`, `mensaje`, `estado`, `respuesta`, `respondido_por`, `respondido_en`, `creado_en`) VALUES
(1, 1, 'publicar_mascota', 'Me gustaría dejar en adopción a mi gatita', 'Es una gatita peque que encontré en las calle, me la lleve a mi departamento, pero no me permiten tener mascotas, no se que edad tiene o su especie en si, pero no quiero que se quede en la calle nuevamente', 'nuevo', NULL, NULL, NULL, '2026-10-21 12:08:57'),
(2, 4, 'sugerencia', 'Cambios en el area de Mi cuenta', 'En la pantalla de mi cuenta sale doble la información', 'nuevo', NULL, NULL, NULL, '2026-10-21 12:16:48');

INSERT INTO `auditoria` (`accion`, `entidad`, `descripcion`, `datos_despues`)
VALUES ('sistema', 'sistema', 'Base de datos creada e importada en MariaDB/MySQL (migración desde SQLite).', NULL);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
--  La auditoría es de solo agregar: ni la web ni un UPDATE/DELETE accidental
--  pueden alterarla. (Déjalo al final del archivo.)
-- ============================================================================
CREATE TRIGGER `auditoria_no_update` BEFORE UPDATE ON `auditoria`
  FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La auditoria es de solo lectura: no se puede modificar.';
CREATE TRIGGER `auditoria_no_delete` BEFORE DELETE ON `auditoria`
  FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La auditoria es de solo lectura: no se puede borrar.';

-- ----------------------------------------------------------------------------
--  OPCIONAL (más seguro): usar un usuario propio en lugar de root.
--  Ejecútalo en phpMyAdmin > SQL y luego cambia usuario/clave en
--  app/config/config.php
--
--    CREATE USER 'huellas_app'@'localhost' IDENTIFIED BY 'cambia_esta_clave';
--    GRANT SELECT, INSERT, UPDATE, DELETE ON huellas.* TO 'huellas_app'@'localhost';
--    REVOKE UPDATE, DELETE ON huellas.auditoria FROM 'huellas_app'@'localhost';
--    FLUSH PRIVILEGES;
-- ----------------------------------------------------------------------------

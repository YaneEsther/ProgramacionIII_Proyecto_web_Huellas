-- ============================================================================
--  HUELLAS · Actualización v4  (para quien YA importó huellas_mysql.sql antes)
--  No borra nada: solo agrega lo nuevo.
--    1) mis_mascotas.imagen  -> foto de las mascotas personales
--    2) password_resets      -> recuperación de contraseña
--
--  Cómo usarla: phpMyAdmin > base `huellas` > pestaña SQL > pegar todo > Continuar.
--  (Con MariaDB, que es la que trae XAMPP, se puede ejecutar más de una vez sin problema.
--   En MySQL puro hay que quitar "IF NOT EXISTS" de la línea ALTER y ejecutarla una sola vez.)
--  Si prefieres empezar de cero, vuelve a importar huellas_mysql.sql completo (borra los datos).
-- ============================================================================
USE `huellas`;

ALTER TABLE `mis_mascotas`
  ADD COLUMN IF NOT EXISTS `imagen` VARCHAR(120) NULL COMMENT 'foto propia; si es NULL y es adoptada, se usa la de la ficha' AFTER `edad`;

CREATE TABLE IF NOT EXISTS `password_resets` (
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

-- 3) Mascotas ya adoptadas con cuenta: si el adoptante todavía no las tiene en "Mis mascotas", se agregan
--    (las adopciones nuevas ya lo hacen solas). Se puede ejecutar varias veces: no duplica.
INSERT INTO `mis_mascotas` (`usuario_id`, `categoria_id`, `nombre`, `raza`, `edad`, `imagen`, `origen`, `mascota_id`)
SELECT a.`adoptante_id`, m.`categoria_id`, m.`nombre`, m.`raza`, m.`edad`, m.`imagen`, 'adoptada', m.`id`
FROM `adopciones` a
JOIN `mascotas` m ON m.`id` = a.`mascota_id`
WHERE a.`adoptante_id` IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `mis_mascotas` mm WHERE mm.`usuario_id` = a.`adoptante_id` AND mm.`mascota_id` = a.`mascota_id`);

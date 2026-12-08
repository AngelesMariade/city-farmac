CREATE DATABASE IF NOT EXISTS `city_farmac` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `city_farmac`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `comentarios`;
DROP TABLE IF EXISTS `productos`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `marcas`;
DROP TABLE IF EXISTS `perfil_seccion`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `perfiles`;
DROP TABLE IF EXISTS `secciones`;
DROP TABLE IF EXISTS `areas_contacto`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabla Categorías (autorrelación)
CREATE TABLE `categorias` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `categoria_padre_id` INT DEFAULT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT `fk_categorias_padre`
    FOREIGN KEY (`categoria_padre_id`) REFERENCES `categorias`(`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla Marcas
CREATE TABLE `marcas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL UNIQUE,
  `activo` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla Productos
CREATE TABLE `productos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(255) NOT NULL,
  `descripcion` TEXT,
  `modelo` VARCHAR(100),
  `precio` DECIMAL(10,2) NOT NULL,
  `imagen` VARCHAR(255) DEFAULT 'default.jpg',
  `destacado` TINYINT(1) NOT NULL DEFAULT 0,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `categoria_id` INT NOT NULL,
  `marca_id` INT NOT NULL,
  CONSTRAINT `fk_productos_categoria`
    FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_productos_marca`
    FOREIGN KEY (`marca_id`) REFERENCES `marcas`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla Comentarios
CREATE TABLE `comentarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `producto_id` INT NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `comentario` TEXT NOT NULL,
  `ranking` TINYINT NOT NULL CHECK (ranking BETWEEN 1 AND 5),
  `ip` VARCHAR(45) NOT NULL,
  `aprobado` TINYINT(1) NOT NULL DEFAULT 0,
  `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_comentarios_producto`
    FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla Perfiles
CREATE TABLE `perfiles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL UNIQUE,
  `activo` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabla Secciones del Panel
CREATE TABLE `secciones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `clave` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabla Intermedia Perfil <-> Sección
CREATE TABLE `perfil_seccion` (
  `perfil_id` INT NOT NULL,
  `seccion_id` INT NOT NULL,
  PRIMARY KEY (`perfil_id`, `seccion_id`),
  CONSTRAINT `fk_perfil_seccion_perfil`
    FOREIGN KEY (`perfil_id`) REFERENCES `perfiles`(`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_perfil_seccion_seccion`
    FOREIGN KEY (`seccion_id`) REFERENCES `secciones`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabla Usuarios
CREATE TABLE `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `perfil_id` INT DEFAULT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT `fk_usuarios_perfil`
    FOREIGN KEY (`perfil_id`) REFERENCES `perfiles`(`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabla Áreas de Contacto (opcional si se gestionan/leen desde BD)
CREATE TABLE `areas_contacto` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(120) NOT NULL UNIQUE,
  `email` VARCHAR(150) NOT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- SEEDERS / DATOS DE PRUEBA

-- 10 Marcas
INSERT INTO `marcas` (`id`, `nombre`, `activo`) VALUES
(1, 'Dermaglos', 1),
(2, 'Ciel', 1),
(3, 'Nivea', 1),
(4, 'Elvive', 1),
(5, 'Dove', 1);

-- 3 Categorías Padre y 6 Subcategorías (2 cada una)
INSERT INTO `categorias` (`id`, `nombre`, `categoria_padre_id`, `activo`) VALUES
(1, 'Cuidado de la Piel', NULL, 1),
(2, 'Perfumería y Fragancias', NULL, 1),
(3, 'Cuidado Capilar', NULL, 1),
(4, 'Facial', 1, 1),
(5, 'Corporal', 1, 1),
(6, 'Perfumes Importados', 2, 1),
(7, 'Body Splash', 2, 1),
(8, 'Shampoos', 3, 1),
(9, 'Tratamientos', 3, 1);

-- 20 Productos (algunos destacados, algunos inactivos)
INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `modelo`, `precio`, `imagen`, `destacado`, `activo`, `categoria_id`, `marca_id`) VALUES
(1, 'Crema Facial Dermaglos Ultra Hidratacion', 'Hidrata en profundidad por 24 h y previene los primeros signos del envejecimiento.', 'Ultra Hidratacion 50g', 25580.00, 'cremafacial.jpg', 1, 1, 4, 1),
(2, 'Protector Solar SPF 50 Emulsion', 'Hidrata y nutre la piel. Ideal para pieles sensibles.', 'Emulsion 250ml', 24960.00, 'protectorsolar.jpg', 1, 1, 5, 1),
(3, 'Perfume Ciel Love x 30ml', 'Aroma dulce y delicado con notas florales.', 'Femenino 30ml', 26400.00, 'perfume.jpg', 1, 1, 6, 2),
(4, 'Crema Corporal Reafirmante NIVEA Q10', 'Fórmula que reafirma visiblemente la piel en 7 días.', 'Q10 Pura 250ml', 15000.00, 'nivea.jpg', 1, 1, 5, 3),
(5, 'Shampoo Elvive Reparacion Total Keratin', 'Repara, fortalece y protege la fibra capilar.', 'Total Repair 200ml', 8800.00, 'elvivekeratin.jpg', 1, 1, 8, 4),
(6, 'Jabon Liquido Corporal Baby Dove', 'Delicada limpieza que ayuda a reponer los nutrientes esenciales.', 'Humectacion 200ml', 6700.00, 'jabonliquido.jpg', 0, 1, 5, 5),
(7, 'Serum Facial Dermaglos Acido Hialuronico', 'Previene arrugas y aporta firmeza a la piel.', 'Serum 30ml', 28900.00, 'cremafacial.jpg', 1, 1, 4, 1),
(8, 'Ciel Rose Body Splash', 'Fragancia refrescante para usar todos los días.', 'Splash 200ml', 12300.00, 'cielbodysplash.jpg', 0, 1, 7, 2),
(9, 'Nivea Milk Nutritiva Corporal', 'Humectación profunda para piel extra seca.', 'Milk 400ml', 18500.00, 'niveamilk.jpg', 0, 1, 5, 3),
(10, 'Acondicionador Elvive Reparacion Total', 'Complemento ideal para nutrición capilar.', 'Total Repair 200ml', 8800.00, 'elvivekeratin.jpg', 0, 1, 8, 4),
(11, 'Jabón en Barra Dove Original', 'Con 1/4 de crema humectante.', 'Barra 90g', 3200.00, 'jabondove.jpg', 0, 1, 5, 5),
(12, 'Dermaglos Gel de Limpieza Facial', 'Limpia en profundidad sin resecar la piel.', 'Gel 150ml', 19400.00, 'cremafacial.jpg', 1, 1, 4, 1),
(13, 'Perfume Ciel Crystal EDP', 'Elegante y sofisticado.', 'EDP 50ml', 31000.00, 'cielcrystal.jpg', 1, 1, 6, 2),
(14, 'Nivea Sun Protector Solar FPS 30', 'Protección inmediata contra rayos UVA/UVB.', 'Sun 200ml', 21500.00, 'niveasolar.jpg', 0, 1, 5, 3),
(15, 'Tratamiento Capilar Elvive Oleo Extraordinario', 'Nutrición universal para cabellos secos.', 'Oleo 100ml', 16200.00, 'elviveoleo.jpg', 1, 1, 9, 4),
(16, 'Dove Desodorante Roll On Original', '48 horas de protección y cuidado.', 'Roll On 50ml', 4500.00, 'dovedesodorante.jpg', 0, 1, 5, 5),
(17, 'Dermaglos Crema Manos y Uñas', 'Repara la sequedad en manos agrietadas.', 'Crema 50g', 9800.00, 'dermaglosmanos.jpg', 0, 1, 5, 1),
(18, 'Ciel Nuit Perfume Concentrado (Inactivo)', 'Fragancia nocturna intensa.', 'EDP 30ml', 27000.00, 'ciel nuit.jpg', 0, 0, 6, 2),
(19, 'Nivea Soft Crema Multipropósito (Inactiva)', 'Hidratación refrescante para cara, cuerpo y manos.', 'Soft 100ml', 11000.00, 'nivea soft.jpg', 0, 0, 4, 3),
(20, 'Máscara Capilar Elvive Keratin (Inactiva)', 'Tratamiento intensivo de reparación.', 'Máscara 300g', 14500.00, 'elvivekeratin.jpg', 0, 0, 9, 4);

-- 30 Comentarios (Aprobados y Pendientes)
INSERT INTO `comentarios` (`producto_id`, `email`, `comentario`, `ranking`, `ip`, `aprobado`, `fecha_creacion`) VALUES
(1, 'maria@gmail.com', 'Excelente crema, la uso todas las noches.', 5, '127.0.0.1', 1, '2026-10-01 10:00:00'),
(1, 'juan@hotmail.com', 'Muy liviana y absorbe rápido.', 4, '127.0.0.1', 1, '2026-10-02 11:30:00'),
(1, 'sofia@yahoo.com', 'Me sirvió mucho para la piel seca.', 5, '127.0.0.1', 1, '2026-10-03 14:20:00'),
(1, 'pedro@gmail.com', 'Esperaba más humectación.', 3, '127.0.0.1', 0, '2026-10-04 16:15:00'),
(2, 'lucia@gmail.com', 'El mejor protector solar, no te deja la piel blanca.', 5, '127.0.0.1', 1, '2026-10-05 09:10:00'),
(2, 'carla@gmail.com', 'Buena textura y no grasoso.', 4, '127.0.0.1', 1, '2026-10-06 12:40:00'),
(2, 'marcos@outlook.com', 'Excelente relación precio calidad.', 5, '127.0.0.1', 0, '2026-10-07 18:00:00'),
(3, 'analia@gmail.com', 'Aroma riquísimo, dura varias horas.', 5, '127.0.0.1', 1, '2026-10-08 20:10:00'),
(3, 'florencia@gmail.com', 'Muy dulce para mi gusto.', 3, '127.0.0.1', 1, '2026-10-09 15:30:00'),
(3, 'daniela@gmail.com', 'Pendiente de moderación.', 4, '127.0.0.1', 0, '2026-10-10 11:00:00'),
(4, 'roberto@gmail.com', 'Nivea nunca falla, deja la piel suave.', 4, '127.0.0.1', 1, '2026-10-11 10:00:00'),
(4, 'gaston@gmail.com', 'Reafirma bastante con uso diario.', 5, '127.0.0.1', 1, '2026-10-12 13:00:00'),
(5, 'romina@gmail.com', 'Deja el pelo súper brilloso.', 5, '127.0.0.1', 1, '2026-10-13 17:00:00'),
(5, 'esteban@gmail.com', 'Buen shampoo para el día a día.', 4, '127.0.0.1', 1, '2026-10-14 09:30:00'),
(6, 'camila@gmail.com', 'Muy suave para la piel del bebé.', 5, '127.0.0.1', 1, '2026-10-15 14:00:00'),
(7, 'agustina@gmail.com', 'El serum es mágico, se nota el cambio.', 5, '127.0.0.1', 1, '2026-10-16 19:20:00'),
(7, 'valeria@gmail.com', 'Pendiente de revisión.', 4, '127.0.0.1', 0, '2026-10-17 08:45:00'),
(8, 'lorena@gmail.com', 'Ideal para llevar en la cartera.', 4, '127.0.0.1', 1, '2026-10-18 12:15:00'),
(9, 'diego@gmail.com', 'Muy buena crema corporal.', 5, '127.0.0.1', 1, '2026-10-19 16:50:00'),
(10, 'patricia@gmail.com', 'Desenreda súper bien.', 4, '127.0.0.1', 1, '2026-10-20 18:30:00'),
(11, 'fernando@gmail.com', 'Clásico infaltable.', 5, '127.0.0.1', 1, '2026-10-21 21:00:00'),
(12, 'sabrina@gmail.com', 'Limpia la cara sin dejarla tirante.', 5, '127.0.0.1', 1, '2026-10-22 10:10:00'),
(13, 'victoria@gmail.com', 'Un perfume hermoso.', 5, '127.0.0.1', 1, '2026-10-23 11:20:00'),
(14, 'matias@gmail.com', 'Protege bien del sol.', 4, '127.0.0.1', 1, '2026-10-24 15:40:00'),
(15, 'natalia@gmail.com', 'El óleo te deja las puntas sanas.', 5, '127.0.0.1', 1, '2026-10-25 17:10:00'),
(16, 'javier@gmail.com', 'Buen desodorante.', 4, '127.0.0.1', 0, '2026-10-26 19:00:00'),
(17, 'paula@gmail.com', 'Mantiene mis manos suaves.', 5, '127.0.0.1', 1, '2026-10-27 08:30:00'),
(1, 'tomas@gmail.com', 'Comentario pendiente 1.', 4, '127.0.0.1', 0, '2026-10-28 09:00:00'),
(2, 'micaela@gmail.com', 'Comentario pendiente 2.', 5, '127.0.0.1', 0, '2026-10-29 10:00:00'),
(3, 'gonzalo@gmail.com', 'Comentario pendiente 3.', 3, '127.0.0.1', 0, '2026-10-30 11:00:00');

-- SEEDERS INSTANCIA 3

INSERT INTO `perfiles` (`id`, `nombre`, `activo`) VALUES
(1, 'Administrador', 1),
(2, 'Moderador', 1);

INSERT INTO `secciones` (`id`, `nombre`, `clave`) VALUES
(1, 'Productos', 'productos'),
(2, 'Categorías', 'categorias'),
(3, 'Marcas', 'marcas'),
(4, 'Comentarios', 'comentarios'),
(5, 'Usuarios', 'usuarios'),
(6, 'Perfiles', 'perfiles');

-- Administrador: acceso a todas las secciones
INSERT INTO `perfil_seccion` (`perfil_id`, `seccion_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6);

-- Moderador: solo comentarios
INSERT INTO `perfil_seccion` (`perfil_id`, `seccion_id`) VALUES
(2, 4);

-- Usuarios de prueba (contraseña de ejemplo: Admin1234! y Moder1234! — reemplazá los hashes generados con password_hash(..., PASSWORD_BCRYPT) en tu entorno)

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `perfil_id`, `activo`) VALUES
(1, 'Admin City Farmac', 'admin@cityfarmac.com', '$2y$10$dSI93SLf27Tee2ZilKeEyuciKsW1RY2.xqIp7M1al4Tc8hYvp.OtS', 1, 1),
(2, 'Moderador Comentarios', 'moderador@cityfarmac.com', '$2y$10$tC010gnz2U27rqAvHWzQCOIegDp8.JP1bEz/K1BnR34Ag3SGCI/Cy', 2, 1);

INSERT INTO `areas_contacto` (`id`, `nombre`, `email`, `activo`) VALUES
(1, 'Atención al Cliente', 'atencion@cityfarmac.com', 1),
(2, 'Ventas y Pedidos', 'ventas@cityfarmac.com', 1),
(3, 'Perfumería y Cosmética', 'perfumeria@cityfarmac.com', 1),
(4, 'Farmacia y Obras Sociales', 'farmacia@cityfarmac.com', 1),
(5, 'Recursos Humanos', 'rrhh@cityfarmac.com', 1);
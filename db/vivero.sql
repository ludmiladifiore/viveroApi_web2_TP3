-- Base de datos: `vivero`
-- La base se crea sola desde app/model/Model.php; este script crea las tablas y carga los datos iniciales.

CREATE TABLE `tienda` (
  `id_tienda` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_tienda`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `planta` (
  `id_planta` int(11) NOT NULL AUTO_INCREMENT,
  `id_tienda` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_planta`),
  KEY `PLANTA_TIENDA` (`id_tienda`),
  CONSTRAINT `PLANTA_TIENDA` FOREIGN KEY (`id_tienda`) REFERENCES `tienda` (`id_tienda`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(150) NOT NULL,
  `role` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tienda` (`id_tienda`, `nombre`, `direccion`, `email`, `telefono`) VALUES
(1, 'Mora', 'Cuenca 226', 'mora.cuenca@gmail.com', '11222113'),
(2, 'Plantas Sanas', 'Moron 432', 'plantas.sanas@gmail.com', '11982374'),
(3, 'Domingo', 'Domingo 777', 'domingo.tienda@gmail.com', '11663542');

INSERT INTO `planta` (`id_planta`, `id_tienda`, `nombre`, `tipo`, `descripcion`, `precio`, `stock`) VALUES
(6, 1, 'Sansevieria', 'interior', 'La planta más fácil del mundo. Ideal si querés algo verde pero no tenés tiempo ni experiencia. Tolera ambientes secos, poca luz y se riega muy de vez en cuando. Es fuerte, longeva y se mantiene impecable.', 9900.00, 3),
(7, 1, 'Potus chico', 'interior', 'Fácil, resistente y agradecido. El Potus chico es de las plantas más fáciles de mantener. Se adapta, crece parejo y se mantiene verde todo el año con cuidados simples.', 5000.00, 2),
(8, 1, 'Jazmín chino', 'exterior', 'Un clásico versátil. Ideal para cubrir paredes, pérgolas, rejas o alambrados. También va muy bien en macetas con tutor. Decora, perfuma y da privacidad.', 20000.00, 2),
(9, 1, 'Yucca', 'exterior', 'Es una planta escultural. Su tronco leñoso y firme, junto con hojas de color verde intenso, le dan una estética seca, moderna y con mucha personalidad.', 25000.00, 2),
(10, 2, 'Palmera Seafortia', 'exterior', 'La Seafortia es esa palmera que ponés y el lugar deja de verse pelado. Tiene hojas largas tipo pluma, bien verdes, que dan movimiento y altura sin cargar el ambiente.', 23000.00, 1),
(11, 2, 'Raphis excelsa', 'exterior', 'Para los que no quieren complicarse. No exige experiencia ni atención constante. Con luz natural y un riego moderado, está lista para quedarse años.', 15000.00, 2),
(13, 2, 'Dracaena', 'exterior', 'Aguanta sol, viento y diferentes tipos de suelo. Es una planta fuerte, de buen crecimiento y fácil de mantener, ideal para exteriores.', 12000.00, 2),
(14, 3, 'Ficus Pandurata', 'interior', 'No hace falta saber de plantas. Si tiene buena luz y lo regás con criterio, responde bien. Crece compacto, elegante y firme.', 9900.00, 2),
(15, 3, 'Potus colgante', 'interior', 'Fácil de cuidar, para todos los niveles. Con luz indirecta y riego moderado, se mantiene sana y con un color intenso todo el año.', 5000.00, 2),
(16, 3, 'Lavanda', 'exterior', 'Es la planta ideal para quienes buscan un oasis de calma en balcones, terrazas o jardines. Resistente y valorada por sus propiedades aromáticas.', 30000.00, 1);

-- Usuario de prueba: webadmin / admin (la contraseña se guarda hasheada con bcrypt)
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'webadmin', '$2y$10$xiCcnHQg2I8whsTbQ7NUU.UsTI9E4a/kRANaHfl5/ohXi2T5CnNSu', 'administrador');

-- ============================================================
--  LICORERIA EL BARRIL  –  Base de Datos
--  Compatible con phpMyAdmin / MySQL 5.7+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `licoreria_db`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `licoreria_db`;

-- ──────────────────────────────────────────
--  TABLA: usuarios
-- ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id`               INT          NOT NULL AUTO_INCREMENT,
  `nombre`           VARCHAR(120) NOT NULL,
  `correo`           VARCHAR(180) NOT NULL UNIQUE,
  `contrasena`       VARCHAR(255) NOT NULL,
  `fecha_nacimiento` DATE         NOT NULL,
  `tarjeta_bancaria` VARCHAR(19)  DEFAULT NULL COMMENT 'Últimos 4 dígitos o número completo cifrado',
  `direccion_postal` TEXT         DEFAULT NULL,
  `rol`              ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  `creado_en`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- ──────────────────────────────────────────
--  TABLA: categorias
-- ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `categorias` (
  `id`     INT         NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(80) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `categorias` (`id`, `nombre`) VALUES
  (1, 'Whiskey'),
  (2, 'Tequila'),
  (3, 'Vodka'),
  (4, 'Ron'),
  (5, 'Gin'),
  (6, 'Vino'),
  (7, 'Cerveza'),
  (8, 'Brandy / Cognac');

-- ──────────────────────────────────────────
--  TABLA: productos
-- ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `productos` (
  `id`            INT            NOT NULL AUTO_INCREMENT,
  `nombre`        VARCHAR(160)   NOT NULL,
  `descripcion`   TEXT           NOT NULL,
  `foto`          VARCHAR(255)   NOT NULL DEFAULT 'placeholder.png',
  `precio`        DECIMAL(10,2)  NOT NULL,
  `cantidad`      INT            NOT NULL DEFAULT 0,
  `fabricante`    VARCHAR(120)   NOT NULL,
  `origen`        VARCHAR(80)    NOT NULL,
  `categoria_id`  INT            NOT NULL,
  `graduacion`    DECIMAL(4,1)   NOT NULL COMMENT 'Grado alcohólico (% Vol)',
  `activo`        TINYINT(1)     NOT NULL DEFAULT 1,
  `creado_en`     DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`)
) ENGINE=InnoDB;

INSERT INTO `productos`
  (`nombre`,`descripcion`,`foto`,`precio`,`cantidad`,`fabricante`,`origen`,`categoria_id`,`graduacion`)
VALUES
-- === WHISKEY ===
('Jack Daniel''s Tennessee Whiskey 750ml',
 'Clásico whiskey americano elaborado con maíz, centeno y cebada malteada. Filtrado con carbón de arce para un sabor suave con notas de vainilla y caramelo.',
 'https://images.vivino.com/thumbs/gcy7S8a9-XerRs8-J1EoBQ_pb_x300.png',
 389.00, 50, 'Brown-Forman', 'Tennessee, USA', 1, 40.0),

('Johnnie Walker Red Label 750ml',
 'Blended scotch whisky con más de 200 años de tradición. Notas de frutas maduras, especias ahumadas y ligero toque de pimienta. Ideal para cócteles.',
 'https://www.whiskyshop.com/media/catalog/product/cache/1/image/500x/9df78eab33525d08d6e5fb8d27136e95/j/o/johnnie_walker_red_label_1.jpg',
 299.00, 60, 'Diageo', 'Escocia', 1, 40.0),

('Johnnie Walker Black Label 750ml',
 'Maturado 12 años, combina hasta 29 whiskies de malta y grano. Perfil complejo con notas de frutos secos, especias y un ahumado elegante.',
 'https://www.whiskyshop.com/media/catalog/product/cache/1/image/500x/9df78eab33525d08d6e5fb8d27136e95/j/o/johnnie_walker_black_label.jpg',
 549.00, 40, 'Diageo', 'Escocia', 1, 40.0),

('Glenfiddich 12 años 750ml',
 'Single malt escocés mundialmente reconocido. Notas frescas de pera, manzana y roble tostado con un acabado suave y largo.',
 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ab/Glenfiddich_12_year_old.jpg/250px-Glenfiddich_12_year_old.jpg',
 699.00, 30, 'William Grant & Sons', 'Speyside, Escocia', 1, 40.0),

('Macallan 12 Sherry Oak 750ml',
 'Single malt de las Highlands criado exclusivamente en barricas de sherry europeo. Notas de fruta seca, especias navideñas y naranja confitada.',
 'https://www.thewhiskyworld.com/images/the-macallan-12-year-old-sherry-oak-p5892-9789_image.jpg',
 899.00, 20, 'The Macallan Distillers', 'Speyside, Escocia', 1, 40.0),

('Jameson Irish Whiskey 750ml',
 'Triple destilado para una suavidad excepcional. Combina grain whiskey ligero con pot still y single malt. Dulce, con notas de nuez y vainilla.',
 'https://www.masterofmalt.com/whiskies/jameson/jameson-irish-whiskey-70cl-whisky.jpg',
 349.00, 45, 'Irish Distillers', 'Irlanda', 1, 40.0),

('Chivas Regal 12 años 750ml',
 'Blended scotch whisky de suave carácter. Notas de miel, vainilla, manzana fresca y toque de menta. Ideal para disfrutar con agua o en cócteles.',
 'https://www.masterofmalt.com/whiskies/chivas/chivas-regal-12-year-old-scotch-whisky-70cl.jpg',
 499.00, 35, 'Chivas Brothers', 'Escocia', 1, 40.0),

('Jim Beam Bourbon 750ml',
 'El bourbon más vendido del mundo. 4 años de maduración en barricas de roble americano. Notas dulces de vainilla, caramelo y roble tostado.',
 'https://www.masterofmalt.com/whiskies/jim-beam/jim-beam-bourbon-whiskey-70cl.jpg',
 319.00, 55, 'Beam Suntory', 'Kentucky, USA', 1, 40.0),

-- === TEQUILA ===
('Patrón Silver Tequila 750ml',
 'Tequila blanco 100% de agave azul. Destilado artesanalmente en pequeños lotes. Limpio y fresco con notas florales, cítricos y un suave pimiento.',
 'https://www.reservebar.com/cdn/shop/products/patron-silver-tequila-750ml_1024x.png',
 749.00, 35, 'Patrón Spirits', 'Jalisco, México', 2, 40.0),

('Jose Cuervo Especial Reposado 750ml',
 'El tequila más famoso del mundo. Reposado 2 meses en barricas de roble americano. Equilibrio perfecto entre agave fresco y notas amaderadas.',
 'https://www.masterofmalt.com/tequila/jose-cuervo/jose-cuervo-especial-reposado-tequila-70cl.jpg',
 289.00, 70, 'Casa Cuervo', 'Jalisco, México', 2, 38.0),

('Don Julio Blanco 750ml',
 'Tequila premium 100% agave azul cosechado a los 10 años. Notas de cítricos frescos con ligeras hierbas. El favorito de los conocedores.',
 'https://www.thewhiskyworld.com/images/don-julio-blanco-tequila-70cl-p8963-12463_image.jpg',
 699.00, 25, 'Don Julio S.A. de C.V.', 'Jalisco, México', 2, 38.0),

('Herradura Silver Tequila 750ml',
 'Tequila 100% agave azul de la Hacienda San José del Refugio. Reposado 45 días para una suavidad especial. Notas de agave fresco y leve madera.',
 'https://www.masterofmalt.com/tequila/herradura/herradura-silver-tequila-70cl.jpg',
 549.00, 30, 'Casa Herradura', 'Jalisco, México', 2, 40.0),

('Cazadores Reposado 750ml',
 'Tequila 100% agave azul reposado 2 meses. Aroma a agave fresco con toques de caramelo y madera suave. Perfecto para margaritas.',
 'https://www.masterofmalt.com/tequila/cazadores/cazadores-reposado-tequila-70cl.jpg',
 349.00, 40, 'Bacardi México', 'Jalisco, México', 2, 40.0),

-- === VODKA ===
('Absolut Original Vodka 750ml',
 'Vodka sueco elaborado con trigo de invierno y agua de manantial. Suave y cremoso, sin sabores añadidos. La base perfecta para cualquier cóctel.',
 'https://www.masterofmalt.com/vodka/absolut/absolut-vodka-70cl.jpg',
 299.00, 80, 'The Absolut Company', 'Suecia', 3, 40.0),

('Grey Goose Vodka 750ml',
 'Vodka premium francés elaborado con trigo de la Beauce y agua natural del Cognac. Ultra-suave, limpio con ligeras notas de almendra y anís.',
 'https://www.masterofmalt.com/vodka/grey-goose/grey-goose-vodka-70cl.jpg',
 599.00, 45, 'Bacardi', 'Francia', 3, 40.0),

('Smirnoff No.21 Vodka 750ml',
 'El vodka más vendido del mundo. Triple destilado y filtrado 10 veces a través de carbón de abedul. Limpio, puro y versátil para cualquier mezcla.',
 'https://www.masterofmalt.com/vodka/smirnoff/smirnoff-no-21-vodka-70cl.jpg',
 229.00, 100, 'Diageo', 'USA', 3, 37.5),

('Belvedere Vodka 750ml',
 'Vodka polaco elaborado con centeno Dankowskie Superior. Producción artesanal sin aditivos. Suave y con carácter, notas de vainilla y almendra.',
 'https://www.masterofmalt.com/vodka/belvedere/belvedere-vodka-70cl.jpg',
 649.00, 30, 'LVMH', 'Polonia', 3, 40.0),

('Ketel One Vodka 750ml',
 'Destilado en alambique de cobre pot-still desde 1691. Crisp y limpio con una textura sedosa. Notas de cítrico fresco y suave picante al final.',
 'https://www.masterofmalt.com/vodka/ketel-one/ketel-one-vodka-70cl.jpg',
 449.00, 35, 'Nolet Distillery', 'Holanda', 3, 40.0),

-- === RON ===
('Bacardí Carta Blanca 750ml',
 'Ron blanco de Cuba con más de 160 años de historia. Ligero, seco y limpio. La base esencial para daiquiris y mojitos perfectos.',
 'https://www.masterofmalt.com/rum/bacardi/bacardi-carta-blanca-rum-70cl.jpg',
 249.00, 90, 'Bacardí', 'Puerto Rico', 4, 37.5),

('Captain Morgan Spiced Gold 750ml',
 'Ron especiado con vainilla, canela y nuez moscada. Suave y con carácter, excelente solo con cola o en cócteles tropicales.',
 'https://www.masterofmalt.com/rum/captain-morgan/captain-morgan-spiced-gold-rum-70cl.jpg',
 289.00, 65, 'Diageo', 'Jamaica', 4, 35.0),

('Havana Club Añejo 3 Años 750ml',
 'Ron cubano envejecido 3 años en barricas de roble americano. El sabor auténtico de Cuba. Notas de caña fresca, miel y frutas tropicales.',
 'https://www.masterofmalt.com/rum/havana-club/havana-club-3-year-old-rum-70cl.jpg',
 319.00, 50, 'Pernod Ricard / Cuba Ron', 'Cuba', 4, 40.0),

('Diplomático Reserva Exclusiva 750ml',
 'Ron venezolano premium envejecido hasta 12 años en barricas de bourbon, oporto y jerez. Notas de toffee, chocolate oscuro y frutas pasas.',
 'https://www.masterofmalt.com/rum/diplomatico/diplomatico-reserva-exclusiva-rum-70cl.jpg',
 799.00, 20, 'Destilería Unidas', 'Venezuela', 4, 40.0),

-- === GIN ===
('Tanqueray London Dry Gin 750ml',
 'Gin inglés con 4 botánicos cuidadosamente seleccionados: enebro, semillas de cilantro, angélica y regaliz. Crisp, equilibrado y elegante.',
 'https://www.masterofmalt.com/gin/tanqueray/tanqueray-london-dry-gin-70cl.jpg',
 349.00, 45, 'Diageo', 'Escocia', 5, 43.1),

('Hendrick''s Gin 750ml',
 'Gin escocés infusionado con rosa búlgara y pepino. Una experiencia botánica única con notas florales, cítricas y un final fresco e inusual.',
 'https://www.masterofmalt.com/gin/hendricks/hendricks-gin-70cl.jpg',
 599.00, 30, 'William Grant & Sons', 'Escocia', 5, 41.4),

('Bombay Sapphire 750ml',
 '10 botánicos infusionados en vapor en el alambique Carterhead. Notas de cítrico, pimienta de Jamaica y angélica. Versátil y muy aromático.',
 'https://www.masterofmalt.com/gin/bombay-sapphire/bombay-sapphire-gin-70cl.jpg',
 399.00, 40, 'Bacardi', 'Hampshire, UK', 5, 40.0),

-- === VINO ===
('Trapiche Malbec Roble 750ml',
 'Malbec argentino con 12 meses en barrica de roble francés. Rubí intenso, aromas de ciruelas maduras, chocolate y especias. Taninos sedosos.',
 'https://www.vivino.com/wine-news/wp-content/uploads/2020/06/trapiche-malbec.jpg',
 199.00, 60, 'Bodegas Trapiche', 'Mendoza, Argentina', 6, 14.0),

('Cabernet Sauvignon Baron Philippe 750ml',
 'Cabernet clásico de la región de Burdeos. Cuerpo medio, taninos firmes y notas de grosella negra, cedro y tierra húmeda. Larga crianza.',
 'https://www.vivino.com/wine-news/wp-content/uploads/2020/06/baron-philippe.jpg',
 249.00, 45, 'Baron Philippe de Rothschild', 'Burdeos, Francia', 6, 13.5),

('Moet & Chandon Brut Imperial 750ml',
 'Champagne más icónico del mundo. Brioche, durazno blanco y pera. Burbujas finas y persistentes. El símbolo de la celebración por excelencia.',
 'https://www.masterofmalt.com/champagne/moet-et-chandon/moet-et-chandon-brut-imperial-champagne-75cl.jpg',
 1299.00, 15, 'Moët & Chandon', 'Champagne, Francia', 6, 12.0),

('Veuve Clicquot Yellow Label 750ml',
 'Champagne de cuerpo pleno y gran complejidad. Notas de manzana amarilla, brioche y notas tostadas. Equilibrado, vibrante y largo en boca.',
 'https://www.thewhiskyworld.com/images/veuve-clicquot-yellow-label-brut-75cl-p7231-10891_image.jpg',
 1499.00, 12, 'Veuve Clicquot Ponsardin', 'Champagne, Francia', 6, 12.0),

-- === CERVEZA ===
('Corona Extra Pack 6 x 355ml',
 'La cerveza mexicana más exportada del mundo. Ligera, refrescante y de sabor suave con un ligero dulzor de malta. Perfecta con limón.',
 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7e/CoronaExtraBeer.jpg/250px-CoronaExtraBeer.jpg',
 119.00, 120, 'Grupo Modelo', 'México', 7, 4.6),

('Modelo Especial Pack 6 x 355ml',
 'Cerveza lager estilo Munich, elaborada con lúpulo importado y malta de calidad. Sabor balanceado, ligeramente dulce con final limpio y refrescante.',
 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/68/Modelo_Especial_Can_12_fl_oz.jpg/250px-Modelo_Especial_Can_12_fl_oz.jpg',
 129.00, 100, 'Grupo Modelo', 'México', 7, 4.4),

('Heineken Pack 6 x 330ml',
 'Lager premium holandesa con 150 años de tradición. Notas de lúpulo fresco, ligero amargor y final seco. Refrescante y reconocible en todo el mundo.',
 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/16/Heineken_lager_beer_stein_2.jpg/250px-Heineken_lager_beer_stein_2.jpg',
 149.00, 90, 'Heineken N.V.', 'Holanda', 7, 5.0),

('Stella Artois Pack 6 x 330ml',
 'Lager belga con historia desde 1366. Sabor equilibrado con notas de lúpulo Saaz, ligera amargor y un toque de malta dulce. Clásica y elegante.',
 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Stella-Artois-Beer-254ml-Bottle-394866.jpg/200px-Stella-Artois-Beer-254ml-Bottle-394866.jpg',
 159.00, 80, 'AB InBev', 'Bélgica', 7, 5.0),

-- === BRANDY / COGNAC ===
('Rémy Martin VSOP 750ml',
 'Cognac elaborado exclusivamente con uvas Fine Champagne. Envejecido mínimo 4 años en barricas de roble Limousin. Notas de flores blancas, vainilla y frutas secas.',
 'https://www.masterofmalt.com/cognac/remy-martin/remy-martin-vsop-cognac-70cl.jpg',
 799.00, 20, 'Rémy Cointreau', 'Cognac, Francia', 8, 40.0),

('Torres 10 Gran Reserva 750ml',
 'Brandy español de alta gama, envejecido en barricas de roble americano por el sistema Solera. Notas de frutos secos, caramelo y especias orientales.',
 'https://www.masterofmalt.com/brandy/torres/torres-10-year-old-gran-reserva-brandy-70cl.jpg',
 449.00, 25, 'Bodegas Torres', 'Penedès, España', 8, 38.0);

-- ──────────────────────────────────────────
--  TABLA: carrito
-- ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `carrito` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `usuario_id`  INT NOT NULL,
  `producto_id` INT NOT NULL,
  `cantidad`    INT NOT NULL DEFAULT 1,
  `agregado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuario_producto` (`usuario_id`, `producto_id`),
  FOREIGN KEY (`usuario_id`)  REFERENCES `usuarios`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ──────────────────────────────────────────
--  TABLA: historial_compras
-- ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `historial_compras` (
  `id`          INT            NOT NULL AUTO_INCREMENT,
  `usuario_id`  INT            NOT NULL,
  `total`       DECIMAL(10,2)  NOT NULL,
  `fecha`       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado`      ENUM('completada','cancelada') NOT NULL DEFAULT 'completada',
  PRIMARY KEY (`id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ──────────────────────────────────────────
--  TABLA: detalle_compras
-- ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `detalle_compras` (
  `id`               INT           NOT NULL AUTO_INCREMENT,
  `historial_id`     INT           NOT NULL,
  `producto_id`      INT           NOT NULL,
  `cantidad`         INT           NOT NULL,
  `precio_unitario`  DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`historial_id`) REFERENCES `historial_compras`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`producto_id`)  REFERENCES `productos`(`id`)
) ENGINE=InnoDB;

-- ──────────────────────────────────────────
--  USUARIO ADMIN por defecto
--  contraseña: Admin1234!
-- ──────────────────────────────────────────
INSERT INTO `usuarios` (`nombre`,`correo`,`contrasena`,`fecha_nacimiento`,`rol`) VALUES
('Administrador','admin@licoreria.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '1990-01-01','admin');
-- NOTA: El hash anterior corresponde a la contraseña "password".
-- Para producción, generar con: password_hash('TuContraseña', PASSWORD_DEFAULT)

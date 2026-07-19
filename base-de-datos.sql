
--
-- Estructura de tabla para la tabla `banner_inicios`
--

CREATE TABLE `banner_inicios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `posicion` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `texto_boton` varchar(255) DEFAULT NULL,
  `color_fondo` varchar(20) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `banner_inicios`
--

INSERT INTO `banner_inicios` (`id`, `posicion`, `imagen`, `link`, `titulo`, `descripcion`, `texto_boton`, `color_fondo`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'banners/vwziGF5PSumjxKFVHwC5ZCh44uXe2jddcCHOLNKk.png', NULL, 'Haz que tu llegada  sea más ágil', 'Incentivos, talento y acompañamiento institucional para acelerar la instalación de tu proyecto.', 'Explora incentivos', '#0f274f', 2, NULL, '2026-05-27 05:08:40'),
(2, 2, 'banners/LQaJ9pY9DwGU6ty1qA0BFN80ewKECJkddtIK72qc.jpg', NULL, 'Más cerca de tus mercados. Mejor conectado con tu crecimiento.', '<p><span style=\"white-space: pre-wrap;\">Conectividad mar&iacute;tima, a&eacute;rea, carretera y ferroviaria para mover operaci&oacute;n, mercanc&iacute;as y valor con mayor agilidad.<br /><br />Yucat&aacute;n cuenta con una ubicaci&oacute;n &uacute;til para integrarse a cadenas de suministro regionales, una plataforma log&iacute;stica en desarrollo y activos estrat&eacute;gicos que fortalecen su capacidad de conexi&oacute;n con mercados nacionales e internacionales.</span></p>', NULL, NULL, 2, NULL, '2026-05-26 10:52:08'),
(3, 3, 'banners/18scL7MO8GHYPX3pOIDBe40F5snL5wLCVGmpNSBP.png', NULL, 'Haz que tu llegada  sea más ágil', 'Incentivos, talento y acompañamiento institucional para acelerar la instalación de tu proyecto.', 'Explora incentivos', '#172b4a', 2, NULL, '2026-05-27 05:27:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `beneficios`
--

CREATE TABLE `beneficios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `beneficios`
--

INSERT INTO `beneficios` (`id`, `titulo`, `descripcion`, `imagen`, `orden`, `created_at`, `updated_at`) VALUES
(1, 'Seguridad y certeza', 'Uno de los estados más seguros de México, además de mayores avances en materia de regulaciones y seguridad jurídica', 'beneficios/YLwVfL7jgyMaMSITaYAUNkg9WYZQBlFY5bX5t5dQ.jpg', 0, '2026-05-01 15:54:13', '2026-05-02 07:09:35'),
(2, 'Conexión internacional', 'Enfoque en  el desarrollo de talento especializado en sectores estratégicos', 'beneficios/GE67TKHqNYqvyIYjjKhjch6yBXniGaRKclCoG2Oz.jpg', 1, '2026-05-01 15:54:13', '2026-05-02 07:12:23'),
(3, 'Talento especializado', 'Enfoque en  el desarrollo de talento especializado en sectores estratégicos', 'beneficios/FEiWX8TiE9fhWwFKxqC73SOHwU242SJLdHm2JBqO.jpg', 2, '2026-05-01 15:54:13', '2026-05-02 07:12:23'),
(4, 'Plataforma intermodal', 'Mejora la conectividad en la región, para mayor movimiento de carga industrial.', 'beneficios/7xYgxPBpIEXIBN5FeCWEvahcQ15bRuSfS3yzfwNg.jpg', 3, '2026-05-01 15:54:13', '2026-05-02 07:13:01'),
(5, 'Red de infraestructura productiva', 'Parques y corredores industriales para beneficiar múltiples sectores', 'beneficios/1HQFXdte5K5zvX5MrSjtTQc004ZBMzMSHsV9bcrZ.jpg', 4, '2026-05-01 15:54:13', '2026-05-02 07:13:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `card_image` varchar(255) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `body_image` varchar(255) DEFAULT NULL,
  `card_excerpt` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `body_html` longtext DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `card_image`, `hero_image`, `body_image`, `card_excerpt`, `subtitle`, `source`, `body_html`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Nuevas inversiones en el estado y construcción de muelle', 'nuevas-inversiones-en-el-estado-y-construccion-de-muelle', 'blog/DIlvYN7CV6Zz8lS4cFSIiD0jYE3tROLGLmQtVBkl.jpg', 'blog/SP4JZJUOdNdxMYa5W2yGS1hjM9dAU42kjn8DDv0x.jpg', NULL, 'Enfoque en  el desarrollo de talento especializado en sectores estratégicos', NULL, 'El diario del Mayab', '<p><span style=\"white-space: pre-wrap;\">El \"Nuevo Muelle del Mayab\"</span></p>\r\n<p><span style=\"white-space: pre-wrap;\">En un movimiento hist&oacute;rico que promete transformar la din&aacute;mica log&iacute;stica y tur&iacute;stica del sureste mexicano, un conglomerado internacional ha confirmado una inversi&oacute;n de $4,500 millones de d&oacute;lares para el desarrollo del \"Nuevo Muelle del Mayab\". Este megaproyecto, financiado en su totalidad por el fondo de inversi&oacute;n Global Maritime Partners, promete ser la joya de la corona en la infraestructura costera del estado.<br /><br />A diferencia de las expansiones portuarias tradicionales, el Muelle del Mayab no se construir&aacute; sobre las instalaciones existentes, sino que ser&aacute; un desarrollo completamente nuevo ubicado estrat&eacute;gicamente a 20 kil&oacute;metros de la actual zona portuaria. Su dise&ntilde;o de vanguardia est&aacute; pensado para resolver dos de los grandes retos del comercio global actual: la saturaci&oacute;n log&iacute;stica y la sustentabilidad ambiental.<br /><br />Infraestructura de Pr&oacute;xima Generaci&oacute;n<br /><br />El proyecto contempla una plataforma de doble prop&oacute;sito que se adentrar&aacute; 8 kil&oacute;metros en el mar, garantizando un calado natural capaz de recibir a los buques porta contenedores de clase Post-Panamax y a los cruceros de ultra lujo m&aacute;s grandes del mundo simult&aacute;neamente.<br /><br />Entre sus innovaciones m&aacute;s destacadas, el complejo incluir&aacute;:<br /><strong>Terminal Cero Emisiones:</strong> Todo el equipamiento del muelle, desde las gr&uacute;as p&oacute;rtico automatizadas hasta los veh&iacute;culos de transferencia interna, funcionar&aacute; con energ&iacute;a 100% renovable generada por un parque e&oacute;lico marino adyacente.</span></p>\r\n<p><span style=\"white-space: pre-wrap;\"><br /><strong>Aduana Inteligente:</strong> Impulsada por Inteligencia Artificial y tecnolog&iacute;a blockchain, la nueva aduana promete reducir los tiempos de inspecci&oacute;n de carga en un 60%, convirti&eacute;ndola en la aduana mar&iacute;tima m&aacute;s r&aacute;pida de Am&eacute;rica Latina.</span></p>\r\n<p><span style=\"white-space: pre-wrap;\"><br /><strong>Eco-Terminal Tur&iacute;stica</strong>: Un pabell&oacute;n de dise&ntilde;o bioclim&aacute;tico para recibir a m&aacute;s de 3 millones de cruceristas anuales, integrado con jardines bot&aacute;nicos y un centro de intercambio cultural interactivo.</span></p>\r\n<p>&nbsp;</p>\r\n<p>&nbsp;</p>', 1, '2026-05-01 18:00:00', '2026-05-06 13:51:50', '2026-05-06 13:51:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `blog_settings`
--

CREATE TABLE `blog_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `highlight` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `blog_settings`
--

INSERT INTO `blog_settings` (`id`, `title`, `highlight`, `created_at`, `updated_at`) VALUES
(1, 'Conoce las últimas noticias', 'sobre Yucatán', '2026-05-06 15:53:49', '2026-05-06 15:53:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bloques`
--

CREATE TABLE `bloques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bloques`
--

INSERT INTO `bloques` (`id`, `titulo`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Tipos Conexion Tren Maya', 'contexion-tren-maya', '2026-05-01 15:54:13', '2026-05-01 15:54:13'),
(2, 'Intermodalidad', 'intermodalidad', '2026-05-01 15:54:13', '2026-05-01 15:54:13'),
(3, 'Conectividad internacional', 'conectividad-internacional', '2026-05-01 15:54:13', '2026-05-01 15:54:13'),
(4, 'Proyectos de infraestructura', 'proyectos-de-infraestructura', '2026-05-01 15:54:13', '2026-05-01 15:54:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bloque_items`
--

CREATE TABLE `bloque_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bloque_id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bloque_items`
--

INSERT INTO `bloque_items` (`id`, `bloque_id`, `titulo`, `descripcion`, `imagen`, `orden`, `created_at`, `updated_at`) VALUES
(1, 1, 'Tipo de carga', '• Los principales tipos de productos de carga que manejará el Tren Maya incluyen: combustible (como la turbosina), acero, cemento, granos y carga intermodal.\r\n\r\n• Para el transporte de combustibles, se contempla la carga en la Terminal Multimodal Progreso y la descarga con ducto para bombeo de turbosina desde la Terminal Multimodal Cancún hasta el Aeropuerto Internacional de Cancún', 'bloques/aC0jWbYgRbKlUB6y9FzZb0PIbWdYgifsJ1onjP0C.jpg', 0, '2026-05-01 15:54:13', '2026-05-02 07:08:49'),
(2, 2, 'Hidrocarburos (47.0%)', 'Es el volumen más fuerte, abarcando productos como asfalto, combustóleo, gasolinas, diésel y turbosina.', 'bloques/D3G7kK8wzX3tdL74s7TqeD5h7qUhAPdD4t5r8w4t.jpg', 0, '2026-05-01 15:54:13', '2026-05-02 07:08:20'),
(3, 3, 'Comercio Exterior', 'Sus gráficas históricas reflejan una conectividad constante en operaciones de importación, exportación y cabotaje. Gracias a esto, Progreso ocupa el 10° lugar a nivel nacional dentro del Sistema Portuario Nacional en movimiento de carga.', 'bloques/yEWC7SjYJXiCkZTS16Dn8k0Xrg2EQ3JsFUjHWRqG.png', 0, '2026-05-01 15:54:13', '2026-05-27 01:30:11'),
(4, 4, 'Corredor A-B', '', 'bloques/f4XK2lT0QsmLZz4RwsQj0F9RktGhVteO0fi5iRdx.png', 0, '2026-05-01 15:54:13', '2026-05-27 01:47:12'),
(6, 2, 'Granel Agrícola (36.1%)', 'Representa 2,869,393 toneladas e incluye maíz amarillo, maíz blanco, soya, trigo, sorgo y pasta de soya.', 'bloques/qGQYohH4sHR7xiuyZa5dlKyHTEUkEK7AUKhA8RQU.jpg', 1, '2026-05-27 06:08:33', '2026-05-27 06:08:33'),
(7, 2, 'Granel Mineral (8.0%)', 'Sumando 637,374 toneladas, incluye coque de petróleo, cemento, balasto, clinker, escoria granulada, fosfatos y fertilizante.', 'bloques/qfmqdDcnBf49V5t5bELjVEbDPl5aifzxa8kmId3U.png', 2, '2026-05-27 01:24:50', '2026-05-27 01:24:50'),
(8, 2, 'Carga Contenerizada (7.7%)', 'Consiste en 613,244 toneladas que equivalen a 106,146 TEU\'s.', 'bloques/21hzV1jeLDLy2hSw64UBlKCdm50meaUHjTLRK1BI.png', 3, '2026-05-27 01:24:50', '2026-05-27 01:24:50'),
(9, 2, 'Carga General (0.9%)', 'Incluye productos diversos como equipo eólico, rieles, tubos, maquinaria y alimento para cerdo, entre otros.', 'bloques/Du4gFXfjBIwgV4gu8hfpZKgiaeC5HrkCOGSFauBB.png', 4, '2026-05-27 01:24:50', '2026-05-27 01:24:50'),
(10, 2, 'Fluidos No Petroleros (0.3%)', 'Incluye aceite de palma, canola, soya, cebo y estearina de palma.', 'bloques/zF78LTt86HXWZdmquUt8xEuUV53gQQUsjG9wHYhD.png', 5, '2026-05-27 01:24:50', '2026-05-27 01:24:50'),
(11, 3, 'Comercio Interior', 'A nivel internacional, el puerto tiene una gran afluencia de pasajeros. En el año 2025, Progreso recibió 154 cruceros que trajeron consigo a 470,652 pasajeros, lo que lo posiciona en el 6° lugar a nivel nacional en este rubro.', 'bloques/I9p3XijAb8TgtNBVtbUyAimB8Aqkcj0ick6fzGgi.png', 1, '2026-05-27 01:30:11', '2026-05-27 01:30:11'),
(12, 1, 'Conexión ferroviaria', 'Invertir en Yucatán ahora significa tener acceso directo a la red ferroviaria de Norteamérica.\r\n\r\nCorredor T-MEC y Centroamérica: Gracias a su cumplimiento con las normativas de la AAR, la carga originada o recibida en Yucatán se conecta fluidamente con el sistema ferroviario de México, Estados Unidos y Canadá, y abre la puerta a la futura comercialización terrestre con Centroamérica (Guatemala).\r\n\r\nAlianza Estratégica Interoceánica: La conexión del Tren Maya con el Corredor Interoceánico del Istmo de Tehuantepec (CIIT) permite a las empresas en Yucatán mover mercancías hacia el Océano Pacífico o el Golfo de México, creando un puente bioceánico altamente eficiente para la exportación e importación.', 'bloques/bAaEsM2TkRTtPjgiUg5LfJPgVTN8HgMVHBdm0tXJ.png', 1, '2026-05-27 01:38:28', '2026-05-27 01:38:28'),
(13, 1, 'Funciones logística', '• Genera Polos de desarrollo\r\n• Potencias servicios\r\n• Promover un crecimiento comunitario', 'bloques/NuQTXxwPjWER3UjyaeQ0bXsVCvNLoMJrhOKbbjaH.png', 2, '2026-05-27 01:38:28', '2026-05-27 01:38:28'),
(14, 4, 'Corredor B-C', '', 'bloques/nXXE0Mf4EtBZuinkVfBzJUJdtRhQT1BbnfLqdQLf.png', 1, '2026-05-27 01:47:12', '2026-05-27 01:47:12'),
(15, 4, 'Corredor C-D', '', 'bloques/kORnYLBE0yt6ugKXxXNpoMvDwzzaXN0pJO94A7Nh.png', 2, '2026-05-27 01:47:12', '2026-05-27 01:47:12'),
(16, 4, 'Corredor E-F', '', 'bloques/hbIBovN7P29EB2d25e78VKpUtgREO0Rh6BpARAtQ.png', 3, '2026-05-27 01:47:12', '2026-05-27 01:47:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conectividades`
--

CREATE TABLE `conectividades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo` enum('maritima','aerea','carretera') NOT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `conectividades`
--

INSERT INTO `conectividades` (`id`, `tipo`, `titulo`, `descripcion`, `imagen`, `created_at`, `updated_at`) VALUES
(1, 'maritima', 'Conexión de talla internacional', 'Progreso conecta con rutas hacia Estados Unidos y otros hubs estratégicos, reforzando su papel en la logística del sureste.', 'conectividad/9aq3VQ7qjh3MeVpfIO0gymzWssXuFRV5TI0jgBrt.jpg', NULL, '2026-05-26 10:46:48'),
(2, 'aerea', 'Conectividad aérea hacia destinos estratégicos', 'La conectividad aérea fortalece viajes de negocio, movilidad ejecutiva y operación comercial con acceso a destinos nacionales e internacionales.', 'conectividad/NREobGHUJXbd5mh5ipDuwDBFNCXCt6nTIJ4z2dQw.jpg', NULL, '2026-05-26 10:47:31'),
(3, 'carretera', 'Intermodalidad para una nueva escala industrial', 'La conexión del Tren Maya de carga y la articulación con infraestructura carretera fortalecen una plataforma más competitiva para distribución y movimiento de mercancías.', 'conectividad/0iQfVhyqY6kEkTTyWNWJCagzjvozhNyp7uiMKX4c.jpg', NULL, '2026-05-26 10:48:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conectividad_aereas`
--

CREATE TABLE `conectividad_aereas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conectividad_id` bigint(20) UNSIGNED NOT NULL,
  `mercado` varchar(255) NOT NULL,
  `ruta` varchar(255) NOT NULL,
  `duracion` varchar(255) NOT NULL,
  `aerolinea` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `conectividad_aereas`
--

INSERT INTO `conectividad_aereas` (`id`, `conectividad_id`, `mercado`, `ruta`, `duracion`, `aerolinea`, `logo`, `orden`, `created_at`, `updated_at`) VALUES
(1, 2, 'Sur de los estados Unidos', 'Houston ,TX', '2H 10 Min', 'United Airlines', 'aereas/VPsT12AlIFOhhukZ2Puc2K0RJ555nwAZotofhhIr.png', 0, NULL, '2026-05-02 07:06:00'),
(2, 2, 'Sur de los estados Unidos', 'Dallas,TX', '2H 10 Min', 'American Airlines', 'aereas/CHqOEak5bh4voAemV2OnCYGqrAlx6KX9sIJhFfoq.png', 1, NULL, '2026-05-02 07:06:00'),
(3, 2, 'Sureste de los estados Unidos', 'Miami, FL', '1H 40 Min', 'American Airlines', 'aereas/ykElwPeRJR6DlPvbSFP3K9Ov9xftik52jvdOgrP4.png', 2, NULL, '2026-05-02 07:06:31'),
(4, 2, 'Sureste de los estados Unidos', 'Orlando, FL', '2H', 'Viva', 'aereas/O1SYq8fTFenVpT3BuO0XKbarkwoefwE5GgPS99AB.png', 3, NULL, '2026-05-02 07:06:31'),
(5, 2, 'Sureste de los estados Unidos', 'Los Ángeles, CA', '4H 50 Min', 'Viva', 'aereas/w2TE4b32Yt52rI8miSTsNBkGdTDaFeEEhw4p8wHT.png', 4, NULL, '2026-05-02 07:06:31'),
(6, 2, 'Canadá', 'Toronto, CAD', '8H', 'Westjet', 'aereas/fefRwcDLzwbRdbMQg6a2ulXJvRGR7qxerziEQVMc.png', 5, NULL, '2026-05-02 07:06:31'),
(7, 2, 'Guatemala', 'Guatemala, GUA', 'Semanal', 'TagAirlines', 'aereas/rQZlWR1fzRe8d3VJ1ZjQ689OeyneSN5x6RGMdpx7.png', 6, NULL, '2026-05-02 07:06:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conectividad_carreteras`
--

CREATE TABLE `conectividad_carreteras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conectividad_id` bigint(20) UNSIGNED NOT NULL,
  `color` varchar(255) NOT NULL,
  `empresa` varchar(255) NOT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `conectividad_carreteras`
--

INSERT INTO `conectividad_carreteras` (`id`, `conectividad_id`, `color`, `empresa`, `orden`, `created_at`, `updated_at`) VALUES
(1, 3, '#8e893f', 'Ferrocarril Mexicano S.A de C.V.', 0, NULL, NULL),
(2, 3, '#01afc7', 'Kansas City Southern de Mexico S.A. de C.V.', 1, NULL, NULL),
(3, 3, '#872426', 'Ferrosur S.A. de C.V.', 2, NULL, NULL),
(4, 3, '#1e9a2d', 'Ferrocarril del Istmo de Tehuantepec S.A. de C.V.', 3, NULL, NULL),
(5, 3, '#fb0076', 'Ferrocarril y terminal del Valle de México', 4, NULL, NULL),
(6, 3, '#2e26fb', 'Línea Cohahuila Durango S.A. de C.V.', 5, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conectividad_maritimas`
--

CREATE TABLE `conectividad_maritimas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conectividad_id` bigint(20) UNSIGNED NOT NULL,
  `linea` varchar(255) NOT NULL,
  `ruta` varchar(255) NOT NULL,
  `frecuencia` varchar(255) NOT NULL,
  `duracion` varchar(255) NOT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `conectividad_maritimas`
--

INSERT INTO `conectividad_maritimas` (`id`, `conectividad_id`, `linea`, `ruta`, `frecuencia`, `duracion`, `orden`, `created_at`, `updated_at`) VALUES
(1, 1, 'Linea peninsular', 'Houston, TX', '15 Dias', '48 Horas', 0, NULL, NULL),
(2, 1, 'Linea peninsular', 'Panama City, FL', '2 por semana', '48 Horas', 1, NULL, NULL),
(3, 1, 'Linea peninsular', 'Tampa, FL', 'Semanal', '48 Horas', 2, NULL, NULL),
(4, 1, 'MSC', 'Jacksonville, FL', 'Semanal', '48 Horas', 3, NULL, NULL),
(5, 1, 'MSC', 'New York, NY', 'Semanal', '48 Horas', 4, NULL, NULL),
(6, 1, 'MSC', 'Montreal, CA', 'Semanal', '48 Horas', 5, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hero_inicios`
--

CREATE TABLE `hero_inicios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `banner_link` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `hero_inicios`
--

INSERT INTO `hero_inicios` (`id`, `titulo`, `descripcion`, `video_url`, `banner_image`, `banner_link`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Tu próxima gran decisión de inversión empieza aquí', '<p><span style=\"white-space: pre-wrap;\">Conectividad <strong>estrat&eacute;gica</strong>, talento competitivo, infraestructura en expansi&oacute;n y acompa&ntilde;amiento institucional en una de las plataformas m&aacute;s confiables de M&eacute;xico para invertir, producir y crecer.<br /><br />Yucat&aacute;n re&uacute;ne las condiciones que hoy buscan las empresas globales: ubicaci&oacute;n, certidumbre, capital humano y visi&oacute;n de largo plazo. Una base s&oacute;lida para iniciar, reubicar o expandir operaciones con mayor claridad y menor fricci&oacute;n.</span></p>', 'https://youtube.com', 'hero/v9czOtCxrVC7orypzgRLwb3TSS3q9Dkp1v1znPlA.jpg', 'https://youtube.com', 1, '2026-05-02 07:04:19', '2026-05-27 02:21:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `home_company_logos`
--

CREATE TABLE `home_company_logos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `home_company_logos`
--

INSERT INTO `home_company_logos` (`id`, `name`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Empresa 1', 'assets/img/home/principales empresas/1.png', 0, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(2, 'Empresa 2', 'assets/img/home/principales empresas/2.png', 1, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(3, 'Empresa 3', 'assets/img/home/principales empresas/3.png', 2, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(4, 'Empresa 4', 'assets/img/home/principales empresas/4.png', 3, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(5, 'Empresa 5', 'assets/img/home/principales empresas/5.png', 4, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(6, 'Empresa 6', 'assets/img/home/principales empresas/6.png', 5, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(7, 'Empresa 7', 'assets/img/home/principales empresas/7.png', 6, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(8, 'Empresa 8', 'assets/img/home/principales empresas/8.png', 7, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(9, 'Empresa 9', 'assets/img/home/principales empresas/9.png', 8, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(10, 'Empresa 10', 'assets/img/home/principales empresas/10.png', 9, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(11, 'Empresa 11', 'assets/img/home/principales empresas/11.png', 10, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(12, 'Empresa 12', 'assets/img/home/principales empresas/12.png', 11, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(13, 'Empresa 13', 'assets/img/home/principales empresas/13.png', 12, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(14, 'Empresa 14', 'assets/img/home/principales empresas/14.png', 13, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(15, 'Empresa 15', 'assets/img/home/principales empresas/15.png', 14, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(16, 'Empresa 16', 'assets/img/home/principales empresas/16.png', 15, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(17, 'Empresa 17', 'assets/img/home/principales empresas/17.png', 16, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(18, 'Empresa 18', 'assets/img/home/principales empresas/18.png', 17, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(19, 'Empresa 19', 'assets/img/home/principales empresas/19.png', 18, '2026-06-12 00:10:48', '2026-06-12 00:10:48'),
(20, 'Empresa 20', 'assets/img/home/principales empresas/20.png', 19, '2026-06-12 00:10:48', '2026-06-12 00:10:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `home_company_sections`
--

CREATE TABLE `home_company_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `eyebrow` varchar(255) NOT NULL DEFAULT 'Las empresas ya están aquí.',
  `title` varchar(255) NOT NULL DEFAULT 'El siguiente movimiento puede ser el tuyo.',
  `button_text` varchar(255) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `home_company_sections`
--

INSERT INTO `home_company_sections` (`id`, `eyebrow`, `title`, `button_text`, `button_url`, `created_at`, `updated_at`) VALUES
(1, 'Las empresas ya están aquí.', 'El siguiente movimiento puede ser el tuyo.', 'Ver más empresas', '#', '2026-06-12 00:10:48', '2026-06-12 00:10:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `home_company_slides`
--

CREATE TABLE `home_company_slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `home_company_slides`
--

INSERT INTO `home_company_slides` (`id`, `image`, `logo`, `text`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'assets/img/home/seccion 23.png', 'assets/img/logos/logo.svg', 'Planta Productora', 0, '2026-06-12 00:10:48', '2026-06-12 00:10:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `indicadores`
--

CREATE TABLE `indicadores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `prefijo` varchar(255) DEFAULT NULL,
  `numero` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `indicadores`
--

INSERT INTO `indicadores` (`id`, `prefijo`, `numero`, `titulo`, `orden`, `created_at`, `updated_at`) VALUES
(1, NULL, 93345, 'Matriculados', 0, NULL, NULL),
(2, '+', 130, 'Instituciones de Educación Superior', 1, NULL, NULL),
(3, NULL, 32839, 'Matriculados en áreas de STEM', 2, NULL, NULL),
(4, NULL, 4, 'Públicas y privadas en expansión', 3, NULL, '2026-05-26 11:03:43'),
(5, '+', 2, 'Públicas y privadas en expansión', 4, NULL, '2026-05-26 11:03:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `indicador_timelines`
--

CREATE TABLE `indicador_timelines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `imagen_horizontal` varchar(255) DEFAULT NULL,
  `imagen_vertical` varchar(255) DEFAULT NULL,
  `imagen_mobile` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `indicador_timelines`
--

INSERT INTO `indicador_timelines` (`id`, `imagen_horizontal`, `imagen_vertical`, `imagen_mobile`, `created_at`, `updated_at`) VALUES
(1, 'indicadores/V5mlqkfUXsGM7ZNvQ1tkzbEb5LjiZ6aJjDZc7yEt.jpg', 'indicadores/aqvkHLMjWCOqRJU5oLD0bZaBrov2dT8aJIHfDmRA.jpg', 'indicadores/fVIPCOXdpg8eqpvPnObC7C4rgBRqB6HTTYfaOcHU.jpg', '2026-05-01 15:54:13', '2026-05-02 07:07:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_21_191402_create_hero_inicios_table', 1),
(5, '2026_04_24_174415_create_table_banner_inicios', 1),
(6, '2026_04_24_175302_add_nulleable_image_banners', 1),
(7, '2026_04_24_184545_create_table_conectividades', 1),
(8, '2026_04_24_184558_create_table_conectividad_maritimas', 1),
(9, '2026_04_24_184609_create_table_conectividad_aereas', 1),
(10, '2026_04_24_184618_create_table_conectividad_carreteras', 1),
(11, '2026_04_24_191024_alter_conectividades_nullable', 1),
(12, '2026_04_29_183123_create_indicadores_table', 1),
(13, '2026_04_29_183131_create_indicador_timelines_table', 1),
(14, '2026_04_29_191936_create_bloques_table', 1),
(15, '2026_04_29_191943_create_bloque_items_table', 1),
(16, '2026_04_30_145430_create_beneficios_table', 1),
(17, '2026_05_05_120000_create_sectors_table', 2),
(18, '2026_05_05_130000_create_blog_posts_table', 2),
(19, '2026_05_05_130100_create_blog_settings_table', 2),
(20, '2026_05_05_140000_create_site_settings_table', 3),
(21, '2026_05_25_170000_add_text_fields_to_banner_inicios_table', 4),
(22, '2026_05_26_120000_add_button_and_background_fields_to_banner_inicios_table', 5),
(23, '2026_06_11_161500_create_home_company_sections_table', 6),
(24, '2026_06_11_161600_seed_home_company_defaults', 6),
(25, '2026_06_18_000000_add_login_security_fields_to_users_table', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sectors`
--

CREATE TABLE `sectors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `menu_background_image` varchar(255) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `show_carousel` tinyint(1) NOT NULL DEFAULT 1,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`content`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sectors`
--

INSERT INTO `sectors` (`id`, `title`, `slug`, `menu_background_image`, `is_public`, `show_carousel`, `content`, `created_at`, `updated_at`) VALUES
(1, 'Aeroespacial & Aeronaútica', 'aeroespacial-aeronautica', 'sectores/9BwKJwdpXXg1Nu4leWTbJQcNNnartOuUPXYB3ush.webp', 1, 1, '{\"hero_top_text\":\"AEROESPACIAL & AERONA\\u00daTICA\",\"hero_title\":\"Ingenier\\u00eda  sin margen  de error\",\"hero_paragraph\":\"Yucat\\u00e1n opera en segmentos de alta exigencia t\\u00e9cnica para la manufactura aeroespacial. Fundici\\u00f3n de inversi\\u00f3n, maquinado CNC, tratamiento t\\u00e9rmico, ensayos no destructivos y recubrimientos para motores de turbina integran una oferta industrial enfocada en precisi\\u00f3n, certificaci\\u00f3n y exportaci\\u00f3n hacia mercados de alto valor.\",\"discover_title\":\"Ventajas\",\"discover_title_span\":\"Ventajas competitivas\",\"discover_paragraph\":\"El sector opera con empresas especializadas en fundici\\u00f3n de precisi\\u00f3n, maquinado de componentes de turbina, sellos mec\\u00e1nicos, recubrimientos industriales, tratamiento t\\u00e9rmico e inspecci\\u00f3n de calidad. Su fuerza laboral integra ingenieros metal\\u00fargicos, operadores CNC certificados y t\\u00e9cnicos en ensayos no destructivos, creando una base confiable para proveedores aeroespaciales e industriales.\",\"sec2_card1_paragraph\":\"Manufactura t\\u00e9cnica certificada con exportaci\\u00f3n \\r\\ndirecta hacia mercados aeroespaciales de alto valor.\",\"sec2_card2_paragraph\":\"Fundici\\u00f3n, maquinado y control de calidad\",\"sec2_card3_paragraph\":\"Exportaci\\u00f3n activa hacia EE.UU. y Europa.\",\"sec2_button_text\":\"Conoce los incentivos\",\"sec2_button_url\":null,\"sec3_title\":\"Mercados de alto valor\",\"sec3_paragraph\":\"Con exportaci\\u00f3n activa de turborreactores y turbinas de gas hacia Estados Unidos y Europa, el sector participa en los mercados m\\u00e1s exigentes del mundo. La proximidad geogr\\u00e1fica con EE.UU. y la conectividad log\\u00edstica del estado garantizan flujos comerciales constantes para clientes de primer nivel en la cadena global aeroespacial.\",\"sec4_card1_title\":\"2\",\"sec4_card1_subtitle\":\"Empresas Tier 1 y Tier 2\",\"sec4_card1_text\":\"Ingenieros, t\\u00e9cnicos NDT y operadores CNC.\",\"sec4_card2_title\":\"+1,500\",\"sec4_card2_subtitle\":\"Trabajadores especializados\",\"sec4_card2_text\":\"Fundici\\u00f3n y maquinado de componentes t\\u00e9cnicos.\",\"sec4_card3_title\":\"EE.UU +  Europa\",\"sec4_card3_subtitle\":\"Mercados de exportaci\\u00f3n\",\"sec4_card3_text\":\"Turbinas y componentes de alto valor.\",\"hero_image\":\"sectores\\/sJpoXcx2An2VLG0BuTu6Lunfxb05S9J3FXZSSv1J.webp\",\"discover_logo_image\":\"sectores\\/VFOTf3HLY2ORQQF9VmWkUR8mxr17D9cSFhZhKtJh.png\",\"sec2_card1_icon\":\"sectores\\/ntFzb9deCD9j7n2HuFUpOeR08VTCyDgNJWe65WGV.png\",\"sec2_card2_icon\":\"sectores\\/HEFr4xk9DmA3xsOPNb7DH9lFjijEODCbXCDakdEr.png\",\"sec2_card3_icon\":\"sectores\\/ESab40YFpxO0HW8XXpfFUD9qM9WNFKdI13WKwKIa.png\",\"connectivity_bg_image\":\"sectores\\/N6ukQCnhfeBAqL1GXVdJHXrwXCmuWs4F5cqPVCH8.webp\"}', '2026-05-23 09:52:30', '2026-05-23 10:42:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('89naWGPJnbwJVAamMVWiVBBCSfbpW5SjdfjWeXkj', NULL, '198.235.24.138', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'eyJfdG9rZW4iOiJ3WkhHd0tYSnhSR0N3d1gwZWluQjgxRVJyWjdQUEd6U3JMb0xlUzlOIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC93d3cuaW52ZXN0eXVjYXRhbi5sb2NrZXIuY29tLm14Iiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1782207892),
('ESS3pUIqlKPQWjtjVnpJb5GXxtr3uSkOzjVic0Me', 1, '187.175.61.184', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'eyJfdG9rZW4iOiJaVTdvaHBCM3AzbTFiZUZGVkNhNTRyOWdycVVEWm01RjdSVzFDVVVIIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwczpcL1wvaW52ZXN0eXVjYXRhbi5sb2NrZXIuY29tLm14XC9hZG1pbjA0MjZcL2hlcm8taW5pY2lvIiwicm91dGUiOiJoZXJvLmVkaXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1782146989),
('I3LGwOa8UKOtBddQQvKrGyrm7gA2jFMBYpfIOLyH', NULL, '3.139.242.79', 'visionheight.com/scan Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/126.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ0VmFsNE9mSFVOY09TYnRkVnRuWkZ1Q1h0cUltTmdubDFma1JVSFZTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2ludmVzdHl1Y2F0YW4ubG9ja2VyLmNvbS5teCIsInJvdXRlIjpudWxsfSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1782227186),
('LFZGpvBg4yRXCwe2hkSUng5MgJInKnKjlmU72Lzs', NULL, '192.145.233.213', 'python-requests/2.9.1', 'eyJfdG9rZW4iOiJzZkFRY2VXVGRVSExZZVE0OXV3TlhXRndEWlFmSE9XNFNWd05qNWI4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2ludmVzdHl1Y2F0YW4ubG9ja2VyLmNvbS5teCIsInJvdXRlIjpudWxsfSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1782191744),
('q7KpOsqx2HPldijvRmSyjf8WiFoJX9LRkBNaJbg1', NULL, '187.175.61.184', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Safari/605.1.15', 'eyJfdG9rZW4iOiJXV29xYzJNMTdWcVByTDZIT0hkNDdVajR0Q1llMEw4OHdxVDJOSWhUIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9pbnZlc3R5dWNhdGFuLmxvY2tlci5jb20ubXgiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1782144823),
('sJfNNwmPPJ3tQm3or524UuXcH3KEplvAZQ10WRO1', NULL, '198.235.24.230', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'eyJfdG9rZW4iOiJlYzFPMFRabUVtb0U0eHBkU1JnY2Zqdlc3emxhT3N0c0Jsb1o2QlNLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC93d3cuaW52ZXN0eXVjYXRhbi5sb2NrZXIuY29tLm14Iiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1782203903),
('U7qtNwn7cCmsdFMU4hjM7Sdtccp7Y3wWau5hgCp2', NULL, '3.139.242.79', 'visionheight.com/scan Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/126.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJXRG94UGV4SjZJRU8yOWNrOFpZbURSRWdHdEgzMngxUkY5aGY0M0pJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9pbnZlc3R5dWNhdGFuLmxvY2tlci5jb20ubXgiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1782227321);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enabled_languages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`enabled_languages`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `site_settings`
--

INSERT INTO `site_settings` (`id`, `enabled_languages`, `created_at`, `updated_at`) VALUES
(1, '[\"es\",\"en\",\"fr\",\"de\",\"zh-CN\"]', '2026-05-08 11:07:27', '2026-05-08 11:07:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `google_avatar_url` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `two_factor_code` varchar(255) DEFAULT NULL,
  `two_factor_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `google_id`, `google_avatar_url`, `password`, `remember_token`, `two_factor_code`, `two_factor_expires_at`, `created_at`, `updated_at`) VALUES
(1, 'locker', 'sts19813@gmail.com', '2026-06-19 04:14:20', '110154208474442854241', 'https://lh3.googleusercontent.com/a/ACg8ocJI8N_VMmx6nOw_ulBzgoUwVNTrn2H-vq1G_GE4Bpc1eDaU8o_UoA=s96-c', '$2y$12$tsLB/90kqVNUy8mszUoLc.thW3hFtV8RTy0CoGsEkyWjlG8A5Zbh6', 'y4N1AJ2Kg2jVuqm4JQEMSS4Qx3dxfYVgzHKlEwmtGAySXuZa9ebcb6M915pE', NULL, NULL, '2026-05-01 15:54:13', '2026-06-19 04:14:33'),
(2, 'David', 'david@locker.com.mx', NULL, NULL, NULL, '$2y$12$bzoQSiEJOeH8TKNOQIVk/O/0UaFbCKIlz9KbhajP9tBKitysLsnjy', NULL, NULL, NULL, '2026-05-01 15:54:13', '2026-05-01 15:54:13');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `banner_inicios`
--
ALTER TABLE `banner_inicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `banner_inicios_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `beneficios`
--
ALTER TABLE `beneficios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_posts_slug_unique` (`slug`);

--
-- Indices de la tabla `blog_settings`
--
ALTER TABLE `blog_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `bloques`
--
ALTER TABLE `bloques`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bloques_slug_unique` (`slug`);

--
-- Indices de la tabla `bloque_items`
--
ALTER TABLE `bloque_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bloque_items_bloque_id_foreign` (`bloque_id`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `conectividades`
--
ALTER TABLE `conectividades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `conectividad_aereas`
--
ALTER TABLE `conectividad_aereas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conectividad_aereas_conectividad_id_foreign` (`conectividad_id`);

--
-- Indices de la tabla `conectividad_carreteras`
--
ALTER TABLE `conectividad_carreteras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conectividad_carreteras_conectividad_id_foreign` (`conectividad_id`);

--
-- Indices de la tabla `conectividad_maritimas`
--
ALTER TABLE `conectividad_maritimas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conectividad_maritimas_conectividad_id_foreign` (`conectividad_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `hero_inicios`
--
ALTER TABLE `hero_inicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hero_inicios_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `home_company_logos`
--
ALTER TABLE `home_company_logos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `home_company_sections`
--
ALTER TABLE `home_company_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `home_company_slides`
--
ALTER TABLE `home_company_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `indicadores`
--
ALTER TABLE `indicadores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `indicador_timelines`
--
ALTER TABLE `indicador_timelines`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `sectors`
--
ALTER TABLE `sectors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sectors_slug_unique` (`slug`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `banner_inicios`
--
ALTER TABLE `banner_inicios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `beneficios`
--
ALTER TABLE `beneficios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `blog_settings`
--
ALTER TABLE `blog_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `bloques`
--
ALTER TABLE `bloques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `bloque_items`
--
ALTER TABLE `bloque_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `conectividades`
--
ALTER TABLE `conectividades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `conectividad_aereas`
--
ALTER TABLE `conectividad_aereas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `conectividad_carreteras`
--
ALTER TABLE `conectividad_carreteras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `conectividad_maritimas`
--
ALTER TABLE `conectividad_maritimas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hero_inicios`
--
ALTER TABLE `hero_inicios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `home_company_logos`
--
ALTER TABLE `home_company_logos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `home_company_sections`
--
ALTER TABLE `home_company_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `home_company_slides`
--
ALTER TABLE `home_company_slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `indicadores`
--
ALTER TABLE `indicadores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `indicador_timelines`
--
ALTER TABLE `indicador_timelines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `sectors`
--
ALTER TABLE `sectors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `banner_inicios`
--
ALTER TABLE `banner_inicios`
  ADD CONSTRAINT `banner_inicios_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `bloque_items`
--
ALTER TABLE `bloque_items`
  ADD CONSTRAINT `bloque_items_bloque_id_foreign` FOREIGN KEY (`bloque_id`) REFERENCES `bloques` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `conectividad_aereas`
--
ALTER TABLE `conectividad_aereas`
  ADD CONSTRAINT `conectividad_aereas_conectividad_id_foreign` FOREIGN KEY (`conectividad_id`) REFERENCES `conectividades` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `conectividad_carreteras`
--
ALTER TABLE `conectividad_carreteras`
  ADD CONSTRAINT `conectividad_carreteras_conectividad_id_foreign` FOREIGN KEY (`conectividad_id`) REFERENCES `conectividades` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `conectividad_maritimas`
--
ALTER TABLE `conectividad_maritimas`
  ADD CONSTRAINT `conectividad_maritimas_conectividad_id_foreign` FOREIGN KEY (`conectividad_id`) REFERENCES `conectividades` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `hero_inicios`
--
ALTER TABLE `hero_inicios`
  ADD CONSTRAINT `hero_inicios_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;
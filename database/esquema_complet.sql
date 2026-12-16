-- Joan Diaz - NF1
-- Esquema complet de la base de dades backend_joan_diaz: estructura i dades de prova.
-- Generat a partir del volcat de producció i dels usuaris de prova.
--
-- IMPORTANT:
--  - Aquest fitxer és per crear la base de dades des de zero.
--  - No executar-lo sobre una base de dades que ja conté dades llevat que
--    vulguis recrear totes les taules i repetir els usuaris de prova.
--  - Inclou CREATE DATABASE per a XAMPP; en hosting compartit cal crear la BD
--    a mà i eliminar aquesta línia.
--  - Totes les taules fan servir utf8mb4 / utf8mb4_general_ci per evitar
--    collations exclusives de MySQL 8 (p. ex. utf8mb3_uca1400_ai_ci).
--  - Els 3 usuaris de prova tenen la contrasenya Passw0rd; sol_84 és
--    administrador (admin = 1) i els altres dos són usuaris normals.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `backend_joan_diaz`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `backend_joan_diaz`;

START TRANSACTION;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articles`
--
-- Cada article és un build amb exactament 4 personatges (vegeu
-- `article_personatge`). L'element de la targeta NO s'emmagatzema aquí:
-- es dedueix del personatge de la posició 1 ("main" del build).
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `titol` varchar(50) DEFAULT NULL,
  `cos` text DEFAULT NULL,
  `usuari_id` int(11) DEFAULT NULL,
  `reaccio` varchar(50) NOT NULL,
  `rol` enum('main-dps','sub-dps','support') NOT NULL,
  `dps` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `article_personatge`
--
-- Relació N:M entre builds i personatges. `posicio` va de 1 a 4 i és única
-- per build; la clau (article_id, personatge_id) evita personatges repetits.
--

CREATE TABLE `article_personatge` (
  `article_id` int(11) NOT NULL,
  `personatge_id` int(11) NOT NULL,
  `posicio` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personatges`
--

CREATE TABLE `personatges` (
  `id` int(11) NOT NULL,
  `id_externo` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `imatge` varchar(255) DEFAULT NULL,
  `element` enum('anemo','cryo','dendro','electro','geo','hydro','pyro') NOT NULL,
  `rareza` tinyint(3) UNSIGNED NOT NULL,
  `arma` enum('Sword','Claymore','Polearm','Bow','Catalyst') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuaris`
--
-- `remember_token` guarda el hash del token de la cookie "Recorda'm".
-- `reset_token` / `reset_expiry` gestionen la recuperació de contrasenya.
--

CREATE TABLE `usuaris` (
  `id` int(11) NOT NULL,
  `usermail` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `admin` tinyint(1) DEFAULT 0,
  `oauth_provider` varchar(50) DEFAULT NULL,
  `oauth_uid` varchar(191) DEFAULT NULL,
  `remember_token` varchar(64) DEFAULT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `articles_usuari_id_idx` (`usuari_id`);

--
-- Indices de la tabla `article_personatge`
--
ALTER TABLE `article_personatge`
  ADD PRIMARY KEY (`article_id`,`posicio`),
  ADD UNIQUE KEY `article_personatge_personatge_uniq` (`article_id`,`personatge_id`),
  ADD KEY `article_personatge_personatge_idx` (`personatge_id`);

--
-- Indices de la tabla `personatges`
--
ALTER TABLE `personatges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personatges_id_externo_uniq` (`id_externo`);

--
-- Indices de la tabla `usuaris`
--
ALTER TABLE `usuaris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuaris_usermail_uniq` (`usermail`),
  ADD UNIQUE KEY `usuaris_username_uniq` (`username`),
  ADD UNIQUE KEY `usuaris_oauth_uniq` (`oauth_provider`,`oauth_uid`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `personatges`
--
ALTER TABLE `personatges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuaris`
--
ALTER TABLE `usuaris`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_usuari_fk` FOREIGN KEY (`usuari_id`) REFERENCES `usuaris` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `article_personatge`
--
ALTER TABLE `article_personatge`
  ADD CONSTRAINT `article_personatge_article_fk` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `article_personatge_personatge_fk` FOREIGN KEY (`personatge_id`) REFERENCES `personatges` (`id`) ON UPDATE CASCADE;

-- --------------------------------------------------------

--
-- Dades de prova: 3 usuaris amb la contrasenya Passw0rd.
-- Els hashes s'han generat amb password_hash('Passw0rd', PASSWORD_DEFAULT)
-- i es comproven amb password_verify() en iniciar sessió.
-- sol_84 és administrador (admin = 1); lyra_27 i nyx_31 són usuaris normals.
--

INSERT INTO `usuaris`
  (`usermail`, `username`, `password`, `admin`, `oauth_provider`, `oauth_uid`, `remember_token`, `reset_token`, `reset_expiry`)
VALUES
  ('lyra27@example.com', 'lyra_27', '$2y$10$FshUNQZsB1MaybNx7pcfneSwAZFNHD.rF6Ek6r6tKcHw3XkPuKeni', 0, NULL, NULL, NULL, NULL, NULL),
  ('sol84@example.com',  'sol_84',  '$2y$10$wMRB9fPycLgvGaK0SRE8nOf.QF7/CJJtrUijtijiH2ek4SBVIO8q6', 1, NULL, NULL, NULL, NULL, NULL),
  ('nyx31@example.com',  'nyx_31',  '$2y$10$3tNknu.C0f3gsvVwrUn2UesPqOD9EMa/7/O6ORM25glKsHXMLdWE2', 0, NULL, NULL, NULL, NULL, NULL);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

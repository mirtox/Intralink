-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Erstellungszeit: 31. Mrz 2026 um 08:50
-- Server-Version: 8.0.43
-- PHP-Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `Intralink_Chat_Olten`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `absences`
--

CREATE TABLE `absences` (
  `abkey` int NOT NULL,
  `userid` int NOT NULL,
  `appointmentid` int NOT NULL,
  `is_excused` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `absences`
--

INSERT INTO `absences` (`abkey`, `userid`, `appointmentid`, `is_excused`) VALUES
(1, 1, 2, 0),
(2, 3, 1, 1);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `announcement`
--

CREATE TABLE `announcement` (
  `ankey` int NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `announcement`
--

INSERT INTO `announcement` (`ankey`, `content`, `created_at`) VALUES
(1, 'dies ist eine ankündigung!', '2025-12-02 10:24:39'),
(2, 'dies ist eine andere ankündigung c:', '2025-12-02 10:24:39');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `announcementcalendar`
--

CREATE TABLE `announcementcalendar` (
  `ackey` int NOT NULL,
  `announcementid` int NOT NULL,
  `calendarid` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `announcementcalendar`
--

INSERT INTO `announcementcalendar` (`ackey`, `announcementid`, `calendarid`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 1);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `appointment`
--

CREATE TABLE `appointment` (
  `apkey` int NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `roomnumber` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `appointment`
--

INSERT INTO `appointment` (`apkey`, `description`, `date`, `time`, `roomnumber`) VALUES
(1, 'test', '2024-12-02', '11:00:00', 4),
(2, 'modul', '2024-12-12', '13:15:10', NULL);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Branche`
--

CREATE TABLE `Branche` (
  `id` int NOT NULL,
  `Branche` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Branche`
--

INSERT INTO `Branche` (`id`, `Branche`) VALUES
(1, 'Unbestimmte Branche'),
(2, 'Automobilindustrie'),
(3, 'Bauwirtschaft'),
(4, 'Beratung & Consulting'),
(5, 'Bildungswesen'),
(6, 'Chemische Industrie'),
(7, 'Einzelhandel'),
(8, 'Energieversorgung'),
(9, 'Finanzdienstleistungen'),
(10, 'Gastronomie'),
(11, 'Gesundheitswesen'),
(12, 'Grosshandel'),
(13, 'Informationstechnologie'),
(14, 'Landwirtschaft'),
(15, 'Logistik'),
(16, 'Maschinenbau'),
(17, 'Medien & Verlage'),
(18, 'Pharmaindustrie'),
(19, 'Telekommunikation'),
(20, 'Tourismus'),
(21, 'Versicherungen');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `calendar`
--

CREATE TABLE `calendar` (
  `calkey` int NOT NULL,
  `classname` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `calendar`
--

INSERT INTO `calendar` (`calkey`, `classname`) VALUES
(1, 'iso23'),
(2, 'ict23');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `calendarappointment`
--

CREATE TABLE `calendarappointment` (
  `capkey` int NOT NULL,
  `calendarid` int NOT NULL,
  `appointmentid` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `calendarappointment`
--

INSERT INTO `calendarappointment` (`capkey`, `calendarid`, `appointmentid`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 1, 2);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `calendaruser`
--

CREATE TABLE `calendaruser` (
  `cukey` int NOT NULL,
  `calendarid` int NOT NULL,
  `userid` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `calendaruser`
--

INSERT INTO `calendaruser` (`cukey`, `calendarid`, `userid`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 3),
(4, 1, 4);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `chats`
--

CREATE TABLE `chats` (
  `chkey` int NOT NULL,
  `chatname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `chats`
--

INSERT INTO `chats` (`chkey`, `chatname`, `created_at`) VALUES
(1, 'chatiso23', '2025-12-02 10:24:39'),
(2, 'chatict23', '2025-12-02 10:24:39'),
(3, 'testchat', '2025-12-02 10:24:39');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `chatuser`
--

CREATE TABLE `chatuser` (
  `cukey` int NOT NULL,
  `chatid` int NOT NULL,
  `userid` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `chatuser`
--

INSERT INTO `chatuser` (`cukey`, `chatid`, `userid`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 3),
(4, 1, 4),
(5, 3, 4),
(6, 3, 2);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `class`
--

CREATE TABLE `class` (
  `clkey` int NOT NULL,
  `classname` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `class`
--

INSERT INTO `class` (`clkey`, `classname`) VALUES
(1, 'iso23'),
(2, 'ict23'),
(3, 'ISO24');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Datum`
--

CREATE TABLE `Datum` (
  `id` int NOT NULL,
  `CurrentDate` date NOT NULL,
  `ResponseDate` date NOT NULL,
  `ApplicationDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `employers`
--

CREATE TABLE `employers` (
  `id` int NOT NULL,
  `firma` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `branche` int DEFAULT NULL,
  `adresse` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `plz` int NOT NULL,
  `ort` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `emailallg` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `emailhr` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Emaillit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telefon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `website` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sichtbarkeit` tinyint(1) NOT NULL,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `employers`
(`id`, `firma`, `branche`, `adresse`, `plz`, `ort`, `emailallg`, `emailhr`, `Emaillit`, `telefon`, `website`, `sichtbarkeit`, `user_id`) VALUES
(1, 'Google Switzerland GmbH', 13, 'Brandschenkestrasse 110', 8002, 'Zürich', 'info@google.ch', 'jobs@google.com', 'it@google.com', '+41 44 668 18 00', 'https://www.google.ch', 1, 1),
(2, 'Microsoft Schweiz GmbH', 13, 'The Circle 02', 8058, 'Zürich Flughafen', 'info@microsoft.ch', 'jobs@microsoft.com', 'it@microsoft.com', '+41 44 908 10 00', 'https://www.microsoft.com', 1, 1),
(3, 'IBM Schweiz AG', 13, 'Vulkanstrasse 106', 8048, 'Zürich', 'info@ch.ibm.com', 'jobs@ibm.com', 'it@ibm.com', '+41 44 724 81 11', 'https://www.ibm.com/ch', 1, 1),

(4, 'Swisscom AG', 19, 'Alte Tiefenaustrasse 6', 3050, 'Bern', 'info@swisscom.com', 'jobs@swisscom.com', 'it@swisscom.com', '+41 58 221 21 21', 'https://www.swisscom.ch', 1, 1),

(5, 'ELCA Informatik AG', 13, 'Pfingstweidstrasse 60', 8005, 'Zürich', 'info@elca.ch', 'jobs@elca.ch', 'it@elca.ch', '+41 44 365 80 00', 'https://www.elca.ch', 1, 1),
(6, 'Adesso Schweiz AG', 4, 'Binzmühlestrasse 170d', 8050, 'Zürich', 'info@adesso.ch', 'karriere@adesso.ch', 'it@adesso.ch', '+41 44 552 55 00', 'https://www.adesso.ch', 1, 1),

(7, 'Digitec Galaxus AG', 7, 'Pfingstweidstrasse 60b', 8005, 'Zürich', 'info@digitecgalaxus.ch', 'jobs@digitecgalaxus.ch', 'it@digitecgalaxus.ch', '+41 44 575 95 00', 'https://www.digitecgalaxus.ch', 1, 1),

(8, 'Netcetera AG', 13, 'Limmatstrasse 183', 8005, 'Zürich', 'info@netcetera.com', 'jobs@netcetera.com', 'it@netcetera.com', '+41 44 297 13 13', 'https://www.netcetera.com', 1, 1),
(9, 'Ergon Informatik AG', 13, 'Merkurstrasse 43', 8032, 'Zürich', 'info@ergon.ch', 'jobs@ergon.ch', 'it@ergon.ch', '+41 44 268 89 00', 'https://www.ergon.ch', 1, 1),
(10, 'Zühlke Engineering AG', 4, 'Zürichstrasse 39j', 8952, 'Schlieren', 'info@zuehlke.com', 'jobs@zuehlke.com', 'it@zuehlke.com', '+41 43 216 66 66', 'https://www.zuehlke.com', 1, 1),

(11, 'Avaloq Group AG', 9, 'Allmendstrasse 140', 8027, 'Zürich', 'info@avaloq.com', 'jobs@avaloq.com', 'it@avaloq.com', '+41 58 316 10 10', 'https://www.avaloq.com', 1, 1),

(12, 'Abraxas Informatik AG', 13, 'St. Leonhard-Strasse 80', 9001, 'St. Gallen', 'info@abraxas.ch', 'jobs@abraxas.ch', 'it@abraxas.ch', '+41 58 660 00 00', 'https://www.abraxas.ch', 1, 1),

(13, 'EPFL', 5, 'Route Cantonale', 1015, 'Lausanne', 'info@epfl.ch', 'jobs@epfl.ch', 'it@epfl.ch', '+41 21 693 11 11', 'https://www.epfl.ch', 1, 1),

(14, 'Roche AG', 18, 'Grenzacherstrasse 124', 4058, 'Basel', 'info@roche.com', 'jobs@roche.com', 'it@roche.com', '+41 61 688 11 11', 'https://www.roche.com', 1, 1),

(15, 'Swiss Re AG', 21, 'Mythenquai 50/60', 8002, 'Zürich', 'info@swissre.com', 'jobs@swissre.com', 'it@swissre.com', '+41 43 285 21 21', 'https://www.swissre.com', 1, 1);
-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `jobportale`
--

CREATE TABLE `jobportale` (
  `id` int NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `website` varchar(75) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jobportale` (`id`, `name`, `website`) VALUES
(1, 'jobs.ch', 'https://www.jobs.ch'),
(2, 'jobup.ch', 'https://www.jobup.ch'),
(3, 'ictjobs.ch', 'https://www.ictjobs.ch'),
(4, 'itjobs.ch', 'https://www.itjobs.ch'),
(5, 'swissdevjobs.ch', 'https://swissdevjobs.ch'),
(6, 'jobscout24.ch', 'https://www.jobscout24.ch'),
(7, 'indeed.ch', 'https://ch.indeed.com'),
(8, 'linkedin', 'https://www.linkedin.com/jobs'),
(9, 'xing', 'https://www.xing.com/jobs'),
(10, 'glassdoor', 'https://www.glassdoor.ch'),
(11, 'alpha.ch', 'https://www.alpha.ch'),
(12, 'jobwinner.ch', 'https://www.jobwinner.ch'),
(13, 'monster.ch', 'https://www.monster.ch'),
(14, 'tecindustry.ch', 'https://www.tecindustry.ch'),
(15, 'ictcareer.ch', 'https://www.ictcareer.ch');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `message`
--

CREATE TABLE `message` (
  `mekey` int NOT NULL,
  `userid` int NOT NULL,
  `chatid` int NOT NULL,
  `sendendate` date NOT NULL,
  `sendentime` time NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `media` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `message`
--

INSERT INTO `message` (`mekey`, `userid`, `chatid`, `sendendate`, `sendentime`, `content`, `media`, `is_deleted`) VALUES
(1, 2, 3, '2024-12-12', '23:10:00', 'hii!', NULL, 0),
(2, 4, 3, '2024-12-01', '11:12:34', 'hallo', NULL, 0),
(3, 1, 1, '2024-11-29', '20:34:21', 'test', NULL, 0),
(4, 3, 2, '2024-11-29', '09:11:16', 'miep', NULL, 0);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `message_like`
--

CREATE TABLE `message_like` (
  `mlkey` int NOT NULL,
  `messageid` int NOT NULL,
  `userid` int NOT NULL,
  `liked_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Praktika`
--

CREATE TABLE `Praktika` (
  `id` int NOT NULL,
  `employer_ID` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `Angenommen` int NOT NULL,
  `Abgelehnt` int DEFAULT NULL,
  `Bewerbungen` int NOT NULL,
  `Bewerbungsdatum` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `PraktikaAblehnung`
--

CREATE TABLE `PraktikaAblehnung` (
  `PA_id` int NOT NULL,
  `PA_Status` varchar(10) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `PraktikaAblehnung`
--

INSERT INTO `PraktikaAblehnung` (`PA_id`, `PA_Status`) VALUES
(1, 'Offen'),
(2, 'Ja'),
(3, 'Nein');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `ProgrammierSprachen`
--

CREATE TABLE `ProgrammierSprachen` (
  `id` int NOT NULL,
  `Sprachen` varchar(25) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `RechtAllgemein`
--

CREATE TABLE `RechtAllgemein` (
  `id` int NOT NULL,
  `Rechte` varchar(15) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `RechtAllgemein`
--

INSERT INTO `RechtAllgemein` (`id`, `Rechte`) VALUES
(1, 'Alle'),
(2, 'MitKlasse'),
(3, 'MitJahrgang'),
(4, 'Selbst'),
(5, 'Dozent'),
(6, 'Admin');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `RechtSG`
--

CREATE TABLE `RechtSG` (
  `id` int NOT NULL,
  `Recht` varchar(3) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `RechtSG`
--

INSERT INTO `RechtSG` (`id`, `Recht`) VALUES
(1, 'APP'),
(2, 'PLT'),
(3, 'ICT'),
(4, 'ALL');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Region`
--

CREATE TABLE `Region` (
  `id` int NOT NULL,
  `Region` varchar(15) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Region`
--

INSERT INTO `Region` (`id`, `Region`) VALUES
(1, 'Aargau'),
(2, 'Solothurn'),
(3, 'Zuerich'),
(4, 'BaselS'),
(5, 'Luzern'),
(6, 'Bern'),
(7, 'BaselL'),
(8, 'Uri'),
(9, 'Schwyz'),
(10, 'Obwalden'),
(11, 'Nidwalden'),
(12, 'Appenzell_IR'),
(13, 'Appenzell_AR'),
(14, 'Graubuenden'),
(15, 'Zug'),
(16, 'Jura'),
(17, 'Glarus'),
(18, 'Freiburg'),
(19, 'Neuenburg'),
(20, 'Waadt'),
(21, 'Wallis'),
(22, 'Tessin'),
(23, 'Schaffhausen'),
(24, 'St.Gallen'),
(25, 'Thurgau'),
(26, 'Genf');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `users`
--

CREATE TABLE `users` (
  `ukey` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telephone` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `classid` int DEFAULT NULL,
  `acceptedAGB` date DEFAULT NULL,
  `mfatoken` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `profile_pic` varchar(255) COLLATE utf8mb4_general_ci DEFAULT '/img/default_profile.png',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `Rechte_alg` int DEFAULT NULL,
  `Rechte_sg` int DEFAULT NULL,
  `Region_id` int DEFAULT NULL,
  `Adresse` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ProgSprache` int DEFAULT NULL,
  `Branche` int DEFAULT NULL,
  `MFA` tinyint(1) NOT NULL DEFAULT '0',
  `Block` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `users`
--

INSERT INTO `users` (`ukey`, `username`, `password`, `email`, `telephone`, `classid`, `acceptedAGB`, `mfatoken`, `profile_pic`, `created_at`, `Rechte_alg`, `Rechte_sg`, `Region_id`, `Adresse`, `ProgSprache`, `Branche`, `MFA`, `Block`) VALUES
(1, 'maua', '$2y$10$hashedpassword1', 'testemail@miep.ch', '1234567890', 1, '2024-10-24', NULL, '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0, 0),
(2, 'emtr', '$2y$10$hashedpassword2', 'nichvollständig', '0987654321', 1, NULL, NULL, '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0, 0),
(3, 'haho', '$2y$10$hashedpassword3', 'testemail3@mau.com', '6574839201', 2, '2023-09-30', NULL, '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0, 0),
(4, 'soso', '$2y$10$hashedpassword4', 'testemail2@miep.ch', '0192837465', 1, '2023-07-12', 'JNDNDJSIENMEO48AJYWAXMVTIK', '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0, 0),
(5, 'Kili', '$2y$10$kQPvXY1laew5sno44gA8/eP6GruCKbtBrsYXfmORLHaYTLcKXoBFa', 'kilian_adil@icloud.com', NULL, 3, NULL, NULL, '/img/default_profile.png', '2025-12-04 10:02:02', NULL, NULL, NULL, '', NULL, NULL, 0, 0);
(6, 'mirtox', '$2y$10$SjkGFRX9s8jPj9XpvjWcQ.z4n.XMQ74hvvXnzI/GePWZop869M36i', 'enrico.scheiwiller@gmail.com', NULL, 3, NULL, NULL, '/img/default_profile.png', '2025-12-04 10:02:02', 6, NULL, NULL, '', NULL, NULL, 0, 0);
--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `absences`
--
ALTER TABLE `absences`
  ADD PRIMARY KEY (`abkey`),
  ADD KEY `userid` (`userid`),
  ADD KEY `appointmentid` (`appointmentid`);

--
-- Indizes für die Tabelle `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`ankey`);

--
-- Indizes für die Tabelle `announcementcalendar`
--
ALTER TABLE `announcementcalendar`
  ADD PRIMARY KEY (`ackey`),
  ADD KEY `calendarid` (`calendarid`),
  ADD KEY `announcementid` (`announcementid`);

--
-- Indizes für die Tabelle `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`apkey`);

--
-- Indizes für die Tabelle `Branche`
--
ALTER TABLE `Branche`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `calendar`
--
ALTER TABLE `calendar`
  ADD PRIMARY KEY (`calkey`);

--
-- Indizes für die Tabelle `calendarappointment`
--
ALTER TABLE `calendarappointment`
  ADD PRIMARY KEY (`capkey`),
  ADD KEY `calendarid` (`calendarid`),
  ADD KEY `appointmentid` (`appointmentid`);

--
-- Indizes für die Tabelle `calendaruser`
--
ALTER TABLE `calendaruser`
  ADD PRIMARY KEY (`cukey`),
  ADD KEY `calendarid` (`calendarid`),
  ADD KEY `userid` (`userid`);

--
-- Indizes für die Tabelle `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`chkey`);

--
-- Indizes für die Tabelle `chatuser`
--
ALTER TABLE `chatuser`
  ADD PRIMARY KEY (`cukey`),
  ADD KEY `chatid` (`chatid`),
  ADD KEY `userid` (`userid`);

--
-- Indizes für die Tabelle `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`clkey`);

--
-- Indizes für die Tabelle `Datum`
--
ALTER TABLE `Datum`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `employers`
--
ALTER TABLE `employers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employer_branche` (`branche`),
  ADD KEY `user_id` (`user_id`);

--
-- Indizes für die Tabelle `jobportale`
--
ALTER TABLE `jobportale`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`mekey`),
  ADD KEY `userid` (`userid`),
  ADD KEY `chatid` (`chatid`);

--
-- Indizes für die Tabelle `message_like`
--
ALTER TABLE `message_like`
  ADD PRIMARY KEY (`mlkey`),
  ADD UNIQUE KEY `messageid` (`messageid`,`userid`),
  ADD KEY `userid` (`userid`);

--
-- Indizes für die Tabelle `Praktika`
--
ALTER TABLE `Praktika`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employer` (`employer_ID`),
  ADD KEY `user` (`user_id`),
  ADD KEY `ablehnung` (`Abgelehnt`),
  ADD KEY `Bewerbungsdatum` (`Bewerbungsdatum`);

--
-- Indizes für die Tabelle `PraktikaAblehnung`
--
ALTER TABLE `PraktikaAblehnung`
  ADD PRIMARY KEY (`PA_id`);

--
-- Indizes für die Tabelle `ProgrammierSprachen`
--
ALTER TABLE `ProgrammierSprachen`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `RechtAllgemein`
--
ALTER TABLE `RechtAllgemein`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `RechtSG`
--
ALTER TABLE `RechtSG`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `Region`
--
ALTER TABLE `Region`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ukey`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `classid` (`classid`),
  ADD KEY `users_prospr` (`ProgSprache`),
  ADD KEY `users_reg` (`Region_id`),
  ADD KEY `users_branch` (`Branche`),
  ADD KEY `users_recht_alg` (`Rechte_alg`),
  ADD KEY `users_recht_sg` (`Rechte_sg`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `absences`
--
ALTER TABLE `absences`
  MODIFY `abkey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT für Tabelle `announcement`
--
ALTER TABLE `announcement`
  MODIFY `ankey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT für Tabelle `announcementcalendar`
--
ALTER TABLE `announcementcalendar`
  MODIFY `ackey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `appointment`
--
ALTER TABLE `appointment`
  MODIFY `apkey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT für Tabelle `Branche`
--
ALTER TABLE `Branche`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT für Tabelle `calendar`
--
ALTER TABLE `calendar`
  MODIFY `calkey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT für Tabelle `calendarappointment`
--
ALTER TABLE `calendarappointment`
  MODIFY `capkey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `calendaruser`
--
ALTER TABLE `calendaruser`
  MODIFY `cukey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT für Tabelle `chats`
--
ALTER TABLE `chats`
  MODIFY `chkey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `chatuser`
--
ALTER TABLE `chatuser`
  MODIFY `cukey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT für Tabelle `class`
--
ALTER TABLE `class`
  MODIFY `clkey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `Datum`
--
ALTER TABLE `Datum`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `employers`
--
ALTER TABLE `employers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `jobportale`
--
ALTER TABLE `jobportale`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `message`
--
ALTER TABLE `message`
  MODIFY `mekey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT für Tabelle `message_like`
--
ALTER TABLE `message_like`
  MODIFY `mlkey` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `Praktika`
--
ALTER TABLE `Praktika`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `ProgrammierSprachen`
--
ALTER TABLE `ProgrammierSprachen`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `RechtAllgemein`
--
ALTER TABLE `RechtAllgemein`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT für Tabelle `RechtSG`
--
ALTER TABLE `RechtSG`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT für Tabelle `Region`
--
ALTER TABLE `Region`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT für Tabelle `users`
--
ALTER TABLE `users`
  MODIFY `ukey` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `absences`
--
ALTER TABLE `absences`
  ADD CONSTRAINT `absences_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`ukey`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `absences_ibfk_2` FOREIGN KEY (`appointmentid`) REFERENCES `appointment` (`apkey`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `announcementcalendar`
--
ALTER TABLE `announcementcalendar`
  ADD CONSTRAINT `announcementcalendar_ibfk_1` FOREIGN KEY (`calendarid`) REFERENCES `calendar` (`calkey`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `announcementcalendar_ibfk_2` FOREIGN KEY (`announcementid`) REFERENCES `announcement` (`ankey`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `calendarappointment`
--
ALTER TABLE `calendarappointment`
  ADD CONSTRAINT `calendarappointment_ibfk_1` FOREIGN KEY (`calendarid`) REFERENCES `calendar` (`calkey`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `calendarappointment_ibfk_2` FOREIGN KEY (`appointmentid`) REFERENCES `appointment` (`apkey`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `calendaruser`
--
ALTER TABLE `calendaruser`
  ADD CONSTRAINT `calendaruser_ibfk_1` FOREIGN KEY (`calendarid`) REFERENCES `calendar` (`calkey`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `calendaruser_ibfk_2` FOREIGN KEY (`userid`) REFERENCES `users` (`ukey`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `chatuser`
--
ALTER TABLE `chatuser`
  ADD CONSTRAINT `chatuser_ibfk_1` FOREIGN KEY (`chatid`) REFERENCES `chats` (`chkey`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chatuser_ibfk_2` FOREIGN KEY (`userid`) REFERENCES `users` (`ukey`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `employers`
--
ALTER TABLE `employers`
  ADD CONSTRAINT `user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`ukey`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints der Tabelle `message`
--
ALTER TABLE `message`
  ADD CONSTRAINT `message_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`ukey`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `message_ibfk_2` FOREIGN KEY (`chatid`) REFERENCES `chats` (`chkey`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `message_like`
--
ALTER TABLE `message_like`
  ADD CONSTRAINT `message_like_ibfk_1` FOREIGN KEY (`messageid`) REFERENCES `message` (`mekey`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_like_ibfk_2` FOREIGN KEY (`userid`) REFERENCES `users` (`ukey`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `Praktika`
--
ALTER TABLE `Praktika`
  ADD CONSTRAINT `ablehnung` FOREIGN KEY (`Abgelehnt`) REFERENCES `PraktikaAblehnung` (`PA_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `Bewerbungsdatum` FOREIGN KEY (`Bewerbungsdatum`) REFERENCES `Datum` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `employer` FOREIGN KEY (`employer_ID`) REFERENCES `employers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `user` FOREIGN KEY (`user_id`) REFERENCES `users` (`ukey`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints der Tabelle `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_branch` FOREIGN KEY (`Branche`) REFERENCES `Branche` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`classid`) REFERENCES `class` (`clkey`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `users_prospr` FOREIGN KEY (`ProgSprache`) REFERENCES `ProgrammierSprachen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `users_recht_alg` FOREIGN KEY (`Rechte_alg`) REFERENCES `RechtAllgemein` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `users_recht_sg` FOREIGN KEY (`Rechte_sg`) REFERENCES `RechtSG` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `users_reg` FOREIGN KEY (`Region_id`) REFERENCES `Region` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
